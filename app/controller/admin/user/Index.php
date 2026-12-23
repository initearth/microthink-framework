<?php

declare(strict_types=1);

namespace app\controller\admin\user;

use app\controller\Controller;
use microthink\Request;
use microthink\Response;
use Throwable;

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

        return $this->render('admin/user/index', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
        ]);
    }

    public function items(Request $request): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        $think = db();

        $page = max(1, (int) $request->input('page', 1));
        $limit = min(100, max(1, (int) $request->input('limit', 10)));
        $keyword = trim((string) $request->input('keyword', ''));

        $where = '';
        $bindings = [];

        if ($keyword !== '') {
            $where = ' WHERE username LIKE ? OR email LIKE ? OR title LIKE ? OR wname LIKE ?';
            $like = '%' . $keyword . '%';
            $bindings = [$like, $like, $like, $like];
        }

        $total = (int) ($think->query(
            'SELECT COUNT(*) AS total FROM user' . $where,
            $bindings
        )[0]['total'] ?? 0);

        $rows = (array) $think->query(
            'SELECT id, username, email, title, name, wname, tel, mobile, cid, disabled,
                    loginnum, lasttime, lastip, create_time, update_time
             FROM user' . $where . ' ORDER BY id ASC LIMIT ? OFFSET ?',
            array_merge($bindings, [$limit, ($page - 1) * $limit])
        );

        return ['code' => 0, 'msg' => '', 'count' => $total, 'data' => $rows];
    }

    public function save(Request $request): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        $id = (int) $request->input('id', 0);
        $isUpdate = $id > 0;
        $username = trim((string) $request->input('username', ''));
        $email = trim((string) $request->input('email', ''));
        $title = trim((string) $request->input('title', ''));
        $name = trim((string) $request->input('name', ''));
        $wname = trim((string) $request->input('wname', ''));
        $tel = trim((string) $request->input('tel', ''));
        $mobile = trim((string) $request->input('mobile', ''));
        $cid = (int) $request->input('cid', 1);
        $disabled = (int) $request->input('disabled', 0);

        if ($username === '' || mb_strlen($username) > 60) {
            return Response::json(['error' => '用户名不能为空且不能超过 60 个字符'], 422);
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
            return Response::json(['error' => '请输入有效的邮箱地址（不超过 120 个字符）'], 422);
        }

        foreach (['title' => $title, 'name' => $name, 'wname' => $wname] as $label => $value) {
            if (mb_strlen($value) > 60) {
                return Response::json(['error' => $label . ' 不能超过 60 个字符'], 422);
            }
        }

        foreach (['tel' => $tel, 'mobile' => $mobile] as $label => $value) {
            if (mb_strlen($value) > 60) {
                return Response::json(['error' => $label . ' 不能超过 60 个字符'], 422);
            }
        }

        if ($cid < 0 || $cid > 1000000) {
            return Response::json(['error' => '用户组 ID 无效'], 422);
        }

        if (!in_array($disabled, [0, 1], true)) {
            return Response::json(['error' => '状态无效'], 422);
        }

        $think = db();

        $exists = (array) $think->query(
            'SELECT id FROM user WHERE (username = ? OR email = ?) AND id <> ?',
            [$username, $email, $id]
        );

        if ($exists !== []) {
            return Response::json(['error' => '用户名或邮箱已存在'], 422);
        }

        $now = time();
        $fields = [
            'username' => $username,
            'email' => $email,
            'title' => $title,
            'name' => $name,
            'wname' => $wname,
            'tel' => $tel,
            'mobile' => $mobile,
            'cid' => $cid,
            'disabled' => $disabled,
            'update_time' => $now,
        ];

        try {
            if ($isUpdate) {
                $current = (array) $think->query('SELECT id FROM user WHERE id = ?', [$id]);

                if ($current === []) {
                    return Response::json(['error' => '用户不存在'], 404);
                }

                $set = implode(', ', array_map(static fn (string $column): string => $column . ' = ?', array_keys($fields)));
                $think->query('UPDATE user SET ' . $set . ' WHERE id = ?', array_merge(array_values($fields), [$id]));
            } else {
                $fields['create_time'] = $now;
                $columns = implode(', ', array_keys($fields));
                $placeholders = implode(', ', array_fill(0, count($fields), '?'));
                $id = (int) $think->query(
                    'INSERT INTO user (' . $columns . ') VALUES (' . $placeholders . ')',
                    array_values($fields)
                );
            }
        } catch (Throwable $e) {
            $data = ['error' => '保存用户失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        return ['ok' => true, 'id' => $id, 'message' => $isUpdate ? '用户已保存' : '用户已创建'];
    }

    public function delete(int $id): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        if ($id <= 0) {
            return Response::json(['error' => '用户 ID 无效'], 422);
        }

        if ($id === 1) {
            return Response::json(['error' => '内置管理员账号不可删除'], 422);
        }

        $think = db();

        try {
            $affected = (int) $think->query('DELETE FROM user WHERE id = ?', [$id]);
        } catch (Throwable $e) {
            $data = ['error' => '删除用户失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        if ($affected === 0) {
            return Response::json(['error' => '用户不存在'], 404);
        }

        return ['ok' => true, 'message' => '用户已删除'];
    }
}
