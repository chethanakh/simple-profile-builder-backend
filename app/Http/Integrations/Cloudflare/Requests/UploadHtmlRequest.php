<?php

namespace App\Http\Integrations\Cloudflare\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Traits\Body\HasStringBody;

class UploadHtmlRequest extends Request implements HasBody
{
    use HasStringBody;

    protected Method $method = Method::PUT;

    public function __construct(
        protected string $bucketName,
        protected string $filename,
        protected string $htmlContent
    ) {}

    public function resolveEndpoint(): string
    {
        return "/{$this->bucketName}/{$this->filename}";
    }

    protected function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'text/html',
        ];
    }

    protected function defaultBody(): string
    {
        return $this->htmlContent;
    }
}
