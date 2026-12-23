<?php

declare(strict_types=1);

namespace app\controller\admin\store;

use app\controller\Controller;
use microthink\Request;
use microthink\Response;
use Throwable;

final class User extends Controller
{
    public function index(): string|Response
    {
        $admin = $this->requireAdmin(true);

        if ($admin instanceof Response) {
            return $admin;
        }

        $site = (array) (db()->query('SELECT site_name FROM website WHERE id = 1')[0] ?? []);

        return $this->render('admin/store/user/index', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
        ]);
    }

    public function create(Request $request): string|Response
    {
        $admin = $this->requireAdmin(true);

        if ($admin instanceof Response) {
            return $admin;
        }

        $think = db();
        $site = (array) ($think->query('SELECT site_name FROM website WHERE id = 1')[0] ?? []);
        $roles = (array) $think->query('SELECT id, title FROM store_role ORDER BY sort ASC, id ASC');
        $id = max(0, (int) $request->input('id', 0));
        $user = [];

        if ($id > 0) {
            $user = (array) ($think->query(
                'SELECT id, site_id, mobile, nickname, register_time, avatar, role_id, status, intro, sort'
                . ' FROM store_user WHERE id = ? AND delete_time = 0',
                [$id]
            )[0] ?? []);
        }

        return $this->render('admin/store/user/create', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'roles' => $roles,
            'user' => $user,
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
        $roleId = (int) $request->input('role_id', 0);
        $status = $request->input('status', '');

        $where = ['u.delete_time = 0'];
        $bindings = [];

        if ($roleId > 0) {
            $where[] = 'u.role_id = ?';
            $bindings[] = $roleId;
        }

        if ($status === '0' || $status === '1' || $status === 0 || $status === 1) {
            $where[] = 'u.status = ?';
            $bindings[] = (int) $status;
        }

        if ($keyword !== '') {
            $where[] = '(u.mobile LIKE ? OR u.nickname LIKE ? OR u.intro LIKE ?)';
            $like = '%' . $keyword . '%';
            $bindings = array_merge($bindings, [$like, $like, $like]);
        }

        $condition = ' WHERE ' . implode(' AND ', $where);

        $total = (int) ($think->query('SELECT COUNT(*) AS total FROM store_user u' . $condition, $bindings)[0]['total'] ?? 0);

        $rows = (array) $think->query(
            'SELECT u.id, u.site_id, u.mobile, u.nickname, u.register_time, u.avatar, u.role_id,'
            . ' u.status, u.intro, u.sort, u.create_time, u.update_time, r.title AS role_title'
            . ' FROM store_user u LEFT JOIN store_role r ON r.id = u.role_id'
            . $condition . ' ORDER BY u.sort ASC, u.id ASC LIMIT ? OFFSET ?',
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
        $siteId = (int) $request->input('site_id', 0);
        $mobile = trim((string) $request->input('mobile', ''));
        $password = (string) $request->input('password', '');
        $nickname = trim((string) $request->input('nickname', ''));
        $avatar = trim((string) $request->input('avatar', ''));
        $roleId = (int) $request->input('role_id', 0);
        $status = (int) $request->input('status', 1);
        $intro = trim((string) $request->input('intro', ''));
        $sort = (int) $request->input('sort', 0);

        if ($mobile === '' || mb_strlen($mobile) > 20) {
            return Response::json(['error' => '登录账号不能为空且不能超过 20 个字符'], 422);
        }

        foreach (['昵称' => $nickname, '头像地址' => $avatar, '备注' => $intro] as $label => $value) {
            if (mb_strlen($value) > 255) {
                return Response::json(['error' => $label . ' 不能超过 255 个字符'], 422);
            }
        }

        if (!in_array($status, [0, 1], true)) {
            return Response::json(['error' => '状态无效'], 422);
        }

        $think = db();

        if ($roleId > 0 && ($think->query('SELECT id FROM store_role WHERE id = ?', [$roleId])[0] ?? null) === null) {
            return Response::json(['error' => '请选择有效的角色'], 422);
        }

        $exists = (array) $think->query(
            'SELECT id FROM store_user WHERE mobile = ? AND delete_time = 0 AND id <> ?',
            [$mobile, $id]
        );

        if ($exists !== []) {
            return Response::json(['error' => '登录账号已存在'], 422);
        }

        try {
            $fields = [
                'site_id' => $siteId,
                'mobile' => $mobile,
                'nickname' => $nickname,
                'avatar' => $avatar,
                'role_id' => $roleId,
                'status' => $status,
                'intro' => $intro,
                'sort' => $sort,
                'update_time' => time(),
            ];

            if ($password !== '') {
                if (mb_strlen($password) > 255) {
                    return Response::json(['error' => '密码不能超过 255 个字符'], 422);
                }
                $fields['password'] = password_hash($password, PASSWORD_DEFAULT);
            } elseif (!$isUpdate) {
                return Response::json(['error' => '新增账号必须设置密码'], 422);
            }

            if ($isUpdate) {
                $current = (array) $think->query('SELECT id FROM store_user WHERE id = ? AND delete_time = 0', [$id]);

                if ($current === []) {
                    return Response::json(['error' => '账号不存在'], 404);
                }

                $set = implode(', ', array_map(static fn (string $column): string => $column . ' = ?', array_keys($fields)));
                $think->query('UPDATE store_user SET ' . $set . ' WHERE id = ?', array_merge(array_values($fields), [$id]));
            } else {
                $now = time();
                $fields['register_time'] = $now;
                $fields['create_time'] = $now;
                $columns = implode(', ', array_keys($fields));
                $placeholders = implode(', ', array_fill(0, count($fields), '?'));
                $id = (int) $think->query(
                    'INSERT INTO store_user (' . $columns . ') VALUES (' . $placeholders . ')',
                    array_values($fields)
                );
            }

            $think->query('DELETE FROM store_role_user WHERE user_id = ?', [$id]);

            if ($roleId > 0) {
                $think->query(
                    'INSERT INTO store_role_user (user_id, role_id, create_time, update_time) VALUES (?, ?, ?, ?)',
                    [$id, $roleId, time(), time()]
                );
            }
        } catch (Throwable $e) {
            $data = ['error' => '保存账号失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        return ['ok' => true, 'id' => $id, 'message' => $isUpdate ? '账号已保存' : '账号已创建'];
    }

    public function delete(int $id): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        if ($id <= 0) {
            return Response::json(['error' => '账号 ID 无效'], 422);
        }

        if ($id === 1) {
            return Response::json(['error' => '内置管理员账号不可删除'], 422);
        }

        $think = db();

        try {
            $affected = (int) $think->query(
                'UPDATE store_user SET delete_time = ?, update_time = ? WHERE id = ? AND delete_time = 0',
                [time(), time(), $id]
            );

            if ($affected > 0) {
                $think->query('DELETE FROM store_role_user WHERE user_id = ?', [$id]);
            }
        } catch (Throwable $e) {
            $data = ['error' => '删除账号失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        if ($affected === 0) {
            return Response::json(['error' => '账号不存在'], 404);
        }

        return ['ok' => true, 'message' => '账号已删除'];
    }
}
