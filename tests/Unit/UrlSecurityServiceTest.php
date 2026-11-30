<?php

namespace Tests\Unit;

use App\Services\Security\UrlSecurityService;
use App\Services\Security\UrlValidationException;
use Tests\TestCase;

class UrlSecurityServiceTest extends TestCase
{
    private UrlSecurityService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new UrlSecurityService;
    }

    public function test_blocks_localhost_and_internal_hosts(): void
    {
        $blocked = [
            'http://localhost/video',
            'http://127.0.0.1/video',
            'http://169.254.169.254/latest/meta-data/',
            'http://10.0.0.5/internal',
            'http://192.168.1.1/router',
            'http://service.internal/api',
            'file:///etc/passwd',
            'https://user:pass@www.youtube.com/watch?v=dQw4w9WgXcQ',
            'https://www.youtube.com:8443/watch?v=dQw4w9WgXcQ',
        ];

        foreach ($blocked as $url) {
            try {
                $this->service->validateAndInspect($url, [], verifyDns: false);
                $this->fail("Expected UrlValidationException for unsafe URL: {$url}");
            } catch (UrlValidationException $e) {
                $this->assertNotEmpty($e->errorCode);
            }
        }
    }

    public function test_enforces_strict_domain_allowlist(): void
    {
        $this->assertTrue($this->service->matchesAllowedDomain('www.youtube.com', ['youtube.com']));
        $this->assertTrue($this->service->matchesAllowedDomain('youtu.be', ['youtube.com', 'youtu.be']));
        $this->assertFalse($this->service->matchesAllowedDomain('evil-youtube.com', ['youtube.com']));
        $this->assertFalse($this->service->matchesAllowedDomain('youtube.com.attacker.test', ['youtube.com']));
    }

    public function test_identifies_public_vs_private_ips(): void
    {
        $this->assertFalse($this->service->isPublicIp('127.0.0.1'));
        $this->assertFalse($this->service->isPublicIp('10.10.10.10'));
        $this->assertFalse($this->service->isPublicIp('172.16.0.1'));
        $this->assertFalse($this->service->isPublicIp('192.168.0.1'));
        $this->assertFalse($this->service->isPublicIp('::1'));
        $this->assertTrue($this->service->isPublicIp('8.8.8.8'));
    }
}
