<?php

declare(strict_types=1);

use app\controller\Index;
use app\controller\admin\Admin;
use app\controller\admin\article\Article as AdminArticle;
use app\controller\admin\article\Category as AdminArticleCategories;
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
use app\controller\docs\Config as DocsConfig;
use app\controller\docs\Database as DocsDatabase;
use app\controller\docs\Helper as DocsHelper;
use app\controller\docs\Index as DocsIndex;
use app\controller\docs\Route as DocsRoute;
use app\controller\docs\Template as DocsTemplate;
use app\controller\article\Article as FrontArticle;
use app\controller\article\Category as FrontArticleCategory;
use app\controller\Feedback;
use app\controller\Thumbnail;

return [
    'GET /' => [Index::class, 'index'],
    'GET /docs' => [DocsIndex::class, 'index'],
    'GET /docs.Route/index' => [DocsRoute::class, 'index'],
    'GET /docs.Config/index' => [DocsConfig::class, 'index'],
    'GET /docs.Database/index' => [DocsDatabase::class, 'index'],
    'GET /docs.Helper/index' => [DocsHelper::class, 'index'],
    'GET /docs.Template/index' => [DocsTemplate::class, 'index'],

    'GET /article' => [FrontArticle::class, 'index'],
    'GET /article/items' => [FrontArticle::class, 'items'],
    'GET /article/categories' => [FrontArticleCategory::class, 'tree'],
    'GET /article/category/{cid}' => [FrontArticleCategory::class, 'index'],
    'GET /article/detail/{id}' => [FrontArticle::class, 'detail'],

    'POST /feedback' => [Feedback::class, 'submit'],

    'GET /uploads/{path*}' => [Thumbnail::class, 'show'],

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
    'GET /admin/store.User/index' => [AdminStoreUser::class, 'index'],
    'GET /admin/store.User/create' => [AdminStoreUser::class, 'create'],
    'GET /admin/store.User/items' => [AdminStoreUser::class, 'items'],
    'POST /admin/store.User/save' => [AdminStoreUser::class, 'save'],
    'POST /admin/store.User/delete/{id}' => [AdminStoreUser::class, 'delete'],
    'GET /admin/store.Role/index' => [AdminStoreRole::class, 'index'],
    'GET /admin/store.Role/create' => [AdminStoreRole::class, 'create'],
    'GET /admin/store.Role/items' => [AdminStoreRole::class, 'items'],
    'POST /admin/store.Role/save' => [AdminStoreRole::class, 'save'],
    'POST /admin/store.Role/delete/{id}' => [AdminStoreRole::class, 'delete'],
    'GET /admin/feedback.Category/index' => [AdminCategories::class, 'index'],
    'GET /admin/feedback.Category/create' => [AdminCategories::class, 'create'],
    'GET /admin/feedback.Category/items' => [AdminCategories::class, 'items'],
    'POST /admin/feedback.Category/save' => [AdminCategories::class, 'save'],
    'POST /admin/feedback.Category/delete/{bid}' => [AdminCategories::class, 'delete'],
    'GET /admin/feedback.Feedback/index' => [AdminFeedbacks::class, 'index'],
    'GET /admin/feedback.Feedback/items' => [AdminFeedbacks::class, 'items'],
    'GET /admin/feedback.Feedback/detail/{id}' => [AdminFeedbacks::class, 'detail'],
    'POST /admin/feedback.Feedback/read/{id}' => [AdminFeedbacks::class, 'read'],
    'POST /admin/feedback.Feedback/delete/{id}' => [AdminFeedbacks::class, 'delete'],
    'GET /admin/product.Category/index' => [AdminProductCategories::class, 'index'],
    'GET /admin/product.Category/create' => [AdminProductCategories::class, 'create'],
    'GET /admin/product.Category/items' => [AdminProductCategories::class, 'items'],
    'POST /admin/product.Category/save' => [AdminProductCategories::class, 'save'],
    'POST /admin/product.Category/delete/{id}' => [AdminProductCategories::class, 'delete'],
    'GET /admin/product.Product/index' => [AdminProducts::class, 'index'],
    'GET /admin/product.Product/create' => [AdminProducts::class, 'create'],
    'GET /admin/product.Product/items' => [AdminProducts::class, 'items'],
    'POST /admin/product.Product/save' => [AdminProducts::class, 'save'],
    'POST /admin/product.Product/delete/{id}' => [AdminProducts::class, 'delete'],
    'GET /admin/article.Category/index' => [AdminArticleCategories::class, 'index'],
    'GET /admin/article.Category/create' => [AdminArticleCategories::class, 'create'],
    'GET /admin/article.Category/items' => [AdminArticleCategories::class, 'items'],
    'POST /admin/article.Category/save' => [AdminArticleCategories::class, 'save'],
    'POST /admin/article.Category/delete/{id}' => [AdminArticleCategories::class, 'delete'],
    'GET /admin/article.Article/index' => [AdminArticle::class, 'index'],
    'GET /admin/article.Article/create' => [AdminArticle::class, 'create'],
    'GET /admin/article.Article/items' => [AdminArticle::class, 'items'],
    'POST /admin/article.Article/save' => [AdminArticle::class, 'save'],
    'POST /admin/article.Article/delete/{id}' => [AdminArticle::class, 'delete'],
];
