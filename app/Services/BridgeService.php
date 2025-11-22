<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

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
     * Headers for POST requests (create customer / KYC link)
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
     * Headers for GET requests (fetch customer / KYC status)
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
                'raw' => $data, // raw response including customer_id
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
     * Check KYC status for a customer (using customer ID)
     * Returns array with:
     *   - kyc_status: approved / pending / not_started
     *   - base_endorsement: approved / not_approved / not_found
     */
    public function checkKycStatus(string $customerId): array
    {
        $customer = $this->getCustomer($customerId);

        if (!$customer) {
            return [
                'kyc_status' => 'not_found',
                'base_endorsement' => 'not_found',
                'raw' => null,
            ];
        }

        $kycStatus = $customer['kyc_status'] ?? 'not_started';

        $baseEndorsement = collect($customer['endorsements'] ?? [])
            ->where('name', 'base')
            ->first()['status'] ?? 'not_approved';

        return [
            'kyc_status' => $kycStatus,
            'base_endorsement' => $baseEndorsement,
            'raw' => $customer,
        ];
    }

    /**
     * Fetch KYC status by KYC link ID (optional)
     */
    public function getKycStatusByLink(string $kycLinkId): ?array
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->get("{$this->baseUrl}/kyc_links/{$kycLinkId}");

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Bridge getKycStatus failed', [
                'kyc_link_id' => $kycLinkId,
                'response' => $response->body(),
            ]);
        } catch (\Exception $e) {
            Log::error('Bridge getKycStatus exception', [
                'kyc_link_id' => $kycLinkId,
                'message' => $e->getMessage(),
            ]);
        }

        return null;
    }


        /**
     * Create a wallet for a verified Bridge customer
     */
    public function createWallet(string $customerId, string $chain = 'solana'): ?array
    {
        try {
            // Prepare the request payload for wallet creation
            $payload = [
                'chain' => $chain,
            ];

            // Send the request to create the wallet
            $response = Http::withHeaders($this->postHeaders())
                ->post("{$this->baseUrl}/v0/customers/{$customerId}/wallets", $payload);

            // Check if the request was successful
            if ($response->successful()) {
                return $response->json();
            }

            // Log an error if the request fails
            Log::error('Bridge createWallet failed', [
                'customer_id' => $customerId,
                'response' => $response->body(),
            ]);
        } catch (\Exception $e) {
            // Log the exception if an error occurs
            Log::error('Bridge createWallet exception', [
                'message' => $e->getMessage(),
                'customer_id' => $customerId,
            ]);
        }

        return null;
    }

       public function getWallets(string $customerId): ?array
    {
        try {
            $response = Http::withHeaders($this->getHeaders())
                ->get("{$this->baseUrl}/v0/customers/{$customerId}/wallets");

            if ($response->successful()) {
                return $response->json(); // Return wallet data as array
            }

            Log::error('Bridge getWallets failed', [
                'customer_id' => $customerId,
                'response' => $response->body(),
            ]);
        } catch (\Exception $e) {
            Log::error('Bridge getWallets exception', [
                'customer_id' => $customerId,
                'message' => $e->getMessage(),
            ]);
        }

        return null;
    }
}
