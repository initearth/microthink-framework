<?php

declare(strict_types=1);

namespace microthink;

use RuntimeException;

final class ValidateException extends RuntimeException
{
    public function __construct(private array $errors = [])
    {
        parent::__construct($errors[0] ?? '验证失败');
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
