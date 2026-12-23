<?php

declare(strict_types=1);

namespace app;

use microthink\Db;
use microthink\Request;
use microthink\Response;
use microthink\View;

class BaseController
{
    public function __construct(
        protected Request $request,
        protected View $view
    ) {
    }

    protected function render(string $template, array $vars = []): string
    {
        return $this->view->render($template, $vars);
    }

    protected function json(mixed $data, int $status = 200): Response
    {
        return Response::json($data, $status);
    }

    protected function redirect(string $url, int $status = 302): Response
    {
        return Response::redirect($url, $status);
    }

    protected function input(string $key = '', mixed $default = null, string|array|null $filter = ''): mixed
    {
        return input($key, $default, $filter);
    }

    protected function db(): Db
    {
        return db();
    }
}
