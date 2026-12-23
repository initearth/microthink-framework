<?php

declare(strict_types=1);

use app\controller\Index;
use app\controller\admin\Admin;
use app\controller\admin\Home as AdminHome;
use app\controller\admin\Init as AdminInit;
use app\controller\admin\Menu as AdminMenu;
use app\controller\admin\Index as AdminIndex;
use app\controller\admin\user\Index as AdminUsers;
use app\controller\docs\Index as DocsIndex;
use app\controller\docs\Template as DocsTemplate;
use app\controller\Feedback;
use app\controller\Thumbnail;

return [
    'GET /' => [Index::class, 'index'],
    'GET /docs' => [DocsIndex::class, 'index'],
    'GET /docs/template' => [DocsTemplate::class, 'index'],

    'POST /feedback' => [Feedback::class, 'submit'],

    'GET /thumb/{path*}' => [Thumbnail::class, 'show'],

    'GET /users/{id}' => [Admin::class, 'read'],
    'GET /admin' => [AdminIndex::class, 'index'],
    'GET /admin/init' => [AdminInit::class, 'index'],
    'GET /admin/me' => [AdminIndex::class, 'me'],
    'GET /admin/menu' => [AdminIndex::class, 'menu'],
    'GET /admin/menu/index' => [AdminMenu::class, 'index'],
    'GET /admin/Home/index' => [AdminHome::class, 'index'],
    'GET /admin/login' => [Admin::class, 'login'],
    'POST /admin/login' => [Admin::class, 'doLogin'],
    'POST /admin/logout' => [Admin::class, 'logout'],
    'GET /admin/users' => [AdminUsers::class, 'index'],
    'GET /admin/users/items' => [AdminUsers::class, 'items'],
    'POST /admin/users/save' => [AdminUsers::class, 'save'],
    'POST /admin/users/delete/{id}' => [AdminUsers::class, 'delete'],
];
