<?php

declare(strict_types=1);

namespace app\controller\docs;

use microthink\View;

final class Index
{
    public function __construct(private View $view)
    {
    }

    public function index(): string
    {
        $root = dirname(__DIR__, 3);

        $routes = (array) (require $root . '/route/web.php');
        $configFiles = array_map(
            static fn (string $file): string => basename($file, '.php'),
            glob($root . '/config/*.php') ?: []
        );
        sort($configFiles);

        return $this->view->render('docs/index', [
            'routes' => $routes,
            'configFiles' => $configFiles,
            'tables' => $this->tables(),
        ]);
    }

    private function tables(): array
    {
        $think = db();

        try {
            $rows = config('database.driver') === 'mysql'
                ? (array) $think->query('SHOW TABLES')
                : (array) $think->query(
                    "SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name"
                );
        } catch (\Throwable) {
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
