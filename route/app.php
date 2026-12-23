<?php

declare(strict_types=1);

use app\controller\Index;
use app\controller\admin\Admin;
use app\controller\admin\Home as AdminHome;
use app\controller\admin\Init as AdminInit;
use app\controller\admin\Menu as AdminMenu;
use app\controller\admin\Index as AdminIndex;
use app\controller\admin\Workbench as AdminWorkbench;
use app\controller\admin\feedback\Category as AdminCategories;
use app\controller\admin\feedback\Feedback as AdminFeedbacks;
use app\controller\admin\product\Category as AdminProductCategories;
use app\controller\admin\product\Product as AdminProducts;
use app\controller\admin\store\Role as AdminStoreRole;
use app\controller\admin\store\User as AdminStoreUser;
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
    'GET /admin/Workbench/index' => [AdminWorkbench::class, 'index'],
    'GET /admin/login' => [Admin::class, 'login'],
    'POST /admin/login' => [Admin::class, 'doLogin'],
    'POST /admin/logout' => [Admin::class, 'logout'],
    'GET /admin/store.user/index' => [AdminStoreUser::class, 'index'],
    'GET /admin/store.user/create' => [AdminStoreUser::class, 'create'],
    'GET /admin/store.user/items' => [AdminStoreUser::class, 'items'],
    'POST /admin/store.user/save' => [AdminStoreUser::class, 'save'],
    'POST /admin/store.user/delete/{id}' => [AdminStoreUser::class, 'delete'],
    'GET /admin/store.role/index' => [AdminStoreRole::class, 'index'],
    'GET /admin/store.role/create' => [AdminStoreRole::class, 'create'],
    'GET /admin/store.role/items' => [AdminStoreRole::class, 'items'],
    'POST /admin/store.role/save' => [AdminStoreRole::class, 'save'],
    'POST /admin/store.role/delete/{id}' => [AdminStoreRole::class, 'delete'],
    'GET /admin/feedback.category/index' => [AdminCategories::class, 'index'],
    'GET /admin/feedback.category/create' => [AdminCategories::class, 'create'],
    'GET /admin/feedback.category/items' => [AdminCategories::class, 'items'],
    'POST /admin/feedback.category/save' => [AdminCategories::class, 'save'],
    'POST /admin/feedback.category/delete/{bid}' => [AdminCategories::class, 'delete'],
    'GET /admin/feedback.feedback/index' => [AdminFeedbacks::class, 'index'],
    'GET /admin/feedback.feedback/items' => [AdminFeedbacks::class, 'items'],
    'GET /admin/feedback.feedback/detail/{id}' => [AdminFeedbacks::class, 'detail'],
    'POST /admin/feedback.feedback/read/{id}' => [AdminFeedbacks::class, 'read'],
    'POST /admin/feedback.feedback/delete/{id}' => [AdminFeedbacks::class, 'delete'],
    'GET /admin/product.category/index' => [AdminProductCategories::class, 'index'],
    'GET /admin/product.category/create' => [AdminProductCategories::class, 'create'],
    'GET /admin/product.category/items' => [AdminProductCategories::class, 'items'],
    'POST /admin/product.category/save' => [AdminProductCategories::class, 'save'],
    'POST /admin/product.category/delete/{id}' => [AdminProductCategories::class, 'delete'],
    'GET /admin/product.product/index' => [AdminProducts::class, 'index'],
    'GET /admin/product.product/create' => [AdminProducts::class, 'create'],
    'GET /admin/product.product/items' => [AdminProducts::class, 'items'],
    'POST /admin/product.product/save' => [AdminProducts::class, 'save'],
    'POST /admin/product.product/delete/{id}' => [AdminProducts::class, 'delete'],
];
