<?php

declare(strict_types=1);

namespace app\controller\admin;

use microthink\Response;
use microthink\View;

final class Index
{
    public function __construct(private View $view)
    {
    }

    public function index(): string|Response
    {
        $admin = admin_user();

        if ($admin === null) {
            return Response::redirect('/admin/login');
        }

        $think = db();

        $site = (array) ($think->query(
            'SELECT site_name FROM website WHERE id = 1'
        )[0] ?? []);

        return $this->view->render('admin/index', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'config' => require dirname(__DIR__, 3) . '/config/init.php',
        ]);
    }

    public function me(): array|Response
    {
        $admin = admin_user();

        if ($admin === null) {
            return Response::json(['error' => '未登录'], 401);
        }

        return [
            'ok' => true,
            'user' => [
                'id' => (int) $admin['id'],
                'username' => (string) $admin['username'],
                'title' => (string) ($admin['title'] !== '' ? $admin['title'] : $admin['username']),
                'group' => (int) $admin['cid'] === 1 ? '超级管理员组' : '用户组',
            ],
        ];
    }

    public function menu(): array
    {
        return require dirname(__DIR__, 3) . '/config/menu.php';
    }
}
