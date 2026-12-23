<?php

declare(strict_types=1);

namespace microthink;

use RuntimeException;

final class HttpException extends RuntimeException
{
    public function __construct(
        int $status,
        string $message = '',
        private array $headers = []
    ) {
        parent::__construct($message, $status);
    }

    public function getHeaders(): array
    {
        return $this->headers;
    }
}
