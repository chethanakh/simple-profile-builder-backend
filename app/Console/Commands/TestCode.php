<?php

namespace App\Console\Commands;

use App\Http\Integrations\Cloudflare\CloudflareConnector;
use App\Http\Integrations\Cloudflare\Requests\UpdateKVRequest;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:tc')]
#[Description('Command description')]
class TestCode extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing code');

        $cloudflareConnector = new CloudflareConnector;
        $updateKVRequest = new UpdateKVRequest(
            namespaceId: config('services.cloudflare.kv_namespace_id'),
            key: 'chethana',
            value: 'https://api.whatsapp.com/send?phone=94773111328&text=hello%20chethana%20kalpa'
        );

        $responce = $cloudflareConnector->send($updateKVRequest);

        dd($responce->json());
    }
}
