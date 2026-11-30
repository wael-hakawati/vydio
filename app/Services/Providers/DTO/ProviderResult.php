<?php

namespace App\Services\Providers\DTO;

class ProviderResult
{
    /**
     * @param  array<string, mixed>  $metadata
     * @param  array<int, MediaFormat>  $formats
     */
    public function __construct(
        public readonly bool $success,
        public readonly string $status,
        public readonly string $providerSlug,
        public readonly string $providerName,
        public readonly ?string $normalizedUrl = null,
        public readonly ?string $mediaId = null,
        public readonly ?ProviderCapabilities $capabilities = null,
        public readonly array $metadata = [],
        public readonly array $formats = [],
        public readonly ?string $errorCode = null,
        public readonly ?string $message = null,
        public readonly ?string $downloadUrl = null,
        public readonly ?string $expiresAt = null,
    ) {}

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'status' => $this->status,
            'provider' => [
                'slug' => $this->providerSlug,
                'name' => $this->providerName,
            ],
            'normalized_url' => $this->normalizedUrl,
            'media_id' => $this->mediaId,
            'capabilities' => $this->capabilities?->toArray(),
            'metadata' => $this->metadata,
            'formats' => array_map(fn (MediaFormat $format) => $format->toArray(), $this->formats),
            'error_code' => $this->errorCode,
            'message' => $this->message,
            'download' => $this->downloadUrl ? [
                'url' => $this->downloadUrl,
                'expires_at' => $this->expiresAt,
            ] : null,
        ];
    }
}
