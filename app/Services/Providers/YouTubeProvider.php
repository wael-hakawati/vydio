<?php

namespace App\Services\Providers;

use App\Models\Provider as ProviderModel;
use App\Services\Providers\DTO\MediaFormat;
use App\Services\Providers\DTO\ProviderCapabilities;
use App\Services\Providers\DTO\ProviderResult;
use App\Services\Providers\DTO\ProviderValidationResult;
use App\Services\Providers\Enums\ProviderErrorCode;
use App\Services\Security\UrlValidationException;
use Illuminate\Support\Facades\Http;

class YouTubeProvider extends AbstractVideoProvider
{
    public function slug(): string
    {
        return 'youtube';
    }

    public function name(): string
    {
        return 'YouTube';
    }

    public function allowedDomains(): array
    {
        return ['youtube.com', 'youtu.be'];
    }

    public function validateUrl(string $url): ProviderValidationResult
    {
        try {
            $inspected = $this->guardUrl($url, verifyDns: false);
        } catch (UrlValidationException $e) {
            return ProviderValidationResult::invalid($e->errorCode, $e->getMessage());
        }

        $normalized = $inspected['normalized_url'];
        $videoId = $this->extractVideoId($normalized);

        if ($videoId === null) {
            return ProviderValidationResult::invalid(
                ProviderErrorCode::INVALID_URL->value,
                'Please provide a valid YouTube video, Shorts, or youtu.be link containing a video ID.'
            );
        }

        return ProviderValidationResult::valid(
            sprintf('https://www.youtube.com/watch?v=%s', $videoId),
            $videoId
        );
    }

    public function checkCapabilities(ProviderModel $providerRecord, string $locale = 'en'): ProviderCapabilities
    {
        $hasAuthorizedMechanism = (bool) config('vydio.youtube.authorized_download_enabled', false)
            && ! empty(config('vydio.youtube.authorized_api_endpoint'));

        $downloadPermitted = $providerRecord->is_enabled
            && $providerRecord->downloads_enabled
            && $hasAuthorizedMechanism;

        $defaultReason = $locale === 'ar'
            ? 'تنزيل فيديوهات يوتيوب معطل التزاماً بشروط خدمة يوتيوب وحقوق الملكية الفكرية، ما لم تتوفر آلية تنزيل رسمية ومصرح بها من صاحب المحتوى.'
            : 'YouTube downloads are disabled to comply with YouTube Terms of Service and copyright rules unless an authorized download mechanism is configured and permitted by the content owner.';

        $notice = $providerRecord->complianceNotice($locale) ?: $defaultReason;

        return new ProviderCapabilities(
            enabled: $providerRecord->is_enabled,
            metadataInspection: $providerRecord->is_enabled && (bool) config('vydio.youtube.oembed_enabled', true),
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
                message: $validation->message ?? 'Invalid YouTube URL.',
            );
        }

        $metadata = [
            'video_id' => $validation->mediaId,
            'canonical_url' => $validation->normalizedUrl,
            'source' => 'url_analysis',
        ];

        if ($capabilities->metadataInspection) {
            $oembedUrl = 'https://www.youtube.com/oembed?url='.rawurlencode($validation->normalizedUrl).'&format=json';

            try {
                $this->urlSecurity->validateAndInspect($oembedUrl, ['youtube.com'], verifyDns: true);

                $response = Http::timeout((int) config('vydio.security.http_timeout_seconds', 8))
                    ->withoutRedirecting()
                    ->acceptJson()
                    ->get($oembedUrl);

                if ($response->successful() && is_array($response->json())) {
                    $data = $response->json();
                    $metadata = array_merge($metadata, [
                        'title' => isset($data['title']) ? (string) $data['title'] : null,
                        'author_name' => isset($data['author_name']) ? (string) $data['author_name'] : null,
                        'author_url' => isset($data['author_url']) ? (string) $data['author_url'] : null,
                        'thumbnail_url' => isset($data['thumbnail_url']) ? (string) $data['thumbnail_url'] : null,
                        'width' => isset($data['width']) ? (int) $data['width'] : null,
                        'height' => isset($data['height']) ? (int) $data['height'] : null,
                        'provider_name' => 'YouTube',
                        'source' => 'official_oembed',
                    ]);
                }
            } catch (\Throwable) {
                // Gracefully degrade to URL-only metadata without exposing internal network errors.
                $metadata['oembed_status'] = 'unavailable';
            }
        }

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
            errorCode: $capabilities->downloadPermitted ? null : ProviderErrorCode::DOWNLOAD_NOT_PERMITTED->value,
            message: $capabilities->downloadPermitted
                ? ($locale === 'ar' ? 'تم فحص رابط يوتيوب بنجاح.' : 'YouTube URL inspected successfully.')
                : $capabilities->downloadBlockedReason,
        );
    }

    public function availableFormats(string $url, ProviderModel $providerRecord, string $locale = 'en'): array
    {
        $capabilities = $this->checkCapabilities($providerRecord, $locale);

        if (! $capabilities->downloadPermitted) {
            return [
                new MediaFormat(
                    formatId: 'metadata-only',
                    label: $locale === 'ar' ? 'بيانات وصفية مصرح بها فقط (oEmbed)' : 'Authorized Metadata Only (oEmbed)',
                    container: 'json',
                    resolution: null,
                    downloadable: false,
                    note: $capabilities->downloadBlockedReason,
                ),
            ];
        }

        return [
            new MediaFormat(
                formatId: 'authorized-mp4-hd',
                label: 'Authorized MP4 (HD)',
                container: 'mp4',
                resolution: '1080p',
                downloadable: true,
                note: 'Provided via configured authorized download integration.',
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

        if (! $capabilities->downloadPermitted) {
            return new ProviderResult(
                success: false,
                status: 'unsupported',
                providerSlug: $this->slug(),
                providerName: $this->name(),
                normalizedUrl: $validation->normalizedUrl,
                mediaId: $validation->mediaId,
                capabilities: $capabilities,
                errorCode: ProviderErrorCode::DOWNLOAD_NOT_PERMITTED->value,
                message: $capabilities->downloadBlockedReason,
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
            errorCode: ProviderErrorCode::AUTHORIZATION_REQUIRED->value,
            message: $locale === 'ar'
                ? 'يتطلب التنزيل تفويضاً رسمياً صالحاً من مالك المحتوى.'
                : 'Downloading requires a valid content-owner authorization token from an official YouTube integration.',
        );
    }

    private function extractVideoId(string $url): ?string
    {
        $parts = parse_url($url);
        if (! is_array($parts)) {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        $path = trim($parts['path'] ?? '', '/');

        if ($host === 'youtu.be' || str_ends_with($host, '.youtu.be')) {
            $candidate = explode('/', $path)[0] ?? '';

            return $this->isValidYouTubeId($candidate) ? $candidate : null;
        }

        if (! empty($parts['query'])) {
            parse_str($parts['query'], $query);
            if (! empty($query['v']) && is_string($query['v']) && $this->isValidYouTubeId($query['v'])) {
                return $query['v'];
            }
        }

        if (preg_match('#^(?:shorts|embed|live)/([A-Za-z0-9_-]{11})(?:/|$)#', $path, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }

    private function isValidYouTubeId(string $id): bool
    {
        return preg_match('/^[A-Za-z0-9_-]{11}$/', $id) === 1;
    }
}
