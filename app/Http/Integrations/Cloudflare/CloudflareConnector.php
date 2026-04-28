<?php

namespace App\Http\Integrations\Cloudflare;

use Saloon\Http\Auth\TokenAuthenticator;
use Saloon\Http\Connector;

class CloudflareConnector extends Connector
{
    public string $apiToken;

    public string $accountId;

    public function __construct()
    {
        $this->apiToken = config('services.cloudflare.api_token');
        $this->accountId = config('services.cloudflare.account_id');
    }

    public function resolveBaseUrl(): string
    {
        return "https://api.cloudflare.com/client/v4/accounts/{$this->accountId}";
    }

    protected function defaultAuth(): TokenAuthenticator
    {
        return new TokenAuthenticator($this->apiToken);
    }

    protected function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }
}
