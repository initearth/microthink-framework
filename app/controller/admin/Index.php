<?php

declare(strict_types=1);

namespace app\controller\admin;

use microthink\View;

final class Index
{
    public function __construct(private View $view)
    {
    }

    public function index(): string
    {
        $think = db();

        $site = (array) ($think->query(
            'SELECT site_name FROM setting WHERE id = 1'
        )[0] ?? []);

        return $this->view->render('admin/index', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'config' => require dirname(__DIR__, 3) . '/config/init.php',
        ]);
    }

    public function me(): array
    {
        return [
            'ok' => true,
            'user' => [
                'username' => 'admin',
                'title' => '管理员',
                'group' => '超级管理员组',
            ],
        ];
    }

    public function menu(): array
    {
        return require dirname(__DIR__, 3) . '/config/menu.php';
    }
}
