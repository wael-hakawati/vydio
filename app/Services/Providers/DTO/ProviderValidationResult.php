<?php

namespace App\Services\Providers\DTO;

class ProviderValidationResult
{
    public function __construct(
        public readonly bool $valid,
        public readonly ?string $normalizedUrl = null,
        public readonly ?string $mediaId = null,
        public readonly ?string $errorCode = null,
        public readonly ?string $message = null,
    ) {}

    public static function valid(string $normalizedUrl, ?string $mediaId = null): self
    {
        return new self(true, $normalizedUrl, $mediaId);
    }

    public static function invalid(string $errorCode, string $message): self
    {
        return new self(false, null, null, $errorCode, $message);
    }
}
