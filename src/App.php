<?php

declare(strict_types=1);

namespace microthink;

use RuntimeException;
use Throwable;

final class App
{
    private static ?self $instance = null;

    private array $config;
    private Request $request;
    private Container $container;
    private ?Db $db = null;
    private View $view;
    private ?Cache $cache = null;

    public static function start(string $root): self
    {
        return self::$instance = new self($root);
    }

    public static function instance(): self
    {
        return self::$instance ?? throw new RuntimeException('应用尚未启动');
    }

    public static function reset(): void
    {
        self::$instance = null;
    }

    public function container(): Container
    {
        return $this->container;
    }

    public function request(): Request
    {
        return $this->request;
    }

    public function db(): Db
    {
        if ($this->db === null) {
            $this->db = new Db($this->config['database']);
            $this->container->singleton(Db::class, $this->db);
        }

        return $this->db;
    }

    public function view(): View
    {
        return $this->view;
    }

    public function root(): string
    {
        return rtrim($this->root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    }

    public function cache(): Cache
    {
        return $this->cache ??= new Cache((string) $this->config(
            'cache.path',
            $this->root() . 'runtime' . DIRECTORY_SEPARATOR . 'cache'
        ));
    }

    public function config(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null || $key === '') {
            return $this->config;
        }

        $segments = explode('.', $key);
        $segments[0] = strtolower($segments[0]);
        $value = $this->config;

        foreach ($segments as $segment) {
            if (!is_array($value) || !isset($value[$segment])) {
                return $default;
            }

            $value = $value[$segment];
        }

        return $value;
    }

    public function hasConfig(string $key): bool
    {
        $first = strtolower(explode('.', $key, 2)[0]);

        if (!str_contains($key, '.') && !isset($this->config[$first])) {
            return false;
        }

        return $this->config($key) !== null;
    }

    public function setConfig(array $config, ?string $name = null): array
    {
        if ($name === null || $name === '') {
            $this->config = array_merge($this->config, array_change_key_case($config));

            return $this->config;
        }

        $name = strtolower($name);
        $current = $this->config[$name] ?? [];

        $this->config[$name] = is_array($current)
            ? array_merge($current, $config)
            : $config;

        return $this->config[$name];
    }

    private function __construct(private string $root)
    {
        self::$instance = $this;
        $this->config = $this->loadConfig($root);
        $this->request = Request::capture();
        $this->container = new Container();

        $this->view = new View(
            $this->config['view']['path'],
            (string) ($this->config['view']['suffix'] ?? '.html')
        );

        $this->container->singleton(Request::class, $this->request);
        $this->container->singleton(View::class, $this->view);
    }

    private function loadConfig(string $root): array
    {
        $config = [];

        foreach (glob($root . '/config/*.php') ?: [] as $file) {
            $data = require $file;

            if (is_array($data)) {
                $config[basename($file, '.php')] = $data;
            }
        }

        return $config;
    }

    public function run(): void
    {
        try {
            $response = $this->handle($this->request);
        } catch (Throwable $e) {
            $response = $this->error($e);
        }

        $response->send();
    }

    private function handle(Request $request): Response
    {
        $next = fn (Request $request): Response => $this->dispatch($request);

        foreach (array_reverse($this->config['middleware'] ?? []) as $middleware) {
            $previous = $next;
            $next = static fn (Request $request): Response => Response::make($middleware($request, $previous));
        }

        return $next($request);
    }

    private function dispatch(Request $request): Response
    {
        $router = new Router(require $this->root . '/route/app.php');
        $matched = $router->match($request->method(), $request->path());

        if ($matched === null) {
            if ($router->hasPath($request->path())) {
                return Response::json(['error' => 'Method Not Allowed'], 405);
            }

            return Response::json(['error' => 'Not Found'], 404);
        }

        [$handler, $params] = $matched;
        [$class, $method] = $handler;

        $controller = $this->container->make($class);
        $result = $this->container->call([$controller, $method], $params);

        return Response::make($result);
    }

    private function error(Throwable $e): Response
    {
        if ($e instanceof HttpException) {
            $data = ['error' => $e->getMessage() !== '' ? $e->getMessage() : 'HTTP ' . $e->getCode()];

            return Response::json($data, $e->getCode())->headers($e->getHeaders());
        }

        $data = ['error' => 'Internal Server Error'];

        if ($this->config['app']['debug'] ?? false) {
            $data['message'] = $e->getMessage();
            $data['file'] = $e->getFile();
            $data['line'] = $e->getLine();
            $data['trace'] = explode("\n", $e->getTraceAsString());
        }

        return Response::json($data, 500);
    }
}
