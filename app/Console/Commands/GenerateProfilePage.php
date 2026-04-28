<?php

namespace App\Console\Commands;

use App\Http\Integrations\Cloudflare\R2Connector;
use App\Http\Integrations\Cloudflare\Requests\UploadHtmlRequest;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:gen-profile-page')]
#[Description('Command description')]
class GenerateProfilePage extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filename = "invoice_" . time() . ".html";
        $html = "<html><body><h1>Hello World</h1></body></html>";

        $r2Connector = new R2Connector();
        $request = new UploadHtmlRequest('my-bucket', $filename, $html);
        $response = $r2Connector->send($request);

        if ($response->successful()) {
            $publicUrl = "https://files.yourdomain.com/" . $filename;

            return $publicUrl;
        }
    }
}
