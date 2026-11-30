<?php

namespace App\Services\Providers;

use App\Models\Provider as ProviderModel;
use App\Models\VideoRequest;
use App\Services\Providers\Contracts\VideoProviderInterface;
use App\Services\Providers\DTO\ProviderCapabilities;
use App\Services\Providers\DTO\ProviderResult;
use App\Services\Providers\Enums\ProviderErrorCode;
use App\Services\Security\UrlSecurityService;
use App\Services\Security\UrlValidationException;
use Illuminate\Support\Str;

class ProviderManager
{
    /** @var array<string, VideoProviderInterface> */
    private array $providers = [];

    /**
     * @param  iterable<VideoProviderInterface>  $providers
     */
    public function __construct(
        iterable $providers,
        private readonly UrlSecurityService $urlSecurity,
    ) {
        foreach ($providers as $provider) {
            $this->register($provider);
        }
    }

    public function register(VideoProviderInterface $provider): void
    {
        $this->providers[$provider->slug()] = $provider;
    }

    /**
     * @return array<string, VideoProviderInterface>
     */
    public function all(): array
    {
        return $this->providers;
    }

    public function get(string $slug): ?VideoProviderInterface
    {
        return $this->providers[$slug] ?? null;
    }

    public function resolveByUrl(string $url): ?VideoProviderInterface
    {
        foreach ($this->providers as $provider) {
            if ($provider->supportsUrl($url)) {
                return $provider;
            }
        }

        return null;
    }

    public function publicProviders(string $locale = 'en'): array
    {
        $records = ProviderModel::query()->orderBy('sort_order')->get()->keyBy('slug');
        $list = [];

        foreach ($this->providers as $slug => $provider) {
            $record = $records->get($slug) ?? new ProviderModel([
                'slug' => $slug,
                'name' => $provider->name(),
                'is_enabled' => true,
                'downloads_enabled' => false,
                'requires_authorization' => true,
                'allowed_domains' => $provider->allowedDomains(),
            ]);

            $capabilities = $provider->checkCapabilities($record, $locale);

            $list[] = [
                'slug' => $slug,
                'name' => $record->name ?: $provider->name(),
                'is_enabled' => (bool) $record->is_enabled,
                'allowed_domains' => $record->allowed_domains ?: $provider->allowedDomains(),
                'capabilities' => $capabilities->toArray(),
            ];
        }

        return $list;
    }

    public function inspect(string $rawUrl, string $ipAddress, string $locale = 'en'): ProviderResult
    {
        $startedAt = microtime(true);

        try {
            // 1. Global SSRF, scheme, private IP, and DNS rebinding validation BEFORE provider resolution.
            $securityCheck = $this->urlSecurity->validateAndInspect($rawUrl, [], verifyDns: true);
        } catch (UrlValidationException $e) {
            $result = new ProviderResult(
                success: false,
                status: 'blocked',
                providerSlug: 'unknown',
                providerName: 'Unknown',
                errorCode: $e->errorCode,
                message: $e->getMessage(),
            );
            $this->logRequest($rawUrl, 'inspect', $result, $ipAddress, $locale, $startedAt);

            return $result;
        }

        $provider = $this->resolveByUrl($securityCheck['normalized_url']);

        if (! $provider) {
            $result = new ProviderResult(
                success: false,
                status: 'unsupported',
                providerSlug: 'unknown',
                providerName: 'Unsupported Platform',
                normalizedUrl: $securityCheck['normalized_url'],
                errorCode: ProviderErrorCode::UNSUPPORTED_PROVIDER->value,
                message: $locale === 'ar'
                    ? 'هذه المنصة غير مدعومة حالياً. المنصات المدعومة هي: يوتيوب وإنستغرام وفيسبوك.'
                    : 'This domain is not currently supported. Supported platforms are YouTube, Instagram, and Facebook.',
            );
            $this->logRequest($securityCheck['normalized_url'], 'inspect', $result, $ipAddress, $locale, $startedAt);

            return $result;
        }

        $record = $this->findOrDefaultRecord($provider);

        if (! $record->is_enabled) {
            $result = new ProviderResult(
                success: false,
                status: 'blocked',
                providerSlug: $provider->slug(),
                providerName: $provider->name(),
                normalizedUrl: $securityCheck['normalized_url'],
                capabilities: new ProviderCapabilities(
                    enabled: false,
                    metadataInspection: false,
                    downloadPermitted: false,
                    requiresOwnerAuthorization: true,
                    complianceSummary: $locale === 'ar'
                        ? 'تم تعطيل هذا المزود مؤقتاً من قبل إدارة المنصة.'
                        : 'This provider is currently disabled by the platform administrator.',
                    downloadBlockedReason: $locale === 'ar'
                        ? 'المزود معطل حالياً.'
                        : 'Provider is currently disabled.',
                ),
                errorCode: ProviderErrorCode::PROVIDER_DISABLED->value,
                message: $locale === 'ar'
                    ? 'تم تعطيل دعم هذه المنصة مؤقتاً من لوحة التحكم.'
                    : 'This platform integration is currently disabled by the administrator.',
            );
            $this->logRequest($securityCheck['normalized_url'], 'inspect', $result, $ipAddress, $locale, $startedAt);

            return $result;
        }

        $result = $provider->fetchMetadata($securityCheck['normalized_url'], $record, $locale);
        $this->logRequest($result->normalizedUrl ?? $securityCheck['normalized_url'], 'inspect', $result, $ipAddress, $locale, $startedAt);

        return $result;
    }

    public function requestDownload(string $rawUrl, string $formatId, string $ipAddress, string $locale = 'en'): ProviderResult
    {
        $startedAt = microtime(true);

        try {
            $securityCheck = $this->urlSecurity->validateAndInspect($rawUrl, [], verifyDns: true);
        } catch (UrlValidationException $e) {
            $result = new ProviderResult(
                success: false,
                status: 'blocked',
                providerSlug: 'unknown',
                providerName: 'Unknown',
                errorCode: $e->errorCode,
                message: $e->getMessage(),
            );
            $this->logRequest($rawUrl, 'download', $result, $ipAddress, $locale, $startedAt);

            return $result;
        }

        $provider = $this->resolveByUrl($securityCheck['normalized_url']);

        if (! $provider) {
            $result = new ProviderResult(
                success: false,
                status: 'unsupported',
                providerSlug: 'unknown',
                providerName: 'Unsupported Platform',
                normalizedUrl: $securityCheck['normalized_url'],
                errorCode: ProviderErrorCode::UNSUPPORTED_PROVIDER->value,
                message: $locale === 'ar'
                    ? 'هذه المنصة غير مدعومة للتنزيل.'
                    : 'This platform is not supported.',
            );
            $this->logRequest($securityCheck['normalized_url'], 'download', $result, $ipAddress, $locale, $startedAt);

            return $result;
        }

        $record = $this->findOrDefaultRecord($provider);

        if (! $record->is_enabled) {
            $result = new ProviderResult(
                success: false,
                status: 'blocked',
                providerSlug: $provider->slug(),
                providerName: $provider->name(),
                normalizedUrl: $securityCheck['normalized_url'],
                errorCode: ProviderErrorCode::PROVIDER_DISABLED->value,
                message: $locale === 'ar'
                    ? 'هذا المزود معطل حالياً.'
                    : 'This provider is currently disabled.',
            );
            $this->logRequest($securityCheck['normalized_url'], 'download', $result, $ipAddress, $locale, $startedAt);

            return $result;
        }

        $result = $provider->processDownload($securityCheck['normalized_url'], $formatId, $record, $locale);
        $this->logRequest($result->normalizedUrl ?? $securityCheck['normalized_url'], 'download', $result, $ipAddress, $locale, $startedAt);

        return $result;
    }

    private function findOrDefaultRecord(VideoProviderInterface $provider): ProviderModel
    {
        return ProviderModel::query()->where('slug', $provider->slug())->first()
            ?? new ProviderModel([
                'slug' => $provider->slug(),
                'name' => $provider->name(),
                'is_enabled' => true,
                'downloads_enabled' => false,
                'requires_authorization' => true,
                'allowed_domains' => $provider->allowedDomains(),
            ]);
    }

    private function logRequest(
        string $url,
        string $actionType,
        ProviderResult $result,
        string $ipAddress,
        string $locale,
        float $startedAt
    ): void {
        $elapsedMs = (int) round((microtime(true) - $startedAt) * 1000);
        $safeUrl = Str::limit($url, 2000, '');

        try {
            VideoRequest::query()->create([
                'uuid' => (string) Str::uuid(),
                'provider_slug' => $result->providerSlug,
                'normalized_url' => $safeUrl,
                'url_hash' => hash('sha256', $safeUrl),
                'action_type' => $actionType,
                'status' => $result->status,
                'error_code' => $result->errorCode,
                'error_message' => $result->message ? Str::limit($result->message, 480) : null,
                'response_time_ms' => max(0, $elapsedMs),
                'ip_hash' => hash('sha256', $ipAddress.'|'.config('app.key')),
                'locale' => in_array($locale, ['en', 'ar'], true) ? $locale : 'en',
                'metadata_summary' => $result->metadata !== [] ? [
                    'title' => $result->metadata['title'] ?? null,
                    'author_name' => $result->metadata['author_name'] ?? null,
                    'source' => $result->metadata['source'] ?? null,
                ] : null,
            ]);
        } catch (\Throwable) {
            // Never fail user requests if telemetry logging fails.
        }
    }
}
