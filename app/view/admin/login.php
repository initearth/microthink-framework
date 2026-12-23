<?php
$siteName = isset($siteName) ? (string) $siteName : 'microthink-framework';
$error = isset($error) ? (string) $error : '';
?>
<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>管理员登录 - <?= e($siteName) ?></title>
    <link rel="stylesheet" href="/theme/ui/layui/css/layui.css">
    <link rel="stylesheet" href="/theme/admin/css/login.css">
</head>
<body class="admin-login-body">
<div class="admin-login-wrap">
    <div class="admin-login-card">
        <div class="admin-login-brand">
            <span class="admin-login-mark">m</span>
            <span><?= e($siteName) ?></span>
        </div>
        <h1 class="admin-login-title">管理员登录</h1>
        <p class="admin-login-subtitle">请输入管理员账号与密码以进入后台</p>

        <?php if ($error !== ''): ?>
            <div class="layui-elem-quote layui-quote-nm admin-login-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form class="layui-form admin-login-form" action="/admin/login" method="post" lay-filter="admin-login-form">
            <div class="layui-form-item">
                <label class="layui-form-label" for="username">用户名</label>
                <div class="layui-input-block">
                    <input type="text" id="username" name="username" required
                           lay-verify="required" autocomplete="username"
                           placeholder="请输入用户名" class="layui-input">
                </div>
            </div>

            <div class="layui-form-item">
                <label class="layui-form-label" for="password">密码</label>
                <div class="layui-input-block">
                    <input type="password" id="password" name="password" required
                           lay-verify="required" autocomplete="current-password"
                           placeholder="请输入密码" class="layui-input">
                </div>
            </div>

            <div class="layui-form-item admin-login-extra">
                <div class="layui-input-block">
                    <input type="checkbox" name="remember" value="1" title="记住我" lay-skin="primary">
                    <a href="/" class="admin-login-back">返回首页</a>
                </div>
            </div>

            <div class="layui-form-item">
                <div class="layui-input-block">
                    <button type="submit" class="layui-btn admin-login-btn" lay-submit lay-filter="admin-login">
                        登录
                    </button>
                </div>
            </div>
        </form>
    </div>
    <p class="admin-login-footer">基于 layui 构建 · <?= e($siteName) ?></p>
</div>

<script src="/theme/ui/layui/layui.js"></script>
<script src="/theme/admin/js/login.js"></script>
</body>
</html>
