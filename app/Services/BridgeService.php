<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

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
        return Http::withHeaders($this->headers())
            ->post("{$this->baseUrl}/kyc_links", $data)
            ->throw()
            ->json();
    }

    public function createWallet(string $customerId, string $chain = 'solana')
    {
        return Http::withHeaders($this->headers())
            ->post("{$this->baseUrl}/customers/{$customerId}/wallets", [
                'chain' => $chain
            ])
            ->throw()
            ->json();
    }

    public function createVirtualAccount(string $customerId, array $source, array $destination, $developerFeePercent = 0)
    {
        return Http::withHeaders($this->headers())
            ->post("{$this->baseUrl}/customers/{$customerId}/virtual_accounts", [
                'source' => $source,
                'destination' => $destination,
                'developer_fee_percent' => $developerFeePercent
            ])
            ->throw()
            ->json();
    }

    public function makeTransfer(array $payload)
    {
        return Http::withHeaders($this->headers())
            ->post("{$this->baseUrl}/transfers", $payload)
            ->throw()
            ->json();
    }
}
