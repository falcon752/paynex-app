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

    protected function headers(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Authorization' => "Bearer {$this->apiKey}",
            'Idempotency-Key' => (string) Str::uuid(),
        ];
    }

    /**
     * Create Bridge customer (new user)
     */
    public function createCustomer(array $data): ?array
    {
        try {
            $response = Http::withHeaders($this->headers())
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
     * Get existing KYC link or generate a new one if missing/expired.
     * Automatically creates customer if missing.
     */
    public function getOrCreateKycLink($userOrData): ?array
    {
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
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Api-Key' => $this->apiKey,
                'Idempotency-Key' => (string) Str::uuid(),
            ])->post("{$this->baseUrl}/kyc_links", $payload);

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
     * Check KYC status by KYC link ID
     */
    public function getKycStatus(string $kycLinkId): ?array
    {
        try {
            $response = Http::withHeaders($this->headers())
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
}
