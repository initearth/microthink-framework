<?php

declare(strict_types=1);

use app\controller\Index;
use app\controller\install\Install;
use app\controller\Admin;
use app\controller\docs\Docs;
use app\controller\Feedback;
use app\controller\Thumbnail;

return [
    'GET /install' => [Install::class, 'index'],
    'POST /install' => [Install::class, 'run'],
    'GET /install/complete' => [Install::class, 'complete'],

    'GET /' => [Index::class, 'index'],
    'GET /docs' => [Docs::class, 'index'],
    'GET /docs/template' => [Docs::class, 'template'],

    'GET /feedback' => [Feedback::class, 'index'],
    'POST /feedback' => [Feedback::class, 'submit'],

    'GET /thumb/{path*}' => [Thumbnail::class, 'show'],

    'GET /users/{id}' => [Admin::class, 'read'],
    'GET /admin/login' => [Admin::class, 'login'],
    'POST /admin/login' => [Admin::class, 'doLogin'],
];
