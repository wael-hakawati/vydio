<?php

namespace App\Services\Providers;

use App\Models\Provider as ProviderModel;
use App\Services\Providers\DTO\MediaFormat;
use App\Services\Providers\DTO\ProviderCapabilities;
use App\Services\Providers\DTO\ProviderResult;
use App\Services\Providers\DTO\ProviderValidationResult;
use App\Services\Providers\Enums\ProviderErrorCode;
use App\Services\Security\UrlValidationException;

class InstagramProvider extends AbstractVideoProvider
{
    public function slug(): string
    {
        return 'instagram';
    }

    public function name(): string
    {
        return 'Instagram';
    }

    public function allowedDomains(): array
    {
        return ['instagram.com'];
    }

    public function validateUrl(string $url): ProviderValidationResult
    {
        try {
            $inspected = $this->guardUrl($url, verifyDns: false);
        } catch (UrlValidationException $e) {
            return ProviderValidationResult::invalid($e->errorCode, $e->getMessage());
        }

        $parts = parse_url($inspected['normalized_url']);
        $path = trim($parts['path'] ?? '', '/');

        if (preg_match('#^(?:p|reel|reels|tv)/([A-Za-z0-9_-]{5,40})(?:/|$)#', $path, $matches) !== 1) {
            return ProviderValidationResult::invalid(
                ProviderErrorCode::INVALID_URL->value,
                'Please provide a valid Instagram post, Reel, or IGTV URL (e.g., instagram.com/reel/...).'
            );
        }

        $shortcode = $matches[1];
        $segment = str_starts_with($path, 'p/') ? 'p' : 'reel';

        return ProviderValidationResult::valid(
            sprintf('https://www.instagram.com/%s/%s/', $segment, $shortcode),
            $shortcode
        );
    }

    public function checkCapabilities(ProviderModel $providerRecord, string $locale = 'en'): ProviderCapabilities
    {
        $hasGraphToken = ! empty(config('vydio.instagram.graph_api_token'));
        $downloadPermitted = $providerRecord->is_enabled
            && $providerRecord->downloads_enabled
            && (bool) config('vydio.instagram.authorized_download_enabled', false)
            && $hasGraphToken;

        $defaultNotice = $locale === 'ar'
            ? 'لا تدعم منصة فيدو تجاوز قيود الدخول أو تنزيل محتوى إنستغرام دون تفويض رسمي عبر Meta Graph API وموافقة مالك المحتوى.'
            : 'Vydio does not bypass Instagram authentication or scrape media. Metadata and downloads require an official Meta Graph API integration authorized by the content owner.';

        $notice = $providerRecord->complianceNotice($locale) ?: $defaultNotice;

        return new ProviderCapabilities(
            enabled: $providerRecord->is_enabled,
            metadataInspection: $providerRecord->is_enabled && $hasGraphToken,
            downloadPermitted: $downloadPermitted,
            requiresOwnerAuthorization: true,
            complianceSummary: $notice,
            downloadBlockedReason: $downloadPermitted ? null : $notice,
        );
    }

    public function fetchMetadata(string $url, ProviderModel $providerRecord, string $locale = 'en'): ProviderResult
    {
        $validation = $this->validateUrl($url);
        $capabilities = $this->checkCapabilities($providerRecord, $locale);

        if (! $validation->valid || ! $validation->normalizedUrl) {
            return new ProviderResult(
                success: false,
                status: 'failed',
                providerSlug: $this->slug(),
                providerName: $this->name(),
                capabilities: $capabilities,
                errorCode: $validation->errorCode ?? ProviderErrorCode::INVALID_URL->value,
                message: $validation->message ?? 'Invalid Instagram URL.',
            );
        }

        $metadata = [
            'shortcode' => $validation->mediaId,
            'canonical_url' => $validation->normalizedUrl,
            'provider_name' => 'Instagram',
            'source' => 'url_analysis',
        ];

        $formats = $this->availableFormats($validation->normalizedUrl, $providerRecord, $locale);

        return new ProviderResult(
            success: true,
            status: $capabilities->downloadPermitted ? 'inspected' : 'unsupported',
            providerSlug: $this->slug(),
            providerName: $this->name(),
            normalizedUrl: $validation->normalizedUrl,
            mediaId: $validation->mediaId,
            capabilities: $capabilities,
            metadata: $metadata,
            formats: $formats,
            errorCode: $capabilities->downloadPermitted ? null : ProviderErrorCode::AUTHORIZATION_REQUIRED->value,
            message: $capabilities->downloadPermitted
                ? ($locale === 'ar' ? 'تم فحص رابط إنستغرام بنجاح.' : 'Instagram URL inspected successfully.')
                : $capabilities->downloadBlockedReason,
        );
    }

    public function availableFormats(string $url, ProviderModel $providerRecord, string $locale = 'en'): array
    {
        $capabilities = $this->checkCapabilities($providerRecord, $locale);

        return [
            new MediaFormat(
                formatId: $capabilities->downloadPermitted ? 'authorized-ig-mp4' : 'authorization-required',
                label: $capabilities->downloadPermitted
                    ? 'Authorized Instagram Media (Graph API)'
                    : ($locale === 'ar' ? 'يتطلب تفويض Meta Graph API' : 'Meta Graph API Authorization Required'),
                container: $capabilities->downloadPermitted ? 'mp4' : 'none',
                resolution: null,
                downloadable: $capabilities->downloadPermitted,
                note: $capabilities->downloadBlockedReason,
            ),
        ];
    }

    public function processDownload(string $url, string $formatId, ProviderModel $providerRecord, string $locale = 'en'): ProviderResult
    {
        $validation = $this->validateUrl($url);
        $capabilities = $this->checkCapabilities($providerRecord, $locale);

        if (! $validation->valid) {
            return new ProviderResult(
                success: false,
                status: 'failed',
                providerSlug: $this->slug(),
                providerName: $this->name(),
                capabilities: $capabilities,
                errorCode: $validation->errorCode,
                message: $validation->message,
            );
        }

        return new ProviderResult(
            success: false,
            status: 'unsupported',
            providerSlug: $this->slug(),
            providerName: $this->name(),
            normalizedUrl: $validation->normalizedUrl,
            mediaId: $validation->mediaId,
            capabilities: $capabilities,
            errorCode: $capabilities->downloadPermitted
                ? ProviderErrorCode::AUTHORIZATION_REQUIRED->value
                : ProviderErrorCode::DOWNLOAD_NOT_PERMITTED->value,
            message: $capabilities->downloadBlockedReason
                ?? ($locale === 'ar' ? 'التنزيل غير متاح بدون تصريح رسمي من مالك المحتوى.' : 'Download is not permitted without explicit owner authorization.'),
        );
    }
}
