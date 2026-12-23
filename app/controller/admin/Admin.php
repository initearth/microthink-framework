<?php

declare(strict_types=1);

namespace app\controller\admin;

use microthink\Request;
use microthink\Response;

final class Admin
{
    public function login(): string
    {
        $think = db();

        $site = (array) ($think->query(
            'SELECT site_name FROM setting WHERE id = 1'
        )[0] ?? []);

        return view('admin/login', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'error' => '',
        ]);
    }

    public function doLogin(Request $request): Response
    {
        return Response::json(['error' => '管理员登录认证尚未实现'], 501);
    }

    public function read(int $id): array
    {
        $think = db();

        $rows = (array) $think->query(
            'SELECT id, username, cid, create_time, update_time
             FROM user WHERE id = ?',
            [$id]
        );

        return ['user' => $rows[0] ?? null];
    }
}
