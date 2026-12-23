<?php

declare(strict_types=1);

namespace microthink;

final class Cache
{
    public function __construct(private string $path)
    {
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $file = $this->file($key);

        if (!is_file($file)) {
            return $default;
        }

        $data = @unserialize((string) file_get_contents($file));

        if (!is_array($data) || !array_key_exists('value', $data)) {
            return $default;
        }

        $expire = (int) ($data['expire'] ?? 0);

        if ($expire > 0 && $expire < time()) {
            @unlink($file);

            return $default;
        }

        return $data['value'];
    }

    public function has(string $key): bool
    {
        return $this->get($key) !== null;
    }

    public function set(string $key, mixed $value, ?int $expire = null, ?string $tag = null): bool
    {
        if (!is_dir($this->path) && !mkdir($this->path, 0775, true) && !is_dir($this->path)) {
            return false;
        }

        $payload = [
            'value' => $value,
            'expire' => $expire !== null && $expire !== 0 ? time() + $expire : 0,
            'tags' => $tag !== null && $tag !== '' ? [$tag] : [],
        ];

        if (file_put_contents($this->file($key), serialize($payload), LOCK_EX) === false) {
            return false;
        }

        if ($tag !== null && $tag !== '') {
            $this->addTag($tag, $key);
        }

        return true;
    }

    public function delete(string $key): bool
    {
        $file = $this->file($key);

        return !is_file($file) || @unlink($file);
    }

    public function clear(?string $tag = null): bool
    {
        if ($tag === null || $tag === '') {
            foreach (glob($this->path . DIRECTORY_SEPARATOR . '*.cache') ?: [] as $file) {
                @unlink($file);
            }

            return true;
        }

        $tagFile = $this->tagFile($tag);
        $keys = is_file($tagFile) ? (array) (json_decode((string) file_get_contents($tagFile), true) ?: []) : [];

        foreach ($keys as $key) {
            $this->delete((string) $key);
        }

        @unlink($tagFile);

        return true;
    }

    private function file(string $key): string
    {
        return $this->path . DIRECTORY_SEPARATOR . sha1($key) . '.cache';
    }

    private function tagFile(string $tag): string
    {
        return $this->path . DIRECTORY_SEPARATOR . 'tag_' . sha1($tag) . '.json';
    }

    private function addTag(string $tag, string $key): void
    {
        $tagFile = $this->tagFile($tag);
        $keys = is_file($tagFile) ? (array) (json_decode((string) file_get_contents($tagFile), true) ?: []) : [];

        if (!in_array($key, $keys, true)) {
            $keys[] = $key;
            file_put_contents($tagFile, json_encode($keys), LOCK_EX);
        }
    }
}
