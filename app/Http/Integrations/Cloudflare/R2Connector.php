<?php

namespace App\Http\Integrations\Cloudflare;
use Saloon\Http\Connector;
use Saloon\Http\Auth\TokenAuthenticator;

class R2Connector extends Connector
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
        return "https://{$this->accountId}.r2.cloudflarestorage.com";
    }

    protected function defaultAuth(): TokenAuthenticator
    {
        // Note: R2 usually uses AWS V4 Signing, but for simple PUTs,
        // you can use an API token if configured.
        return new TokenAuthenticator($this->apiToken);
    }
}
