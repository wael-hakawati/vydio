<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanupTempDownloadsCommand extends Command
{
    protected $signature = 'vydio:cleanup-temp';

    protected $description = 'Remove expired temporary processing artifacts (Vydio never permanently stores video files).';

    public function handle(): int
    {
        $disk = Storage::disk('local');
        $directory = 'vydio-temp';

        if (! $disk->exists($directory)) {
            $this->info('Temporary directory is clean.');

            return self::SUCCESS;
        }

        $ttlSeconds = max(60, (int) config('vydio.security.temp_download_ttl_minutes', 15) * 60);
        $now = time();
        $deleted = 0;

        foreach ($disk->allFiles($directory) as $file) {
            $lastModified = $disk->lastModified($file);
            if (($now - $lastModified) >= $ttlSeconds) {
                $disk->delete($file);
                $deleted++;
            }
        }

        $this->info("Cleaned {$deleted} expired temporary file(s).");

        return self::SUCCESS;
    }
}
