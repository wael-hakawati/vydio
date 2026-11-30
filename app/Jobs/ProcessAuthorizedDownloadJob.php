<?php

namespace App\Jobs;

use App\Services\Providers\ProviderManager;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessAuthorizedDownloadJob implements ShouldQueue
{
    use Queueable;

    public int $timeout;

    public int $tries;

    public function __construct(
        public readonly string $url,
        public readonly string $formatId,
        public readonly string $ipAddress,
        public readonly string $locale = 'en',
    ) {
        $this->timeout = (int) config('vydio.queue.job_timeout', 45);
        $this->tries = (int) config('vydio.queue.job_tries', 2);
    }

    public function handle(ProviderManager $providerManager): void
    {
        $result = $providerManager->requestDownload(
            $this->url,
            $this->formatId,
            $this->ipAddress,
            $this->locale
        );

        Log::info('Authorized download job processed', [
            'provider' => $result->providerSlug,
            'status' => $result->status,
            'error_code' => $result->errorCode,
        ]);
    }
}
