<?php

declare(strict_types=1);

namespace app\controller\admin;

use microthink\Request;
use microthink\Response;

final class Admin
{
    public function login(): string|Response
    {
        if (admin_user() !== null) {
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
            'SELECT id, username, password, title, name, cid, disabled
             FROM user WHERE username = ? LIMIT 1',
            [$username]
        );
        $user = $rows[0] ?? null;

        if (!is_array($user) || (int) $user['disabled'] === 1) {
            return $this->fail('账号不存在或已禁用', 401);
        }

        $stored = (string) ($user['password'] ?? '');
        $valid = false;
        $upgrade = false;

        if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$2a$') || str_starts_with($stored, '$argon2')) {
            $valid = password_verify($password, $stored);
        } elseif ($stored !== '' && hash_equals($stored, $password)) {
            $valid = true;
            $upgrade = true;
        }

        if (!$valid) {
            return $this->fail('用户名或密码错误', 401);
        }

        $now = time();
        $id = (int) $user['id'];

        if ($upgrade) {
            $think->query(
                'UPDATE user SET password = ?, update_time = ? WHERE id = ?',
                [password_hash($password, PASSWORD_DEFAULT), $now, $id]
            );
        }

        $ip = (string) $request->server('REMOTE_ADDR', '');
        $think->query(
            'UPDATE user SET loginnum = loginnum + 1, lasttime = ?, lastip = ?, update_time = ? WHERE id = ?',
            [$now, $ip, $now, $id]
        );

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        $token = bin2hex(random_bytes(32));
        session('admin_id', $id);
        session('admin_username', (string) $user['username']);
        session('admin_token', $token);

        return Response::json([
            'status' => 'success',
            'code' => 0,
            'message' => '登录成功',
            'data' => [
                'token' => $token,
                'tokenType' => 'Bearer',
                'expiresIn' => 3600,
                'user' => [
                    'id' => $id,
                    'username' => (string) $user['username'],
                    'name' => (string) ($user['title'] !== '' ? $user['title'] : $user['username']),
                    'group' => (int) $user['cid'] === 1 ? '超级管理员组' : '用户组',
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
