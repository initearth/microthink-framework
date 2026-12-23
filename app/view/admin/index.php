<?php
if (!isset($siteName)) {
    $siteName = 'microthink-framework';
}
if (!isset($config) || !is_array($config)) {
    $config = [];
}
$adminConfigJson = json_encode(
    $config,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);
?>
<!doctype html>
<html lang="zh-CN">
<head>
    <base href="/theme/admin/" />
    <title><?= e($siteName) ?> - 后台管理</title>
    <meta charset="utf-8" />
    <meta name="robots" content="noindex,nofollow" />
    <meta name="theme-color" content="#20222A" />
    <meta name="color-scheme" content="light" />
    <meta name="renderer" content="webkit" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="<?= e($siteName) ?> - 基于 layui 的 iframe 版后台管理面板" />
    <meta name="referrer" content="no-referrer" />
    <link rel="icon" href="/theme/admin/favicon.ico" />
    <link rel="stylesheet" href="/theme/admin/component/layui/css/layui.css" />
    <link rel="stylesheet" href="/theme/admin/theme/admin/css/admin.css" />
    <link rel="stylesheet" href="/theme/admin/theme/admin/css/light.css" />
    <link rel="stylesheet" href="/theme/admin/theme/admin/css/reset.css" />
</head>
<body id="tsa_home_iframe" class="layui-layout-body mytsa-admin">
    <div id="tsa_app" class="layui-layout layui-layout-admin">
        <div class="layui-header">
            <ul class="layui-nav layui-layout-left">
                <li class="collapse layui-nav-item" lay-unselect>
                    <a
                        href="javascript:;"
                        class="layui-icon layui-icon-shrink-right"
                        title="侧边伸缩"
                        role="button"
                        aria-label="侧边伸缩"
                        aria-expanded="true"
                    ></a>
                </li>
                <li class="layui-nav-item layui-hide-xs" lay-unselect>
                    <a href="/" target="_blank" title="前台">
                        <i class="layui-icon layui-icon-website"></i>
                    </a>
                </li>
                <li class="refresh layui-nav-item layui-hide-xs" lay-unselect>
                    <a href="javascript:;" loading="600" title="刷新">
                        <i class="layui-icon layui-icon-refresh-1"></i>
                    </a>
                </li>
            </ul>

            <ul class="layui-nav layui-layout-right">
                <li class="layui-nav-item" lay-unselect>
                    <a
                        href="javascript:;"
                        user-menu-id="10"
                        user-menu-title="首页"
                        user-menu-url="/theme/admin/iframe/home.html"
                        title="消息中心"
                    >
                        <i class="layui-icon layui-icon-notice"></i>
                        <span class="layui-badge-dot"></span>
                    </a>
                </li>

                <li class="layui-nav-item user" lay-unselect>
                    <a href="javascript:;" class="user-entry">
                        <img
                            class="user-avatar"
                            src="/theme/admin/theme/admin/images/avatar.svg"
                            alt="用户头像"
                        />
                        <span class="user-meta layui-hide-xs">
                            <span class="user-name">管理员</span>
                            <span class="user-group">超级管理员组</span>
                        </span>
                    </a>
                    <dl class="layui-nav-child">
                        <dd>
                            <a
                                user-menu-url="/theme/admin/iframe/home.html"
                                user-menu-id="10"
                                user-menu-title="首页"
                            >消息中心</a>
                        </dd>
                        <hr />
                        <dd style="text-align: center">
                            <a href="javascript:void(0);" class="logout">注销登录</a>
                        </dd>
                    </dl>
                </li>
                <li class="layui-nav-item layui-hide-xs theme-mode-nav" lay-unselect>
                    <a href="javascript:;" class="theme-mode-toggle" title="主题模式">
                        <div class="layui-form ws-header-theme" lay-filter="header-theme">
                            <input
                                type="checkbox"
                                name="theme-mode"
                                id="ID-header-theme-mode-nav"
                                lay-filter="header-theme-mode"
                                lay-skin="switch"
                                title=""
                            />
                            <div lay-checkbox="" class="theme-mode-icons">
                                <i class="layui-icon layui-icon-moon"></i>|<i
                                    class="layui-icon layui-icon-light"
                                ></i>
                            </div>
                        </div>
                    </a>
                </li>
                <li class="layui-nav-item layui-hide-xs" lay-unselect="">
                    <a href="javascript:;" class="setting"
                        ><i class="layui-icon layui-icon-more-vertical"></i
                    ></a>
                </li>
            </ul>
        </div>

        <div class="layui-side layui-bg-black">
            <div
                class="layui-logo"
                user-menu-id="10"
                user-menu-title="首页"
                user-menu-url="/theme/admin/iframe/home.html"
                title="返回首页"
                style="cursor: pointer"
            >
                <img
                    class="logo"
                    alt="<?= e($siteName) ?>"
                    width="34"
                    height="34"
                    decoding="async"
                    src="/theme/admin/theme/admin/images/logo.webp"
                />
                <span class="title"><?= e($siteName) ?></span>
            </div>
            <div class="layui-side-scroll">
                <div id="side"></div>
                <ul class="mytsa-side-links">
                    <li>
                        <a href="/docs" target="_blank" rel="noopener noreferrer">
                            <i class="layui-icon layui-icon-read"></i>
                            <span>开发文档</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div id="tsa_app_tabs" class="mytsa-pagetabs mytsa-page-tabs">
            <div
                id="content"
                class="mytsa-tabs layui-tabs"
                lay-options="{closable: true, headerMode:'scroll'}"
            >
                <ul id="content-header" class="layui-tabs-header"></ul>
            </div>
        </div>

        <div id="tsa_app_body" class="layui-body">
            <div id="content-body" class="layui-tabs-body mytsa-tabs-body"></div>
            <div id="content-loading" class="mytsa-tab-page-loading">
                <div class="ball-loader">
                    <span></span><span></span><span></span><span></span>
                </div>
            </div>
        </div>

        <div class="mytsa-cover mytsa-body-shade"></div>
        <div class="loader-wrapper">
            <div class="loader"></div>
        </div>
    </div>

    <div class="mytsa-collapsed-pe collapse">
        <a
            href="javascript:;"
            class="layui-icon layui-icon-shrink-right"
            role="button"
            aria-label="侧边伸缩"
            aria-expanded="true"
        ></a>
    </div>

    <script>
        window.MYTSA_AUTH_MODE = 'session';
        window.MYTSA_MOCK_API = false;
        window.MYTSA_MOCK_DATA_URL = '/theme/admin/api/mock/api.json';
    </script>
    <script src="/theme/admin/component/layui/layui.js"></script>
    <script src="/theme/admin/component/axios/axios.min.js"></script>
    <script src="/theme/admin/component/request/request.js"></script>
    <script src="/theme/admin/theme/request/js/auth.js"></script>
    <script src="/theme/admin/theme/request/js/mock-adapter.js"></script>
    <script src="/theme/admin/theme/request/js/request.config.js"></script>
    <script src="/theme/admin/component/mytsa/mytsa.js"></script>

    <script>
        layui.use(['admin'], function () {
            var admin = layui.admin;
            var auth = window.MYTSA_AUTH;

            function loginUrl() {
                return '/admin/login';
            }

            auth.onUnauthorized(function () {
                window.location.href = loginUrl();
            });

            window.axios.get('/admin/me')
                .then(function () {
                    admin.render(<?= $adminConfigJson ?>);
                })
                .catch(function () {
                    auth.revoke();
                    window.location.href = loginUrl();
                });

            admin.logout(function () {
                window.axios.post('/admin/logout', {}, { meta: { auth: false } })
                    .catch(function () {})
                    .finally(function () {
                        auth.revoke();
                        window.location.href = loginUrl();
                    });
            });
        });
    </script>
</body>
</html>
