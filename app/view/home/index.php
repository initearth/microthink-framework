<?php
if (!isset($siteName)) {
    $siteName = 'microthink-framework';
}
if (!isset($categories) || !is_array($categories)) {
    $categories = [];
}
?>
<!doctype html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>提交反馈 - <?= e($siteName) ?></title>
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
            <li class="layui-nav-item"><a href="/admin/users">用户管理</a></li>
            <li class="layui-nav-item"><a href="/admin">后台管理</a></li>
            <li class="layui-nav-item"><a href="/admin/login">后台登录</a></li>
        </ul>
    </div>
</header>

<section class="home-hero">
    <div class="layui-container">
        <span class="home-hero-tag">用户反馈</span>
        <h1>告诉我们您的想法</h1>
        <p>问题反馈、功能建议或使用体验都可以提交，我们会尽快查看。</p>
    </div>
</section>

<main class="layui-container home-main">
    <div class="layui-row layui-col-space20">
        <div class="layui-col-md8">
            <div class="layui-card home-card">
                <div class="layui-card-header"><i class="layui-icon layui-icon-edit"></i> 填写反馈内容</div>
                <div class="layui-card-body">
                    <form class="layui-form home-form" id="home-feedback-form" action="/feedback" method="post" lay-filter="home-feedback-form">
                        <div class="layui-form-item">
                            <label class="layui-form-label" for="bid">反馈分类</label>
                            <div class="layui-input-block">
                                <select name="bid" id="bid" required lay-verify="required">
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= (int) $category['bid'] ?>"><?= e($category['bname']) ?></option>
                                    <?php endforeach; ?>
                                    <?php if ($categories === []): ?>
                                        <option value="">暂无分类</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>

                        <div class="layui-form-item">
                            <label class="layui-form-label" for="title">标题</label>
                            <div class="layui-input-block">
                                <input type="text" id="title" name="title" required
                                       lay-verify="required|title" maxlength="200"
                                       placeholder="请输入反馈标题（不超过 200 字）" class="layui-input">
                            </div>
                        </div>

                        <div class="layui-form-item layui-form-text">
                            <label class="layui-form-label" for="saytext">内容</label>
                            <div class="layui-input-block">
                                <textarea id="saytext" name="saytext" required
                                          lay-verify="required|content" maxlength="5000"
                                          placeholder="请详细描述您的问题或建议（不超过 5000 字）"
                                          class="layui-textarea home-textarea"></textarea>
                            </div>
                        </div>

                        <div class="layui-form-item">
                            <label class="layui-form-label" for="name">姓名</label>
                            <div class="layui-input-block">
                                <input type="text" id="name" name="name" maxlength="60"
                                       placeholder="选填" autocomplete="name" class="layui-input">
                            </div>
                        </div>

                        <div class="layui-row layui-col-space16">
                            <div class="layui-col-md6">
                                <div class="layui-form-item">
                                    <label class="layui-form-label" for="email">邮箱</label>
                                    <div class="layui-input-block">
                                        <input type="email" id="email" name="email" maxlength="120"
                                               lay-verify="email" placeholder="选填，便于回复" autocomplete="email"
                                               class="layui-input">
                                    </div>
                                </div>
                            </div>
                            <div class="layui-col-md6">
                                <div class="layui-form-item">
                                    <label class="layui-form-label" for="mycall">电话</label>
                                    <div class="layui-input-block">
                                        <input type="text" id="mycall" name="mycall" maxlength="60"
                                               placeholder="选填" autocomplete="tel" class="layui-input">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="layui-form-item home-actions">
                            <div class="layui-input-block">
                                <button type="submit" class="layui-btn" lay-submit lay-filter="home-feedback-submit">
                                    提交反馈
                                </button>
                                <button type="reset" class="layui-btn layui-btn-primary">重置</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <aside class="layui-col-md4">
            <div class="layui-card home-card">
                <div class="layui-card-header"><i class="layui-icon layui-icon-tips"></i> 提交说明</div>
                <div class="layui-card-body">
                    <ul class="home-tips">
                        <li>标题与内容为必填项，请尽量描述清楚。</li>
                        <li>姓名、邮箱、电话为选填，方便后续联系回复。</li>
                        <li>提交后会记录发布时间与来源 IP，默认标记为未读。</li>
                        <li>表单通过 AJAX 提交到 <code>POST /feedback</code> 接口。</li>
                    </ul>
                </div>
            </div>
        </aside>
    </div>
</main>

<footer class="home-footer">
    <div class="layui-container"><?= e($siteName) ?> · 基于 layui 构建</div>
</footer>

<script src="/theme/ui/layui/layui.js"></script>
<script src="/theme/index/js/index.js"></script>
</body>
</html>
