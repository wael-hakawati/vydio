<?php

namespace App\Services\Providers;

use App\Models\Provider as ProviderModel;
use App\Services\Providers\DTO\MediaFormat;
use App\Services\Providers\DTO\ProviderCapabilities;
use App\Services\Providers\DTO\ProviderResult;
use App\Services\Providers\DTO\ProviderValidationResult;
use App\Services\Providers\Enums\ProviderErrorCode;
use App\Services\Security\UrlValidationException;

class FacebookProvider extends AbstractVideoProvider
{
    public function slug(): string
    {
        return 'facebook';
    }

    public function name(): string
    {
        return 'Facebook';
    }

    public function allowedDomains(): array
    {
        return ['facebook.com', 'fb.watch'];
    }

    public function validateUrl(string $url): ProviderValidationResult
    {
        try {
            $inspected = $this->guardUrl($url, verifyDns: false);
        } catch (UrlValidationException $e) {
            return ProviderValidationResult::invalid($e->errorCode, $e->getMessage());
        }

        $normalized = $inspected['normalized_url'];
        $mediaId = $this->extractMediaId($normalized);

        if ($mediaId === null) {
            return ProviderValidationResult::invalid(
                ProviderErrorCode::INVALID_URL->value,
                'Please provide a valid Facebook Watch, Reel, video, or fb.watch link.'
            );
        }

        return ProviderValidationResult::valid($normalized, $mediaId);
    }

    public function checkCapabilities(ProviderModel $providerRecord, string $locale = 'en'): ProviderCapabilities
    {
        $hasGraphToken = ! empty(config('vydio.facebook.graph_api_token'));
        $downloadPermitted = $providerRecord->is_enabled
            && $providerRecord->downloads_enabled
            && (bool) config('vydio.facebook.authorized_download_enabled', false)
            && $hasGraphToken;

        $defaultNotice = $locale === 'ar'
            ? 'تنزيل فيديوهات فيسبوك غير متاح إلا عبر واجهة Meta Graph API الرسمية وبإذن صريح من مالك المحتوى.'
            : 'Facebook video downloads are only available through an authorized Meta Graph API integration with explicit permission from the content owner.';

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
                message: $validation->message ?? 'Invalid Facebook URL.',
            );
        }

        $metadata = [
            'media_id' => $validation->mediaId,
            'canonical_url' => $validation->normalizedUrl,
            'provider_name' => 'Facebook',
            'source' => 'url_analysis',
        ];

        return new ProviderResult(
            success: true,
            status: $capabilities->downloadPermitted ? 'inspected' : 'unsupported',
            providerSlug: $this->slug(),
            providerName: $this->name(),
            normalizedUrl: $validation->normalizedUrl,
            mediaId: $validation->mediaId,
            capabilities: $capabilities,
            metadata: $metadata,
            formats: $this->availableFormats($validation->normalizedUrl, $providerRecord, $locale),
            errorCode: $capabilities->downloadPermitted ? null : ProviderErrorCode::AUTHORIZATION_REQUIRED->value,
            message: $capabilities->downloadPermitted
                ? ($locale === 'ar' ? 'تم فحص رابط فيسبوك بنجاح.' : 'Facebook URL inspected successfully.')
                : $capabilities->downloadBlockedReason,
        );
    }

    public function availableFormats(string $url, ProviderModel $providerRecord, string $locale = 'en'): array
    {
        $capabilities = $this->checkCapabilities($providerRecord, $locale);

        return [
            new MediaFormat(
                formatId: $capabilities->downloadPermitted ? 'authorized-fb-mp4' : 'authorization-required',
                label: $capabilities->downloadPermitted
                    ? 'Authorized Facebook Media (Graph API)'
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

    private function extractMediaId(string $url): ?string
    {
        $parts = parse_url($url);
        if (! is_array($parts)) {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        $path = trim($parts['path'] ?? '', '/');

        if ($host === 'fb.watch' || str_ends_with($host, '.fb.watch')) {
            $segment = explode('/', $path)[0] ?? '';

            return preg_match('/^[A-Za-z0-9_-]{4,64}$/', $segment) === 1 ? $segment : null;
        }

        if (! empty($parts['query'])) {
            parse_str($parts['query'], $query);
            if (! empty($query['v']) && is_string($query['v']) && preg_match('/^[0-9]{5,30}$/', $query['v']) === 1) {
                return $query['v'];
            }
        }

        if (preg_match('#(?:videos|reel|reels)/([0-9]{5,30})(?:/|$)#', $path, $matches) === 1) {
            return $matches[1];
        }

        if (preg_match('#^share/[vr]/([A-Za-z0-9_-]{5,64})(?:/|$)#', $path, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }
}
