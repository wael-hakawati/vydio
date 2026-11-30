<?php

namespace App\Services\Providers\DTO;

class ProviderCapabilities
{
    public function __construct(
        public readonly bool $enabled,
        public readonly bool $metadataInspection,
        public readonly bool $downloadPermitted,
        public readonly bool $requiresOwnerAuthorization,
        public readonly string $complianceSummary,
        public readonly ?string $downloadBlockedReason = null,
    ) {}

    public function toArray(): array
    {
        return [
            'enabled' => $this->enabled,
            'metadata_inspection' => $this->metadataInspection,
            'download_permitted' => $this->downloadPermitted,
            'requires_owner_authorization' => $this->requiresOwnerAuthorization,
            'compliance_summary' => $this->complianceSummary,
            'download_blocked_reason' => $this->downloadBlockedReason,
        ];
    }
}
