<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class BridgeService
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.bridge.key');
        $this->baseUrl = config('services.bridge.base_url');
    }

    protected function headers()
    {
        return [
            'Content-Type' => 'application/json',
            'Api-Key' => $this->apiKey,
            'Idempotency-Key' => (string) Str::uuid(),
        ];
    }

    public function createCustomer(array $data)
    {
        $response = Http::withHeaders($this->headers())
            ->post("{$this->baseUrl}/kyc_links", $data);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('Bridge createCustomer failed', [
            'response' => $response->body(),
        ]);

        return null;
    }

    public function createWallet(string $customerId, string $chain = 'solana')
    {
        $response = Http::withHeaders($this->headers())
            ->post("{$this->baseUrl}/customers/{$customerId}/wallets", [
                'chain' => $chain
            ]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('Bridge createWallet failed', [
            'response' => $response->body(),
        ]);

        return null;
    }

    public function createVirtualAccount(string $customerId, array $source, array $destination, $developerFeePercent = 0)
    {
        $response = Http::withHeaders($this->headers())
            ->post("{$this->baseUrl}/customers/{$customerId}/virtual_accounts", [
                'source' => $source,
                'destination' => $destination,
                'developer_fee_percent' => $developerFeePercent
            ]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('Bridge createVirtualAccount failed', [
            'response' => $response->body(),
        ]);

        return null;
    }

    public function makeTransfer(array $payload)
    {
        $response = Http::withHeaders($this->headers())
            ->post("{$this->baseUrl}/transfers", $payload);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('Bridge makeTransfer failed', [
            'response' => $response->body(),
        ]);

        return null;
    }

    public function submitKyc(string $customerId, array $kycData)
{
    $response = Http::withHeaders($this->headers())
        ->post("{$this->baseUrl}/customers/{$customerId}/kyc", $kycData);

    if ($response->successful()) {
        return $response->json();
    }

    Log::error('Bridge submitKyc failed', [
        'customer_id' => $customerId,
        'response' => $response->body(),
    ]);

    return null;
}

}
