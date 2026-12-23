<?php
if (!isset($siteName)) {
    $siteName = 'microthink-framework';
}
?>
<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>用户管理 - <?= e($siteName) ?></title>
    <link rel="stylesheet" href="/theme/ui/layui/css/layui.css">
    <link rel="stylesheet" href="/theme/admin/user/css/index.css">
</head>
<body class="user-body">
<header class="user-header">
    <div class="layui-container user-nav-wrap">
        <ul class="layui-nav user-nav user-nav-brand">
            <li class="layui-nav-item">
                <a class="user-brand" href="/">
                    <span class="user-brand-mark">m</span>
                    <span><?= e($siteName) ?></span>
                </a>
            </li>
        </ul>
        <ul class="layui-nav user-nav" lay-filter="user-nav">
            <li class="layui-nav-item"><a href="/">首页</a></li>
            <li class="layui-nav-item layui-this"><a href="/admin/users">用户管理</a></li>
            <li class="layui-nav-item"><a href="/docs/template">模板示例</a></li>
            <li class="layui-nav-item"><a href="/docs">开发文档</a></li>
            <li class="layui-nav-item"><a href="/admin">后台管理</a></li>
            <li class="layui-nav-item"><a href="/admin/login">后台登录</a></li>
        </ul>
    </div>
</header>

<main class="layui-container user-main">
    <div class="layui-card user-card">
        <div class="layui-card-header"><i class="layui-icon layui-icon-user"></i> 用户列表</div>
        <div class="layui-card-body">
            <div class="user-toolbar">
                <div class="user-toolbar-left">
                    <button type="button" class="layui-btn" id="user-add">
                        <i class="layui-icon layui-icon-add-1"></i> 新增用户
                    </button>
                </div>
                <div class="user-toolbar-right">
                    <input type="text" id="user-keyword" class="layui-input user-search" placeholder="搜索用户名、邮箱、标题或姓名">
                    <button type="button" class="layui-btn layui-btn-primary" id="user-search">搜索</button>
                </div>
            </div>

            <table class="layui-hide" id="user-table" lay-filter="user-table"></table>
        </div>
    </div>
</main>

<script type="text/html" id="user-status-tpl">
    {{# if (d.disabled === 1) { }}
    <span class="layui-badge layui-bg-gray">禁用</span>
    {{# } else { }}
    <span class="layui-badge layui-bg-green">正常</span>
    {{# } }}
</script>

<script type="text/html" id="user-time-tpl">
    {{# if (d.value > 0) { }}
    {{ layui.util.toDateString(d.value * 1000, 'yyyy-MM-dd HH:mm') }}
    {{# } else { }}
    -
    {{# } }}
</script>

<script type="text/html" id="user-ops-tpl">
    <button type="button" class="layui-btn layui-btn-xs" lay-event="edit">编辑</button>
    {{# if (d.id !== 1) { }}
    <button type="button" class="layui-btn layui-btn-danger layui-btn-xs" lay-event="delete">删除</button>
    {{# } }}
</script>

<form class="layui-form user-form" id="user-form" lay-filter="user-form" style="display:none;padding:20px;">
    <input type="hidden" name="id" value="0">
    <div class="layui-form-item">
        <label class="layui-form-label">用户名</label>
        <div class="layui-input-block">
            <input type="text" name="username" required lay-verify="required" maxlength="60"
                   placeholder="请输入用户名" class="layui-input">
        </div>
    </div>
    <div class="layui-form-item">
        <label class="layui-form-label">邮箱</label>
        <div class="layui-input-block">
            <input type="email" name="email" required lay-verify="required|email" maxlength="120"
                   placeholder="请输入邮箱" class="layui-input">
        </div>
    </div>
    <div class="layui-row layui-col-space10">
        <div class="layui-col-md6">
            <div class="layui-form-item">
                <label class="layui-form-label">标题</label>
                <div class="layui-input-block">
                    <input type="text" name="title" maxlength="60" placeholder="选填" class="layui-input">
                </div>
            </div>
        </div>
        <div class="layui-col-md6">
            <div class="layui-form-item">
                <label class="layui-form-label">标识</label>
                <div class="layui-input-block">
                    <input type="text" name="name" maxlength="60" placeholder="选填" class="layui-input">
                </div>
            </div>
        </div>
    </div>
    <div class="layui-row layui-col-space10">
        <div class="layui-col-md6">
            <div class="layui-form-item">
                <label class="layui-form-label">真实姓名</label>
                <div class="layui-input-block">
                    <input type="text" name="wname" maxlength="60" placeholder="选填" class="layui-input">
                </div>
            </div>
        </div>
        <div class="layui-col-md6">
            <div class="layui-form-item">
                <label class="layui-form-label">用户组 ID</label>
                <div class="layui-input-block">
                    <input type="number" name="cid" value="1" min="0" max="1000000" class="layui-input">
                </div>
            </div>
        </div>
    </div>
    <div class="layui-row layui-col-space10">
        <div class="layui-col-md6">
            <div class="layui-form-item">
                <label class="layui-form-label">电话</label>
                <div class="layui-input-block">
                    <input type="text" name="tel" maxlength="60" placeholder="选填" class="layui-input">
                </div>
            </div>
        </div>
        <div class="layui-col-md6">
            <div class="layui-form-item">
                <label class="layui-form-label">手机号</label>
                <div class="layui-input-block">
                    <input type="text" name="mobile" maxlength="60" placeholder="选填" class="layui-input">
                </div>
            </div>
        </div>
    </div>
    <div class="layui-form-item">
        <label class="layui-form-label">状态</label>
        <div class="layui-input-block">
            <input type="radio" name="disabled" value="0" title="正常" checked>
            <input type="radio" name="disabled" value="1" title="禁用">
        </div>
    </div>
    <div class="layui-form-item user-form-actions">
        <div class="layui-input-block">
            <button type="submit" class="layui-btn" lay-submit lay-filter="user-save">保存</button>
            <button type="button" class="layui-btn layui-btn-primary" id="user-cancel">取消</button>
        </div>
    </div>
</form>

<footer class="user-footer">
    <div class="layui-container"><?= e($siteName) ?> · 用户管理</div>
</footer>

<script src="/theme/ui/layui/layui.js"></script>
<script src="/theme/admin/user/js/index.js"></script>
</body>
</html>
