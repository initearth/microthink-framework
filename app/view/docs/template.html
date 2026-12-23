<?php
if (!isset($feedbacks) || !is_array($feedbacks)) {
    $feedbacks = [];
}

$tagOpen = '[' . 't:loop';
$tagClose = '[/' . 't:loop]';
?>
<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>模板示例 - microthink-framework</title>
    <link rel="stylesheet" href="/theme/ui/layui/css/layui.css">
    <link rel="stylesheet" href="/theme/docs/css/docs.css">
</head>
<body class="docs-body">
<header class="docs-header">
    <div class="layui-container docs-nav-wrap">
        <ul class="layui-nav docs-nav docs-nav-brand">
            <li class="layui-nav-item">
                <a class="docs-brand" href="/">
                    <span class="docs-brand-mark">m</span>
                    <span>microthink-framework</span>
                </a>
            </li>
        </ul>
        <ul class="layui-nav docs-nav" lay-filter="docs-nav">
            <li class="layui-nav-item"><a href="/">首页</a></li>
            <li class="layui-nav-item layui-this"><a href="/docs/template">模板示例</a></li>
            <li class="layui-nav-item"><a href="/docs">开发文档</a></li>
            <li class="layui-nav-item"><a href="/admin/users">用户管理</a></li>
            <li class="layui-nav-item"><a href="/admin">后台管理</a></li>
            <li class="layui-nav-item"><a href="/admin/login">后台登录</a></li>
        </ul>
    </div>
</header>

<div class="layui-container docs-main">
    <div class="layui-row layui-col-space20">
        <aside class="layui-col-md3">
            <div class="layui-card docs-card docs-sidebar">
                <div class="layui-card-header">目录</div>
                <div class="layui-card-body">
                    <ul class="docs-menu">
                        <li><a href="#php-template">原生 PHP 模板</a></li>
                        <li><a href="#t-loop">灵动标签</a></li>
                        <li><a href="#think-var">全局 $think</a></li>
                    </ul>
                </div>
            </div>
        </aside>

        <main class="layui-col-md9">
            <div class="layui-card docs-card" id="php-template">
                <div class="layui-card-header"><i class="layui-icon layui-icon-template-1"></i> 原生 PHP 模板</div>
                <div class="layui-card-body">
                    <p>视图就是原生 PHP 文件，通过 <code>extract($vars, EXTR_SKIP)</code> 注入变量，使用 <code>e()</code> 转义输出：</p>
                    <ul>
                    <?php foreach ($feedbacks as $feedback): ?>
                        <li>
                            #<?= (int) $feedback['id'] ?>
                            <?= e($feedback['title']) ?>
                            <?php if (!empty($feedback['name'])): ?>
                                （<?= e($feedback['name']) ?>）
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                    </ul>
                    <pre><code><?= e('<?php foreach ($feedbacks as $feedback): ?>') . "\n"
                        . e('    <li>#<?= (int) $feedback[\'id\'] ?> <?= e($feedback[\'title\']) ?></li>') . "\n"
                        . e('<?php endforeach; ?>') ?></code></pre>
                </div>
            </div>

            <div class="layui-card docs-card" id="t-loop">
                <div class="layui-card-header"><i class="layui-icon layui-icon-list"></i> 灵动标签 [t:loop]</div>
                <div class="layui-card-body">
                    <p>模板中可直接写 SQL 并循环输出，编译后底层调用 <code>loop()</code> 与 <code>Db::query()</code>：</p>
                    <ul>
                        [t:loop sql="SELECT bid, bname FROM category ORDER BY bid ASC"]
                        <li>[!--i--]. [!--bname--]（bid=[!--bid--]）</li>
                        [/t:loop]
                    </ul>
                    <pre><code><?= e($tagOpen . ' sql="SELECT bid, bname FROM category ORDER BY bid ASC"]') . "\n"
                        . e('<li>[!--i--]. [!--bname--]（bid=[!--bid--]）</li>') . "\n"
                        . e($tagClose) ?></code></pre>
                </div>
            </div>

            <div class="layui-card docs-card" id="think-var">
                <div class="layui-card-header"><i class="layui-icon layui-icon-code-circle"></i> 全局 $think</div>
                <div class="layui-card-body">
                    <p>模板中可直接使用当前 <code>Db</code> 实例的别名 <code>$think</code> 查询数据：</p>
                    <ul>
                    <?php foreach ($think->query('SELECT id, title FROM feedback ORDER BY id DESC LIMIT 5') as $row): ?>
                        <li><?= e($row['title']) ?></li>
                    <?php endforeach; ?>
                    </ul>
                    <pre><code><?= e('<?php foreach ($think->query(\'SELECT id, title FROM feedback ORDER BY id DESC LIMIT 5\') as $row): ?>') . "\n"
                        . e('    <li><?= e($row[\'title\']) ?></li>') . "\n"
                        . e('<?php endforeach; ?>') ?></code></pre>
                </div>
            </div>
        </main>
    </div>
</div>

<footer class="docs-footer">
    <div class="layui-container">microthink-framework · 模板示例</div>
</footer>

<script src="/theme/ui/layui/layui.js"></script>
</body>
</html>
