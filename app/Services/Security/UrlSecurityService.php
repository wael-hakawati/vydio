<?php

namespace App\Services\Security;

class UrlSecurityService
{
    private const BLOCKED_HOSTNAMES = [
        'localhost',
        'localhost.localdomain',
        'ip6-localhost',
        'ip6-loopback',
        'metadata.google.internal',
        'metadata',
        '169.254.169.254',
    ];

    /**
     * Validate, normalize, and SSRF-check a URL against an optional strict domain allowlist.
     *
     * @param  array<int, string>  $allowedDomains
     * @return array{normalized_url: string, host: string, resolved_ips: array<int, string>}
     */
    public function validateAndInspect(string $rawUrl, array $allowedDomains = [], bool $verifyDns = true): array
    {
        $url = trim($rawUrl);

        if ($url === '' || strlen($url) > (int) config('vydio.security.max_url_length', 2048)) {
            throw new UrlValidationException('Please enter a valid video URL.', 'INVALID_URL');
        }

        if (preg_match('/[\x00-\x1F\x7F]/', $url) === 1) {
            throw new UrlValidationException('URL contains invalid control characters.', 'INVALID_URL');
        }

        $parts = parse_url($url);

        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            throw new UrlValidationException('URL must include an https:// or http:// scheme and a valid domain.', 'INVALID_URL');
        }

        $scheme = strtolower($parts['scheme']);
        if (! in_array($scheme, ['http', 'https'], true)) {
            throw new UrlValidationException('Only http and https URLs are permitted.', 'UNSUPPORTED_SCHEME');
        }

        if (isset($parts['user']) || isset($parts['pass'])) {
            throw new UrlValidationException('URLs containing embedded credentials are not allowed.', 'CREDENTIALS_NOT_ALLOWED');
        }

        if (isset($parts['port']) && ! in_array((int) $parts['port'], [80, 443], true)) {
            throw new UrlValidationException('Non-standard network ports are blocked for security.', 'PORT_BLOCKED', 403);
        }

        $host = strtolower(rtrim($parts['host'], '.'));
        $host = trim($host, '[]');

        if ($this->isBlockedHostname($host)) {
            throw new UrlValidationException('Access to local or internal network hosts is blocked.', 'SSRF_BLOCKED', 403);
        }

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            throw new UrlValidationException('Direct IP address URLs are not permitted.', 'IP_LITERAL_BLOCKED', 403);
        }

        if ($allowedDomains !== [] && ! $this->matchesAllowedDomain($host, $allowedDomains)) {
            throw new UrlValidationException('This domain is not on the allowlist for the selected provider.', 'DOMAIN_NOT_ALLOWED', 422);
        }

        $resolvedIps = [];
        if ($verifyDns && (bool) config('vydio.security.verify_dns_in_tests', true)) {
            $resolvedIps = $this->resolveAndVerifyPublicIps($host);
        }

        $normalized = $this->buildNormalizedUrl($parts, $scheme, $host);

        return [
            'normalized_url' => $normalized,
            'host' => $host,
            'resolved_ips' => $resolvedIps,
        ];
    }

    public function matchesAllowedDomain(string $host, array $allowedDomains): bool
    {
        $host = strtolower(rtrim($host, '.'));

        foreach ($allowedDomains as $domain) {
            $allowed = strtolower(rtrim(trim($domain), '.'));
            if ($allowed === '') {
                continue;
            }

            if ($host === $allowed || str_ends_with($host, '.'.$allowed)) {
                return true;
            }
        }

        return false;
    }

    public function isPublicIp(string $ip): bool
    {
        if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return false;
        }

        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        ) !== false;
    }

    /**
     * Resolve A/AAAA records and ensure EVERY returned IP is publicly routable (DNS rebinding guard).
     *
     * @return array<int, string>
     */
    public function resolveAndVerifyPublicIps(string $host): array
    {
        $ips = [];

        $aRecords = @dns_get_record($host, DNS_A) ?: [];
        foreach ($aRecords as $record) {
            if (! empty($record['ip'])) {
                $ips[] = $record['ip'];
            }
        }

        $aaaaRecords = @dns_get_record($host, DNS_AAAA) ?: [];
        foreach ($aaaaRecords as $record) {
            if (! empty($record['ipv6'])) {
                $ips[] = $record['ipv6'];
            }
        }

        if ($ips === []) {
            $fallback = @gethostbynamel($host);
            if (is_array($fallback)) {
                $ips = $fallback;
            }
        }

        $ips = array_values(array_unique($ips));

        foreach ($ips as $ip) {
            if (! $this->isPublicIp($ip)) {
                throw new UrlValidationException(
                    'Target hostname resolved to a restricted private or internal IP address.',
                    'DNS_REBINDING_BLOCKED',
                    403
                );
            }
        }

        return $ips;
    }

    private function isBlockedHostname(string $host): bool
    {
        if (in_array($host, self::BLOCKED_HOSTNAMES, true)) {
            return true;
        }

        foreach (['.local', '.localhost', '.internal', '.lan', '.home.arpa', '.intranet'] as $suffix) {
            if (str_ends_with($host, $suffix)) {
                return true;
            }
        }

        return false;
    }

    private function buildNormalizedUrl(array $parts, string $scheme, string $host): string
    {
        $path = $parts['path'] ?? '/';
        $query = isset($parts['query']) && $parts['query'] !== '' ? '?'.$parts['query'] : '';

        return sprintf('%s://%s%s%s', $scheme, $host, $path, $query);
    }
}
