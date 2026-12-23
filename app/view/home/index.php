<?php
if (!isset($site) || !is_array($site)) {
    $site = [];
}
if (!isset($feedbacks) || !is_array($feedbacks)) {
    $feedbacks = [];
}
if (!isset($categories) || !is_array($categories)) {
    $categories = [];
}
if (!isset($stats) || !is_array($stats)) {
    $stats = [];
}

$siteName = (string) ($site['site_name'] ?? 'microthink-framework');
$siteIntro = (string) ($site['site_intro'] ?? 'A minimal PHP framework');
?>
<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($siteName) ?></title>
    <link rel="stylesheet" href="/theme/ui/layui/css/layui.css">
    <link rel="stylesheet" href="/theme/index/css/index.css">
</head>
<body class="home-body">
<header class="home-header">
    <div class="layui-container home-nav-wrap">
        <ul class="layui-nav home-nav home-nav-brand">
            <li class="layui-nav-item">
                <a class="home-brand" href="/">
                    <span class="home-brand-mark">m</span>
                    <span><?= e($siteName) ?></span>
                </a>
            </li>
        </ul>
        <ul class="layui-nav home-nav" lay-filter="home-nav">
            <li class="layui-nav-item layui-this"><a href="/">首页</a></li>
            <li class="layui-nav-item"><a href="/docs/template">模板示例</a></li>
            <li class="layui-nav-item"><a href="/docs">开发文档</a></li>
            <li class="layui-nav-item"><a href="/feedback">提交反馈</a></li>
            <li class="layui-nav-item"><a href="/admin/login">后台登录</a></li>
            <li class="layui-nav-item"><a href="/install">安装向导</a></li>
        </ul>
    </div>
</header>

<section class="home-hero">
    <div class="layui-container">
        <div class="layui-row layui-col-space20">
            <div class="layui-col-md8">
                <div class="home-hero-inner">
                    <span class="home-hero-tag">ThinkPHP8 风格 · 极简闭环</span>
                    <h1><?= e($siteName) ?></h1>
                    <p><?= e($siteIntro) ?></p>
                    <p class="home-hero-desc">
                        只保留请求到响应的最小闭环：显式数组路由、反射容器、原生 PHP 视图与
                        <code>Db::query()</code> 直写 SQL，默认 SQLite，支持 MySQL。
                    </p>
                    <div class="home-hero-actions">
                        <a href="#home-feedback" class="layui-btn">查看反馈</a>
                        <a href="/docs/template" class="layui-btn layui-btn-primary">灵动标签示例</a>
                    </div>
                </div>
            </div>
            <div class="layui-col-md4">
                <div class="layui-row layui-col-space12">
                    <div class="layui-col-xs6">
                        <div class="home-stat">
                            <div class="home-stat-num"><?= (int) ($stats['feedbacks'] ?? 0) ?></div>
                            <div class="home-stat-label">反馈总数</div>
                        </div>
                    </div>
                    <div class="layui-col-xs6">
                        <div class="home-stat">
                            <div class="home-stat-num"><?= (int) ($stats['unread'] ?? 0) ?></div>
                            <div class="home-stat-label">未读反馈</div>
                        </div>
                    </div>
                    <div class="layui-col-xs6">
                        <div class="home-stat">
                            <div class="home-stat-num"><?= (int) ($stats['categories'] ?? 0) ?></div>
                            <div class="home-stat-label">反馈分类</div>
                        </div>
                    </div>
                    <div class="layui-col-xs6">
                        <div class="home-stat">
                            <div class="home-stat-num"><?= (int) ($stats['users'] ?? 0) ?></div>
                            <div class="home-stat-label">系统用户</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<main class="layui-container home-main" id="home-feedback">
    <div class="layui-row layui-col-space20">
        <div class="layui-col-md8">
            <div class="layui-card home-card">
                <div class="layui-card-header home-card-header">
                    <span><i class="layui-icon layui-icon-list"></i> 最新反馈</span>
                    <input type="text" id="home-search" class="layui-input home-search" placeholder="筛选标题或内容">
                </div>
                <div class="layui-card-body">
                    <?php if ($feedbacks === []): ?>
                        <div class="home-empty">暂无反馈数据。</div>
                    <?php else: ?>
                        <ul class="home-feedback-list" id="home-feedback-list">
                            <?php foreach ($feedbacks as $feedback): ?>
                                <?php
                                $keyword = mb_strtolower(
                                    (string) ($feedback['title'] ?? '') . ' ' . (string) ($feedback['saytext'] ?? '')
                                );
                                ?>
                                <li class="home-feedback" data-keyword="<?= e($keyword) ?>">
                                    <div class="home-feedback-meta">
                                        <span class="layui-badge layui-bg-blue"><?= e($feedback['category_name'] ?? '未分类') ?></span>
                                        <?php if ((int) ($feedback['haveread'] ?? 0) === 0): ?>
                                            <span class="layui-badge layui-bg-orange">未读</span>
                                        <?php endif; ?>
                                        <time><?= date('Y-m-d', (int) ($feedback['saytime'] ?? time())) ?></time>
                                        <span>#<?= (int) ($feedback['id'] ?? 0) ?></span>
                                    </div>
                                    <h2 class="home-feedback-title"><?= e($feedback['title']) ?></h2>
                                    <?php if (!empty($feedback['saytext'])): ?>
                                        <p class="home-feedback-desc"><?= e($feedback['saytext']) ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($feedback['name'])): ?>
                                        <p class="home-feedback-author">提交人：<?= e($feedback['name']) ?></p>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="home-empty" id="home-empty" hidden>没有匹配的反馈</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <aside class="layui-col-md4">
            <div class="layui-card home-card">
                <div class="layui-card-header"><i class="layui-icon layui-icon-tree"></i> 反馈分类</div>
                <div class="layui-card-body">
                    <?php if ($categories === []): ?>
                        <div class="home-empty">暂无反馈分类</div>
                    <?php else: ?>
                        <ul class="home-category-list">
                            <?php foreach ($categories as $category): ?>
                                <li>
                                    <span><?= e($category['bname']) ?></span>
                                    <span class="layui-badge layui-bg-gray"><?= e($category['bid']) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>

            <div class="layui-card home-card">
                <div class="layui-card-header"><i class="layui-icon layui-icon-app"></i> 框架特性</div>
                <div class="layui-card-body">
                    <ul class="home-feature-list">
                        <li><i class="layui-icon layui-icon-ok-circle"></i> PHP 8.3+ 单一入口</li>
                        <li><i class="layui-icon layui-icon-ok-circle"></i> 显式数组路由与反射容器</li>
                        <li><i class="layui-icon layui-icon-ok-circle"></i> 原生 PHP 模板 + 灵动标签</li>
                        <li><i class="layui-icon layui-icon-ok-circle"></i> SQLite / MySQL 双驱动</li>
                        <li><i class="layui-icon layui-icon-ok-circle"></i> 基于 Glide 的按需缩略图</li>
                    </ul>
                </div>
            </div>
        </aside>
    </div>
</main>

<footer class="home-footer">
    <div class="layui-container">
        <p>
            <?= e($siteName) ?> · 基于 layui 构建 · JSON 接口：
            <a href="/users/1">/users/1</a>
        </p>
    </div>
</footer>

<script src="/theme/ui/layui/layui.js"></script>
<script src="/theme/index/js/index.js"></script>
</body>
</html>
