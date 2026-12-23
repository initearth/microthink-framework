<?php

declare(strict_types=1);

$root = __DIR__;
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));

if (str_starts_with($path, '/uploads/.cache/') || str_contains($path, '..')) {
    http_response_code(403);

    return true;
}

if ($path !== '/' && $path !== '/index.php' && $path !== '/router.php') {
    $file = realpath($root . $path);

    if ($file !== false && str_starts_with($file, $root . DIRECTORY_SEPARATOR) && is_file($file)) {
        return false;
    }
}

require $root . '/index.php';
