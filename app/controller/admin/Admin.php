<?php

declare(strict_types=1);

namespace app\controller\admin;

use app\controller\Controller;
use microthink\Request;
use microthink\Response;

final class Admin extends Controller
{
    public function login(): string|Response
    {
        if ($this->isAdmin()) {
            return Response::redirect('/admin');
        }

        $think = db();

        $site = (array) ($think->query(
            'SELECT site_name FROM website WHERE id = 1'
        )[0] ?? []);

        return view('admin/login', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'error' => '',
        ]);
    }

    public function doLogin(Request $request): Response
    {
        $username = trim((string) $request->input('username', ''));
        $password = (string) $request->input('password', '');

        if ($username === '' || $password === '') {
            return $this->fail('请输入账号和密码', 422);
        }

        $think = db();
        $rows = (array) $think->query(
            'SELECT id, mobile, password, nickname, role_id, status, delete_time
             FROM store_user WHERE mobile = ? LIMIT 1',
            [$username]
        );
        $user = $rows[0] ?? null;

        if (!is_array($user) || (int) $user['status'] !== 1 || (int) $user['delete_time'] !== 0) {
            return $this->fail('账号不存在或已禁用', 401);
        }

        if (!password_verify($password, (string) ($user['password'] ?? ''))) {
            return $this->fail('账号或密码错误', 401);
        }

        $id = (int) $user['id'];
        $think->query('UPDATE store_user SET update_time = ? WHERE id = ?', [time(), $id]);

        $role = (array) ($think->query('SELECT title FROM store_role WHERE id = ?', [(int) $user['role_id']])[0] ?? []);

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        session('admin_id', $id);
        session('admin_username', (string) $user['mobile']);

        return Response::json([
            'status' => 'success',
            'code' => 0,
            'message' => '登录成功',
            'data' => [
                'user' => [
                    'id' => $id,
                    'username' => (string) $user['mobile'],
                    'name' => (string) ((string) $user['nickname'] !== '' ? $user['nickname'] : $user['mobile']),
                    'group' => (string) ($role['title'] ?? '用户组'),
                ],
            ],
        ]);
    }

    public function logout(): Response
    {
        session(null);

        return Response::json([
            'status' => 'success',
            'code' => 0,
            'message' => '退出成功',
        ]);
    }

    public function read(int $id): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        $think = db();

        $rows = (array) $think->query(
            'SELECT id, mobile, nickname, role_id, status, create_time, update_time
             FROM store_user WHERE id = ? AND delete_time = 0',
            [$id]
        );

        return ['user' => $rows[0] ?? null];
    }

    private function fail(string $message, int $status): Response
    {
        return Response::json([
            'status' => 'fail',
            'code' => $status,
            'message' => $message,
            'data' => null,
        ], $status);
    }
}
