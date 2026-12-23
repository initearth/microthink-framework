<?php

declare(strict_types=1);

namespace app\controller\admin;

use app\controller\Controller;
use microthink\Response;

final class Index extends Controller
{
    public function index(): string|Response
    {
        $admin = $this->requireAdmin(true);

        if ($admin instanceof Response) {
            return $admin;
        }

        $think = db();

        $site = (array) ($think->query(
            'SELECT site_name FROM website WHERE id = 1'
        )[0] ?? []);

        return $this->render('admin/index', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'config' => config('init'),
        ]);
    }

    public function me(): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        $role = (array) (db()->query('SELECT title FROM store_role WHERE id = ?', [(int) $admin['role_id']])[0] ?? []);
        $mobile = (string) $admin['mobile'];

        return [
            'ok' => true,
            'user' => [
                'id' => (int) $admin['id'],
                'username' => $mobile,
                'title' => (string) ((string) $admin['nickname'] !== '' ? $admin['nickname'] : $mobile),
                'group' => (string) ($role['title'] ?? '用户组'),
            ],
        ];
    }

    public function menu(): array
    {
        return config('menu');
    }
}
