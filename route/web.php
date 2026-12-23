<?php

declare(strict_types=1);

use app\controller\Index;
use app\controller\install\Install;
use app\controller\admin\Admin;
use app\controller\docs\Index as DocsIndex;
use app\controller\docs\Template as DocsTemplate;
use app\controller\Feedback;
use app\controller\Thumbnail;

return [
    'GET /install' => [Install::class, 'index'],
    'POST /install' => [Install::class, 'run'],
    'GET /install/complete' => [Install::class, 'complete'],

    'GET /' => [Index::class, 'index'],
    'GET /docs' => [DocsIndex::class, 'index'],
    'GET /docs/template' => [DocsTemplate::class, 'index'],

    'POST /feedback' => [Feedback::class, 'submit'],

    'GET /thumb/{path*}' => [Thumbnail::class, 'show'],

    'GET /users/{id}' => [Admin::class, 'read'],
    'GET /admin/login' => [Admin::class, 'login'],
    'POST /admin/login' => [Admin::class, 'doLogin'],
];
