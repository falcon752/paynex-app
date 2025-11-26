<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class BridgeService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.bridge.key');
        $this->baseUrl = config('services.bridge.base_url');
    }

    /**
     * Headers for POST requests
     */
    protected function postHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Api-Key' => $this->apiKey,
            'Idempotency-Key' => (string) Str::uuid(),
        ];
    }

    /**
     * Headers for GET requests
     */
    protected function getHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Api-Key' => $this->apiKey,
        ];
    }

    /**
     * Create Bridge customer
     */
    public function createCustomer(array $data): ?array
    {
        try {
            $response = Http::withHeaders($this->postHeaders())
                ->post("{$this->baseUrl}/customers", $data);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Bridge createCustomer failed', [
                'response' => $response->body(),
            ]);
        } catch (\Exception $e) {
            Log::error('Bridge createCustomer exception', [
                'message' => $e->getMessage(),
            ]);
        }

        return null;
    }

    /**
     * Create or fetch KYC link
     */
    public function getOrCreateKycLink($userOrData): ?array
    {
        $payload = [];

        if (is_object($userOrData)) {
            $payload = [
                'full_name' => $userOrData->user_type === 'business'
                    ? $userOrData->company_name
                    : $userOrData->full_name,
                'email' => $userOrData->email,
                'type' => $userOrData->user_type,
            ];

            if ($userOrData->user_type === 'business') {
                $payload['endorsements'] = ['sepa'];
            }
        } elseif (is_array($userOrData)) {
            $payload = $userOrData;
        } else {
            throw new \InvalidArgumentException('getOrCreateKycLink expects a User object or an array.');
        }

        try {
            $response = Http::withHeaders($this->postHeaders())
                ->post("{$this->baseUrl}/kyc_links", $payload);

            $data = $response->json();

            if (isset($data['existing_kyc_link'])) {
                $data = $data['existing_kyc_link'];
            }

            return [
                'id' => $data['id'] ?? null,
                'url' => $data['kyc_link'] ?? null,
                'tos_link' => $data['tos_link'] ?? null,
                'kyc_status' => $data['kyc_status'] ?? null,
                'tos_status' => $data['tos_status'] ?? null,
                'raw' => $data,
            ];
        } catch (\Exception $e) {
            Log::error('Bridge getOrCreateKycLink exception', [
                'message' => $e->getMessage(),
                'user' => is_object($userOrData) ? $userOrData->id : null,
            ]);
            return null;
        }
    }

    /**
     * Fetch existing Bridge customer by ID
     */
    public function getCustomer(string $customerId): ?array
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->get("{$this->baseUrl}/customers/{$customerId}");

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Bridge getCustomer failed', [
                'customer_id' => $customerId,
                'response' => $response->body(),
            ]);
        } catch (\Exception $e) {
            Log::error('Bridge getCustomer exception', [
                'customer_id' => $customerId,
                'message' => $e->getMessage(),
            ]);
        }

        return null;
    }

    /**
     * Check KYC & Base Endorsement Status
     */
    public function checkKycStatus(string $customerId): array
    {
        $customer = $this->getCustomer($customerId);

        if (!$customer || !isset($customer['endorsements'])) {
            return [
                'kyc_status' => $customer['kyc_status'] ?? 'not_started',
                'base_endorsement' => 'not_approved',
                'raw' => $customer,
            ];
        }

        $base = collect($customer['endorsements'])
            ->firstWhere('name', 'base');

        return [
            'kyc_status' => $customer['kyc_status'] ?? 'not_started',
            'base_endorsement' => $base['status'] ?? 'not_approved',
            'raw' => $customer,
        ];
    }

    /**
     * Update a User record in DB with latest KYC & endorsement status
     */
    public function updateUserStatusInDb(User $user): void
    {
        $status = $this->checkKycStatus($user->bridge_customer_id);

        $user->kyc_status = $status['kyc_status'];
        $user->endorsement_status = $status['base_endorsement'];
        $user->save();
    }

    /**
     * Create wallet for a verified Bridge customer
     */
    public function createWallet(string $customerId, string $chain = 'solana'): ?array
    {
        try {
            $response = Http::withHeaders($this->postHeaders())
                ->post("{$this->baseUrl}/customers/{$customerId}/wallets", [
                    'chain' => $chain
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Bridge createWallet failed', [
                'customer_id' => $customerId,
                'response' => $response->body(),
            ]);

        } catch (\Exception $e) {
            Log::error('Bridge createWallet exception', [
                'customer_id' => $customerId,
                'error' => $e->getMessage(),
            ]);
        }

        return null;
    }

    /**
     * Fetch all wallets for a customer
     */
    public function getWallets(string $customerId): ?array
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->get("{$this->baseUrl}/customers/{$customerId}/wallets");

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Bridge getWallets failed', [
                'customer_id' => $customerId,
                'response' => $response->body(),
            ]);

        } catch (\Exception $e) {
            Log::error('Bridge getWallets exception', [
                'customer_id' => $customerId,
                'error' => $e->getMessage()
            ]);
        }

        return null;
    }

    /**
     * Create a virtual account for a Bridge customer
     *
     * @param string $customerId
     * @param string $currency USD, EUR, etc.
     * @param string $walletAddress The bridge wallet address to receive stablecoins
     * @param float|null $developerFee Optional fee percent (e.g., 1.0)
     * @return array|null
     */
public function createVirtualAccount(
    string $customerId,
    string $currency,
    string $walletAddress,
    ?float $developerFee = 0.0
): ?array {
    $payload = [
        'source' => [
            'currency' => 'usd' // force USD deposit
        ],
        'destination' => [
            'payment_rail' => 'solana',
            'currency' => 'usdc', // destination stablecoin
            'address' => $walletAddress
        ],
    ];

    if ($developerFee > 0) {
        $payload['developer_fee_percent'] = (string)$developerFee;
    }

    try {
        $response = Http::withHeaders($this->postHeaders())
            ->post("{$this->baseUrl}/customers/{$customerId}/virtual_accounts", $payload);

        // Log response for debugging without terminating execution
        Log::debug('Bridge createVirtualAccount response', [
            'status' => $response->status(),
            'successful' => $response->successful(),
            'body' => $response->body(),
            'payload_sent' => $payload
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('Bridge createVirtualAccount failed', [
            'customer_id' => $customerId,
            'payload' => $payload,
            'response' => $response->body(),
        ]);
    } catch (\Exception $e) {
        Log::error('Bridge createVirtualAccount exception', [
            'customer_id' => $customerId,
            'payload' => $payload,
            'error' => $e->getMessage(),
        ]);
        return null;
    }

    return null;
}



    /**
 * Fetch all virtual accounts for a customer
 */
public function getVirtualAccounts(string $customerId): ?array
{
    try {
        $response = Http::withHeaders($this->getHeaders())
            ->get("{$this->baseUrl}/customers/{$customerId}/virtual_accounts");

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('Bridge getVirtualAccounts failed', [
            'customer_id' => $customerId,
            'response' => $response->body(),
        ]);
    } catch (\Exception $e) {
        Log::error('Bridge getVirtualAccounts exception', [
            'customer_id' => $customerId,
            'error' => $e->getMessage(),
        ]);
    }

    return null;
}

}
