<?php

namespace App\Http\Integrations\Cloudflare\Requests;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasStringBody;

class UpdateKVRequest extends Request implements HasBody
{
    use HasStringBody;

    protected Method $method = Method::PUT;

    public function __construct(
        protected string $namespaceId,
        protected string $key,
        protected string $value
    ) {}

    public function resolveEndpoint(): string
    {
        return "/storage/kv/namespaces/{$this->namespaceId}/values/{$this->key}";
    }

    protected function defaultBody(): string
    {
        return $this->value;
    }
}
