<?php

namespace App\Services\Security;

use RuntimeException;

class UrlValidationException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly string $errorCode = 'INVALID_URL',
        public readonly int $statusCode = 422,
    ) {
        parent::__construct($message);
    }
}
