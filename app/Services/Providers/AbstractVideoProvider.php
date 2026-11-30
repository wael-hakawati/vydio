<?php

namespace App\Services\Providers;

use App\Services\Providers\Contracts\VideoProviderInterface;
use App\Services\Security\UrlSecurityService;
use App\Services\Security\UrlValidationException;

abstract class AbstractVideoProvider implements VideoProviderInterface
{
    public function __construct(
        protected readonly UrlSecurityService $urlSecurity,
    ) {}

    public function supportsUrl(string $url): bool
    {
        $parts = parse_url(trim($url));
        if (! is_array($parts) || empty($parts['host'])) {
            return false;
        }

        $host = strtolower(rtrim($parts['host'], '.'));

        return $this->urlSecurity->matchesAllowedDomain($host, $this->allowedDomains());
    }

    /**
     * @throws UrlValidationException
     */
    protected function guardUrl(string $url, bool $verifyDns = true): array
    {
        return $this->urlSecurity->validateAndInspect($url, $this->allowedDomains(), $verifyDns);
    }
}
