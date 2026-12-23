<?php

declare(strict_types=1);

namespace app\controller\docs;

use microthink\View;
use Throwable;

abstract class Docs
{
    public function __construct(protected View $view)
    {
    }

    protected function renderDoc(string $template, string $active, array $vars = []): string
    {
        $content = $this->view->render('docs/' . $template, $vars);

        return $this->view->render('docs/layout', [
            'content' => $content,
            'docMenu' => $this->docMenu(),
            'active' => $active,
        ]);
    }

    protected function docMenu(): array
    {
        return [
            ['id' => 'overview', 'title' => '框架概览', 'url' => url('docs', [], false)],
            ['id' => 'route', 'title' => '路由', 'url' => url('docs.Route/index', [], false)],
            ['id' => 'config', 'title' => '配置', 'url' => url('docs.Config/index', [], false)],
            ['id' => 'database', 'title' => '数据表', 'url' => url('docs.Database/index', [], false)],
            ['id' => 'helper', 'title' => '助手函数', 'url' => url('docs.Helper/index', [], false)],
            ['id' => 'template', 'title' => '模板与标签', 'url' => url('docs.Template/index', [], false)],
        ];
    }

    protected function routes(): array
    {
        return (array) (require dirname(__DIR__, 3) . '/route/app.php');
    }

    protected function configFiles(): array
    {
        $files = array_map(
            static fn (string $file): string => basename($file, '.php'),
            glob(dirname(__DIR__, 3) . '/config/*.php') ?: []
        );
        sort($files);

        return $files;
    }

    protected function tables(): array
    {
        $think = db();

        try {
            $rows = config('database.driver') === 'mysql'
                ? (array) $think->query('SHOW TABLES')
                : (array) $think->query(
                    "SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name"
                );
        } catch (Throwable) {
            return [];
        }

        $tables = [];

        foreach ($rows as $row) {
            $name = (string) (array_values((array) $row)[0] ?? '');

            if ($name !== '') {
                $tables[] = $name;
            }
        }

        return $tables;
    }
}
