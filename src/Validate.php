<?php

declare(strict_types=1);

namespace microthink;

final class Validate
{
    private array $rules = [];
    private array $messages = [];
    private bool $batch = false;
    private bool $failException = true;
    private array $errors = [];

    private const DEFAULT_MESSAGES = [
        'required' => ':field 不能为空',
        'email' => ':field 格式不正确',
        'url' => ':field 不是有效的 URL',
        'ip' => ':field 不是有效的 IP 地址',
        'integer' => ':field 必须是整数',
        'number' => ':field 必须是数字',
        'boolean' => ':field 必须是布尔值',
        'array' => ':field 必须是数组',
        'alpha' => ':field 只能包含字母',
        'alphaNum' => ':field 只能包含字母和数字',
        'max' => ':field 不能超过 :arg 个字符',
        'min' => ':field 不能少于 :arg 个字符',
        'length' => ':field 长度不符合要求',
        'in' => ':field 不在允许范围内',
        'notIn' => ':field 包含不允许的值',
        'regex' => ':field 格式不正确',
        'date' => ':field 不是有效的日期',
        'confirm' => ':field 与确认值不一致',
        'equals' => ':field 必须等于 :arg',
    ];

    public function rule(array|string $field, mixed $rule = null): self
    {
        if (is_array($field)) {
            foreach ($field as $name => $definition) {
                $this->rules[$name] = is_array($definition) ? $definition : explode('|', (string) $definition);
            }

            return $this;
        }

        $this->rules[$field] = is_array($rule) ? $rule : explode('|', (string) $rule);

        return $this;
    }

    public function message(array $messages): self
    {
        $this->messages = array_merge($this->messages, $messages);

        return $this;
    }

    public function batch(bool $batch = true): self
    {
        $this->batch = $batch;

        return $this;
    }

    public function failException(bool $failException = true): self
    {
        $this->failException = $failException;

        return $this;
    }

    public function getError(): array
    {
        return $this->errors;
    }

    public function check(array $data): bool
    {
        $this->errors = [];

        foreach ($this->rules as $field => $rules) {
            foreach ($rules as $rule) {
                if ($rule instanceof \Closure) {
                    $result = $rule($data[$field] ?? null, $data);

                    if ($result === false || is_string($result)) {
                        $this->addError($field, is_string($result) ? $result : self::DEFAULT_MESSAGES['regex'], '');

                        if (!$this->batch) {
                            break 2;
                        }
                    }

                    continue;
                }

                [$name, $arg] = $this->parseRule((string) $rule);
                $value = $data[$field] ?? null;

                if (!$this->validateRule($name, $value, $arg, $data, $field)) {
                    $this->addError($field, $this->messageFor($field, $name, $arg), $arg);

                    if (!$this->batch) {
                        break 2;
                    }
                }
            }
        }

        if ($this->errors !== [] && $this->failException) {
            throw new ValidateException($this->errors);
        }

        return $this->errors === [];
    }

    private function parseRule(string $rule): array
    {
        $parts = explode(':', $rule, 2);

        return [$parts[0], $parts[1] ?? ''];
    }

    private function validateRule(string $name, mixed $value, string $arg, array $data, string $field): bool
    {
        if ($name === 'required') {
            return $value !== null && $value !== '' && $value !== [];
        }

        if ($value === null || $value === '') {
            return true;
        }

        return match ($name) {
            'email' => is_string($value) && filter_var($value, FILTER_VALIDATE_EMAIL) !== false,
            'url' => is_string($value) && filter_var($value, FILTER_VALIDATE_URL) !== false,
            'ip' => is_string($value) && filter_var($value, FILTER_VALIDATE_IP) !== false,
            'integer', 'int' => filter_var($value, FILTER_VALIDATE_INT) !== false,
            'number', 'float' => is_numeric($value),
            'boolean', 'bool' => is_bool($value) || in_array($value, [0, 1, '0', '1', true, false], true),
            'array' => is_array($value),
            'alpha' => is_string($value) && preg_match('/^[A-Za-z]+$/', $value) === 1,
            'alphaNum' => is_string($value) && preg_match('/^[A-Za-z0-9]+$/', $value) === 1,
            'max' => $this->compareSize($value, $arg, '<='),
            'min' => $this->compareSize($value, $arg, '>='),
            'length' => $this->checkLength($value, $arg),
            'in' => in_array((string) $value, explode(',', $arg), true),
            'notIn' => !in_array((string) $value, explode(',', $arg), true),
            'regex' => is_string($value) && preg_match($arg, $value) === 1,
            'date' => $this->checkDate($value),
            'confirm' => ($data[$arg] ?? null) === $value,
            'equals', 'eq' => (string) $value === $arg,
            default => true,
        };
    }

    private function compareSize(mixed $value, string $arg, string $operator): bool
    {
        $limit = (float) $arg;
        $size = is_array($value) ? count($value) : (is_numeric($value) ? (float) $value : mb_strlen((string) $value));

        return $operator === '<=' ? $size <= $limit : $size >= $limit;
    }

    private function checkLength(mixed $value, string $arg): bool
    {
        $length = is_array($value) ? count($value) : mb_strlen((string) $value);
        $bounds = explode(',', $arg);

        if (count($bounds) === 1) {
            return $length === (int) $bounds[0];
        }

        return $length >= (int) $bounds[0] && $length <= (int) $bounds[1];
    }

    private function checkDate(mixed $value): bool
    {
        if (!is_string($value)) {
            return false;
        }

        $parsed = strtotime($value);

        return $parsed !== false && date('Y-m-d', $parsed) === $value;
    }

    private function addError(string $field, string $message, string $arg): void
    {
        $this->errors[] = str_replace(
            [':field', ':arg'],
            [$field, $arg],
            $message
        );
    }

    private function messageFor(string $field, string $name, string $arg): string
    {
        return $this->messages[$field . '.' . $name]
            ?? $this->messages[$name]
            ?? self::DEFAULT_MESSAGES[$name]
            ?? ':field 验证失败';
    }
}
