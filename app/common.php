<?php

declare(strict_types=1);

use microthink\App;
use microthink\Db;
use microthink\HttpException;
use microthink\Request;
use microthink\Response;
use microthink\Validate;

if (!function_exists('app')) {
    function app(string $name = '', array $args = [], bool $newInstance = false): object
    {
        $app = App::instance();

        return $name === '' ? $app : $app->container()->make($name, $args, $newInstance);
    }
}

if (!function_exists('abort')) {
    function abort(int|Response $code, string $message = '', array $header = []): never
    {
        if ($code instanceof Response) {
            $code->send();
            exit;
        }

        throw new HttpException($code, $message, $header);
    }
}

if (!function_exists('config')) {
    function config(string|array|null $name = '', mixed $value = null): mixed
    {
        $app = App::instance();

        if (is_array($name)) {
            return $app->setConfig($name, is_string($value) ? $value : null);
        }

        $name ??= '';

        if (str_starts_with($name, '?')) {
            return $app->hasConfig(substr($name, 1));
        }

        return $app->config($name, $value);
    }
}

if (!function_exists('cache')) {
    function cache(?string $name = null, mixed $value = '', mixed $options = null, ?string $tag = null): mixed
    {
        $cache = App::instance()->cache();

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
}

if (!function_exists('cookie')) {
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
}

if (!function_exists('env')) {
    function env(?string $name = null, mixed $default = null): mixed
    {
        if ($name === null || $name === '') {
            return $_ENV;
        }

        $key = strtoupper(str_replace('.', '_', $name));

        if (array_key_exists($key, $_ENV)) {
            $value = $_ENV[$key];
        } elseif (array_key_exists($key, $_SERVER)) {
            $value = $_SERVER[$key];
        } elseif (($value = getenv($key)) === false) {
            $value = getenv('PHP_' . $key);
        }

        if ($value === false) {
            return $default;
        }

        $convert = ['true' => true, 'false' => false, 'on' => true, 'off' => false];

        return is_string($value) && isset($convert[strtolower($value)])
            ? $convert[strtolower($value)]
            : $value;
    }
}

if (!function_exists('input')) {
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
            'server' => $request->server($target, $default ?? ''),
            'env' => env($target, $default),
            'cookie' => $target === null ? $_COOKIE : ($_COOKIE[$key] ?? $default),
            'session' => $target === null ? ($_SESSION ?? []) : (($_SESSION[$key] ?? $default)),
            'file' => $target === null ? $_FILES : ($_FILES[$key] ?? $default),
            'path' => $request->path(),
            default => $request->input($target, $default),
        };

        if ($filter !== '' && $filter !== null && $value !== null) {
            $callbacks = is_string($filter) ? explode('|', $filter) : (array) $filter;

            foreach ($callbacks as $callback) {
                if (is_callable($callback)) {
                    $value = $callback($value);
                }
            }
        }

        return $value;
    }
}

if (!function_exists('session')) {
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
}

if (!function_exists('url')) {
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

        if ($suffix === true) {
            $suffix = (string) config('app.url_suffix', '');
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
}

if (!function_exists('validate')) {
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
}

if (!function_exists('json')) {
    function json(mixed $data = [], int $code = 200, array $header = [], array $options = []): Response
    {
        return Response::json($data, $code)->headers($header);
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url = '', int $code = 302): Response
    {
        return Response::redirect($url, $code);
    }
}

if (!function_exists('response')) {
    function response(mixed $data = '', int $code = 200, array $header = [], string $type = 'html'): Response
    {
        $response = $type === 'json' ? Response::json($data) : Response::make($data);

        return $response->status($code)->headers($header);
    }
}

if (!function_exists('invoke')) {
    function invoke(callable|array|string $call, array $args = []): mixed
    {
        $container = App::instance()->container();

        return is_callable($call) ? $container->call($call, $args) : $container->make($call, $args);
    }
}

if (!function_exists('parse_name')) {
    function parse_name(string $name, int $type = 0, bool $ucfirst = true): string
    {
        if ($type) {
            $name = preg_replace_callback('/_([a-zA-Z])/', static fn (array $match): string => strtoupper($match[1]), $name);

            return $ucfirst ? ucfirst($name) : lcfirst($name);
        }

        return strtolower(trim(preg_replace('/[A-Z]/', '_\\0', $name), '_'));
    }
}

if (!function_exists('dump')) {
    function dump(mixed ...$vars): void
    {
        ob_start();
        var_dump(...$vars);
        $output = ob_get_clean();
        $output = preg_replace('/\]\=\>\n(\s+)/m', '] => ', $output);

        if (PHP_SAPI !== 'cli') {
            $output = '<pre>' . htmlspecialchars($output, ENT_SUBSTITUTE) . '</pre>';
        }

        echo $output;
    }
}

if (!function_exists('halt')) {
    function halt(mixed ...$vars): never
    {
        dump(...$vars);
        exit;
    }
}

if (!function_exists('root_path')) {
    function root_path(string $path = ''): string
    {
        return App::instance()->root() . ($path !== '' ? trim($path, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR : '');
    }
}

if (!function_exists('app_path')) {
    function app_path(string $path = ''): string
    {
        return root_path('app' . ($path !== '' ? DIRECTORY_SEPARATOR . trim($path, DIRECTORY_SEPARATOR) : ''));
    }
}

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        return app_path($path);
    }
}

if (!function_exists('extend_path')) {
    function extend_path(string $path = ''): string
    {
        return root_path('extend' . ($path !== '' ? DIRECTORY_SEPARATOR . trim($path, DIRECTORY_SEPARATOR) : ''));
    }
}

if (!function_exists('config_path')) {
    function config_path(string $path = ''): string
    {
        return root_path('config' . ($path !== '' ? DIRECTORY_SEPARATOR . trim($path, DIRECTORY_SEPARATOR) : ''));
    }
}

if (!function_exists('public_path')) {
    function public_path(string $path = ''): string
    {
        return root_path('public' . ($path !== '' ? DIRECTORY_SEPARATOR . trim($path, DIRECTORY_SEPARATOR) : ''));
    }
}

if (!function_exists('runtime_path')) {
    function runtime_path(string $path = ''): string
    {
        return root_path('runtime' . ($path !== '' ? DIRECTORY_SEPARATOR . trim($path, DIRECTORY_SEPARATOR) : ''));
    }
}

if (!function_exists('request')) {
    function request(): Request
    {
        return App::instance()->request();
    }
}

if (!function_exists('db')) {
    function db(): Db
    {
        return App::instance()->db();
    }
}

if (!function_exists('view')) {
    function view(string $template, array $vars = []): string
    {
        return App::instance()->view()->render($template, $vars);
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('admin_user')) {
    function admin_user(): ?array
    {
        $id = (int) session('admin_id');

        if ($id <= 0) {
            return null;
        }

        $rows = (array) db()->query(
            'SELECT id, mobile, nickname, role_id, status, delete_time
             FROM store_user WHERE id = ? LIMIT 1',
            [$id]
        );
        $user = $rows[0] ?? null;

        if (!is_array($user) || (int) $user['status'] !== 1 || (int) $user['delete_time'] !== 0) {
            session('admin_id', null);
            session('admin_username', null);

            return null;
        }

        return $user;
    }
}

if (!function_exists('loopr')) {
    function loopr(array $rows, string $template = ''): string
    {
        $total = count($rows);
        $html = '';

        foreach (array_values($rows) as $index => $row) {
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
}

if (!function_exists('loop')) {
    function loop(string $sql, array $bindings = [], string $template = ''): string
    {
        return loopr((array) db()->query($sql, $bindings), $template);
    }
}
