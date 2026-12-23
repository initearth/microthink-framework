<?php
if (!isset($routes) || !is_array($routes)) {
    $routes = [];
}
if (!isset($configFiles) || !is_array($configFiles)) {
    $configFiles = [];
}
if (!isset($tables) || !is_array($tables)) {
    $tables = [];
}

$tagOpen = '[' . 't:loop';
$tagClose = '[/' . 't:loop]';
?>
<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>开发文档 - microthink-framework</title>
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
            <li class="layui-nav-item layui-this"><a href="/docs">开发文档</a></li>
            <li class="layui-nav-item"><a href="/docs/template">模板示例</a></li>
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
                        <li><a href="/docs/template">模板示例</a></li>
                        <li><a href="#overview">框架概览</a></li>
                        <li><a href="#routes">路由清单</a></li>
                        <li><a href="#config">配置文件</a></li>
                        <li><a href="#tables">数据表</a></li>
                        <li><a href="#helpers">助手函数</a></li>
                        <li><a href="#tags">灵动标签</a></li>
                    </ul>
                </div>
            </div>
        </aside>

        <main class="layui-col-md9">
            <div class="layui-card docs-card" id="overview">
                <div class="layui-card-header"><i class="layui-icon layui-icon-home"></i> 框架概览</div>
                <div class="layui-card-body">
                    <p>参考 ThinkPHP8 分层思想的极简 PHP 框架，只保留请求到响应的最小闭环，支持 SQLite 与 MySQL。</p>
                    <div class="docs-badges">
                        <span class="layui-badge layui-bg-green">PHP 8.3+</span>
                        <span class="layui-badge layui-bg-blue">单一入口</span>
                        <span class="layui-badge layui-bg-blue">显式数组路由</span>
                        <span class="layui-badge layui-bg-blue">反射容器</span>
                        <span class="layui-badge layui-bg-blue">原生 PHP 视图</span>
                        <span class="layui-badge layui-bg-blue">闭包中间件</span>
                        <span class="layui-badge">无 ORM / 无 Facade</span>
                    </div>
                </div>
            </div>

            <div class="layui-card docs-card" id="routes">
                <div class="layui-card-header"><i class="layui-icon layui-icon-link"></i> 路由清单</div>
                <div class="layui-card-body">
                    <table class="layui-table">
                        <thead>
                        <tr>
                            <th>方法</th>
                            <th>路径</th>
                            <th>处理器</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($routes as $rule => $handler): ?>
                            <?php
                            $parts = explode(' ', trim((string) $rule), 2);
                            $method = $parts[0] ?? '';
                            $path = $parts[1] ?? '';
                            $target = is_array($handler)
                                ? ((string) ($handler[0] ?? '')) . '::' . ((string) ($handler[1] ?? ''))
                                : (is_string($handler) ? $handler : 'Closure');
                            ?>
                            <tr>
                                <td><span class="layui-badge layui-bg-blue"><?= e($method) ?></span></td>
                                <td><code><?= e($path) ?></code></td>
                                <td><code><?= e($target) ?></code></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="layui-card docs-card" id="config">
                <div class="layui-card-header"><i class="layui-icon layui-icon-set"></i> 配置文件</div>
                <div class="layui-card-body">
                    <p>启动时自动加载 <code>config/*.php</code>，文件名即配置顶层键：</p>
                    <table class="layui-table">
                        <thead>
                        <tr>
                            <th>文件</th>
                            <th>读取示例</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($configFiles as $file): ?>
                            <tr>
                                <td><code>config/<?= e($file) ?>.php</code></td>
                                <td><code>config('<?= e($file) ?>')</code></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="layui-card docs-card" id="tables">
                <div class="layui-card-header">
                    <i class="layui-icon layui-icon-table"></i> 数据表（<?= count($tables) ?>）
                </div>
                <div class="layui-card-body">
                    <?php if ($tables === []): ?>
                        <div class="docs-empty">数据库尚未初始化，请先导入 <code>database/schema.sql</code> 或 <code>database/schema.mysql.sql</code>。</div>
                    <?php else: ?>
                        <div class="docs-badges">
                            <?php foreach ($tables as $table): ?>
                                <span class="layui-badge layui-bg-green"><?= e($table) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <p class="docs-hint">全部数据访问统一通过 <code>db()-&gt;query($sql, $bindings)</code> 执行参数化 SQL。</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="layui-card docs-card" id="helpers">
                <div class="layui-card-header"><i class="layui-icon layui-icon-code-circle"></i> 助手函数</div>
                <div class="layui-card-body">
                    <table class="layui-table">
                        <thead>
                        <tr>
                            <th>函数</th>
                            <th>说明</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr><td><code>app()</code></td><td>获取当前 <code>App</code> 实例</td></tr>
                        <tr><td><code>config('database.driver')</code></td><td>配置读写，支持 <code>.</code> 逐级查询、<code>?key</code> 判存在</td></tr>
                        <tr><td><code>cache('key', $value, 3600)</code></td><td>文件缓存读写与删除</td></tr>
                        <tr><td><code>cookie('name', $value)</code></td><td>Cookie 读写与删除</td></tr>
                        <tr><td><code>env('app.debug')</code></td><td>读取环境变量</td></tr>
                        <tr><td><code>input('post.title', '', 'trim')</code></td><td>获取请求输入，支持来源前缀与过滤器</td></tr>
                        <tr><td><code>session('user_id', 1)</code></td><td>Session 读写与删除</td></tr>
                        <tr><td><code>url('/docs', ['page' => 2])</code></td><td>生成 URL</td></tr>
                        <tr><td><code>validate($rules)</code></td><td>创建验证器</td></tr>
                        <tr><td><code>app_path() / base_path() / config_path()</code></td><td>应用、基础与配置目录</td></tr>
                        <tr><td><code>public_path() / root_path() / runtime_path()</code></td><td>Web 根、项目根与运行时目录</td></tr>
                        <tr><td><code>request()</code></td><td>获取当前 <code>Request</code></td></tr>
                        <tr><td><code>db()</code></td><td>获取当前 <code>Db</code> 实例</td></tr>
                        <tr><td><code>view('index', $vars)</code></td><td>渲染原生 PHP 模板</td></tr>
                        <tr><td><code>e($value)</code></td><td>HTML 转义</td></tr>
                        <tr><td><code>loop($sql, $bindings, $template)</code></td><td>灵动标签：查询并循环渲染</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="layui-card docs-card" id="tags">
                <div class="layui-card-header"><i class="layui-icon layui-icon-template-1"></i> 灵动标签</div>
                <div class="layui-card-body">
                    <p>模板中可直接写 SQL 并循环输出，字段占位符采用帝国 CMS 风格 <code>[!--字段--]</code>：</p>
                    <pre><code><?= e($tagOpen . ' sql="SELECT id, title FROM feedback WHERE haveread = ? ORDER BY id DESC LIMIT ?" bind="0,10"]') . "\n"
                        . e('<li>[!--i--]. [!--title--]</li>') . "\n"
                        . e($tagClose) ?></code></pre>
                    <p class="docs-hint">支持 <code>[!--field--]</code>（转义）、<code>[!--!field--]</code>（原样）、<code>[!--i--]</code>、<code>[!--index--]</code>、<code>[!--total--]</code>。</p>
                </div>
            </div>
        </main>
    </div>
</div>

<footer class="docs-footer">
    <div class="layui-container">microthink-framework · 开发文档</div>
</footer>

<script src="/theme/ui/layui/layui.js"></script>
</body>
</html>
