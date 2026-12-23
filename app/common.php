<?php

declare(strict_types=1);

use microthink\App;
use microthink\Db;
use microthink\Request;
use microthink\Validate;

function app(): App
{
    return App::instance();
}

function config(string|array|null $name = '', mixed $value = null): mixed
{
    $app = app();

    if (is_array($name)) {
        return $app->setConfig($name, is_string($value) ? $value : null);
    }

    $name ??= '';

    if (str_starts_with($name, '?')) {
        return $app->hasConfig(substr($name, 1));
    }

    return $app->config($name, $value);
}

function cache(?string $name = null, mixed $value = '', mixed $options = null, ?string $tag = null): mixed
{
    $cache = app()->cache();

    if ($name === null) {
        return $cache;
    }

    if ($value === '') {
        return str_starts_with($name, '?')
            ? $cache->has(substr($name, 1))
            : $cache->get($name);
    }

    if ($value === null) {
        return $cache->delete($name);
    }

    if (is_array($options)) {
        $expire = $options['expire'] ?? config('cache.expire', 0);
        $tag = $options['tag'] ?? $tag;
    } else {
        $expire = $options ?? config('cache.expire', 0);
    }

    return $cache->set($name, $value, is_numeric($expire) ? (int) $expire : null, $tag);
}

function cookie(string $name, mixed $value = '', mixed $option = null): mixed
{
    $defaults = (array) config('cookie', []);

    if (is_array($option)) {
        $options = array_merge($defaults, array_change_key_case($option));
    } else {
        $options = $option === null ? $defaults : array_merge($defaults, ['expire' => (int) $option]);
    }

    $expires = (int) ($options['expire'] ?? 0);
    $cookieOptions = [
        'expires' => $expires > 0 ? time() + $expires : 0,
        'path' => (string) ($options['path'] ?? '/'),
        'domain' => (string) ($options['domain'] ?? ''),
        'secure' => (bool) ($options['secure'] ?? false),
        'httponly' => (bool) ($options['httponly'] ?? true),
        'samesite' => (string) ($options['samesite'] ?? 'Lax'),
    ];

    if ($value === null) {
        $cookieOptions['expires'] = time() - 3600;

        if (!headers_sent()) {
            setcookie($name, '', $cookieOptions);
        }

        unset($_COOKIE[$name]);

        return null;
    }

    if ($value === '') {
        $key = str_starts_with($name, '?') ? substr($name, 1) : $name;

        return str_starts_with($name, '?')
            ? array_key_exists($key, $_COOKIE)
            : ($_COOKIE[$name] ?? null);
    }

    if (!headers_sent()) {
        setcookie($name, (string) $value, $cookieOptions);
    }

    $_COOKIE[$name] = (string) $value;

    return null;
}

function env(?string $name = null, mixed $default = null): mixed
{
    if ($name === null || $name === '') {
        return $_ENV;
    }

    $key = strtoupper(str_replace('.', '_', $name));

    if (array_key_exists($key, $_ENV)) {
        return $_ENV[$key];
    }

    if (array_key_exists($key, $_SERVER)) {
        return $_SERVER[$key];
    }

    $value = getenv($key);

    return $value === false ? $default : $value;
}

function input(string $key = '', mixed $default = null, string|array|null $filter = ''): mixed
{
    $has = false;

    if (str_starts_with($key, '?')) {
        $key = substr($key, 1);
        $has = true;
    }

    $request = request();
    $method = 'param';

    if (($pos = strpos($key, '.')) !== false) {
        $prefix = substr($key, 0, $pos);

        if (in_array($prefix, ['get', 'post', 'put', 'patch', 'delete', 'route', 'param', 'request', 'session', 'cookie', 'server', 'env', 'path', 'file'], true)) {
            $method = $prefix;
            $key = substr($key, $pos + 1);
        }
    }

    if ($has) {
        return match ($method) {
            'get' => array_key_exists($key, $request->query()),
            'post' => array_key_exists($key, $request->post()),
            'param', 'request', 'put', 'patch', 'delete', 'route' => $request->has($key),
            'server' => array_key_exists($key, $request->server()),
            'env' => env($key) !== null,
            'cookie' => array_key_exists($key, $_COOKIE),
            'session' => isset($_SESSION) && array_key_exists($key, $_SESSION),
            'file' => array_key_exists($key, $_FILES),
            'path' => $request->path() !== '',
            default => $request->has($key),
        };
    }

    $target = $key === '' ? null : $key;

    $value = match ($method) {
        'get' => $request->query($target, $default),
        'post' => $request->post($target, $default),
        'param', 'request', 'put', 'patch', 'delete', 'route' => $request->input($target, $default),
        'server' => $request->server($target, $method === 'server' && $default === null ? '' : $default),
        'env' => env($target, $default),
        'cookie' => $target === null ? $_COOKIE : ($_COOKIE[$key] ?? $default),
        'session' => $target === null ? ($_SESSION ?? []) : (($_SESSION[$key] ?? $default)),
        'file' => $target === null ? $_FILES : ($_FILES[$key] ?? $default),
        'path' => $request->path(),
        default => $request->input($target, $default),
    };

    if ($filter !== '' && $filter !== null && $value !== null) {
        foreach ((array) $filter as $callback) {
            if (is_callable($callback)) {
                $value = $callback($value);
            }
        }
    }

    return $value;
}

function session(string|null $name = '', mixed $value = ''): mixed
{
    if (config('session.auto_start', true) && session_status() === PHP_SESSION_NONE && !headers_sent()) {
        $sessionName = config('session.name');

        if (is_string($sessionName) && $sessionName !== '') {
            session_name($sessionName);
        }

        session_start();
    }

    if ($name === null) {
        $_SESSION = [];

        return null;
    }

    if ($name === '') {
        return $_SESSION ?? [];
    }

    if ($value === null) {
        unset($_SESSION[$name]);

        return null;
    }

    if ($value === '') {
        $key = str_starts_with($name, '?') ? substr($name, 1) : $name;

        return str_starts_with($name, '?')
            ? isset($_SESSION) && array_key_exists($key, $_SESSION)
            : ($_SESSION[$name] ?? null);
    }

    $_SESSION[$name] = $value;

    return null;
}

function url(string $url = '', array $vars = [], bool|string $suffix = true, bool|string $domain = false): string
{
    if ($url === '') {
        $url = request()->path();
    }

    if (preg_match('#^(https?:)?//#i', $url) === 1) {
        return $url;
    }

    if (!str_starts_with($url, '/')) {
        $url = '/' . ltrim($url, '/');
    }

    if (is_string($suffix) && $suffix !== '' && !str_ends_with($url, $suffix)) {
        $url .= $suffix;
    }

    if ($vars !== []) {
        $url .= (str_contains($url, '?') ? '&' : '?') . http_build_query($vars);
    }

    if ($domain === true || is_string($domain)) {
        $server = request()->server();
        $scheme = (!empty($server['HTTPS']) && $server['HTTPS'] !== 'off') ? 'https' : 'http';
        if (is_string($domain) && preg_match('#^https?://#i', $domain) === 1) {
            $url = rtrim($domain, '/') . $url;
        } else {
            $host = is_string($domain) ? rtrim($domain, '/') : (string) ($server['HTTP_HOST'] ?? 'localhost');
            $url = $scheme . '://' . $host . $url;
        }
    }

    return $url;
}

function validate(array|string $validate = '', array $message = [], bool $batch = false, bool $failException = true): Validate
{
    $instance = new Validate();

    if (is_array($validate)) {
        $instance->rule($validate);
    } elseif ($validate !== '') {
        $class = str_contains($validate, '\\') ? $validate : 'app\\validate\\' . $validate;

        if (!class_exists($class)) {
            throw new \InvalidArgumentException('验证器不存在：' . $class);
        }

        $instance = new $class();
    }

    return $instance->message($message)->batch($batch)->failException($failException);
}

function root_path(string $path = ''): string
{
    return app()->root() . ($path !== '' ? trim($path, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR : '');
}

function app_path(string $path = ''): string
{
    return root_path('app' . ($path !== '' ? DIRECTORY_SEPARATOR . trim($path, DIRECTORY_SEPARATOR) : ''));
}

function base_path(string $path = ''): string
{
    return app_path($path);
}

function extend_path(string $path = ''): string
{
    return root_path('extend' . ($path !== '' ? DIRECTORY_SEPARATOR . trim($path, DIRECTORY_SEPARATOR) : ''));
}

function config_path(string $path = ''): string
{
    return root_path('config' . ($path !== '' ? DIRECTORY_SEPARATOR . trim($path, DIRECTORY_SEPARATOR) : ''));
}

function public_path(string $path = ''): string
{
    return root_path('public' . ($path !== '' ? DIRECTORY_SEPARATOR . trim($path, DIRECTORY_SEPARATOR) : ''));
}

function runtime_path(string $path = ''): string
{
    return root_path('runtime' . ($path !== '' ? DIRECTORY_SEPARATOR . trim($path, DIRECTORY_SEPARATOR) : ''));
}

function request(): Request
{
    return app()->request();
}

function db(): Db
{
    return app()->db();
}

function view(string $template, array $vars = []): string
{
    return app()->view()->render($template, $vars);
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function admin_user(): ?array
{
    $id = (int) session('admin_id');

    if ($id <= 0) {
        return null;
    }

    $rows = (array) db()->query(
        'SELECT id, username, title, name, cid, disabled
         FROM user WHERE id = ? LIMIT 1',
        [$id]
    );
    $user = $rows[0] ?? null;

    if (!is_array($user) || (int) $user['disabled'] === 1) {
        session('admin_id', null);
        session('admin_username', null);
        session('admin_token', null);

        return null;
    }

    return $user;
}

function loop(string $sql, array $bindings = [], string $template = ''): string
{
    $rows = (array) db()->query($sql, $bindings);
    $total = count($rows);
    $html = '';

    foreach ($rows as $index => $row) {
        $row = is_array($row) ? $row : [];

        $vars = $row + [
            'i' => $index + 1,
            'index' => $index,
            'total' => $total,
        ];

        $html .= preg_replace_callback(
            '/\[!--(!?)([A-Za-z_][A-Za-z0-9_]*)--\]/',
            static function (array $matches) use ($vars): string {
                $name = $matches[2];
                $value = (string) ($vars[$name] ?? '');

                return $matches[1] === '' ? e($value) : $value;
            },
            $template
        ) ?? '';
    }

    return $html;
}
