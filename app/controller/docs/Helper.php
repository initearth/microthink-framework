<?php

declare(strict_types=1);

namespace app\controller\docs;

final class Helper extends Docs
{
    public function index(): string
    {
        return $this->renderDoc('helper', 'helper', [
            'helpers' => $this->helpers(),
        ]);
    }

    private function helpers(): array
    {
        return [
            ['app()', '获取当前 App 实例'],
            ["config('database.driver')", '配置读写，支持 . 逐级查询、?key 判存在'],
            ["cache('key', \$value, 3600)", '文件缓存读写与删除'],
            ["cookie('name', \$value)", 'Cookie 读写与删除'],
            ["env('app.debug')", '读取环境变量'],
            ["input('post.title', '', 'trim')", '获取请求输入，支持来源前缀与过滤器'],
            ["session('user_id', 1)", 'Session 读写与删除'],
            ["url('/docs', ['page' => 2])", '生成 URL'],
            ['validate($rules)', '创建验证器'],
            ['app_path() / base_path() / config_path()', '应用、基础与配置目录'],
            ['public_path() / root_path() / runtime_path()', 'Web 根、项目根与运行时目录'],
            ['request()', '获取当前 Request'],
            ['db()', '获取当前 Db 实例'],
            ["view('index', \$vars)", '渲染原生 PHP 模板'],
            ['e($value)', 'HTML 转义'],
            ['loop($sql, $bindings, $template)', '灵动标签 [t:loop]：查询并循环渲染'],
            ['loopr($rows, $template)', '灵动标签 [t:loopr]：循环渲染数组记录'],
        ];
    }
}
