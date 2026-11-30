<?php

namespace App\Services\Providers\Contracts;

use App\Models\Provider as ProviderModel;
use App\Services\Providers\DTO\MediaFormat;
use App\Services\Providers\DTO\ProviderCapabilities;
use App\Services\Providers\DTO\ProviderResult;
use App\Services\Providers\DTO\ProviderValidationResult;

interface VideoProviderInterface
{
    public function slug(): string;

    public function name(): string;

    /**
     * @return array<int, string>
     */
    public function allowedDomains(): array;

    public function supportsUrl(string $url): bool;

    public function validateUrl(string $url): ProviderValidationResult;

    public function checkCapabilities(ProviderModel $providerRecord, string $locale = 'en'): ProviderCapabilities;

    public function fetchMetadata(string $url, ProviderModel $providerRecord, string $locale = 'en'): ProviderResult;

    /**
     * @return array<int, MediaFormat>
     */
    public function availableFormats(string $url, ProviderModel $providerRecord, string $locale = 'en'): array;

    public function processDownload(string $url, string $formatId, ProviderModel $providerRecord, string $locale = 'en'): ProviderResult;
}
