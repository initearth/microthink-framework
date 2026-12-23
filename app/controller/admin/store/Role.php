<?php

declare(strict_types=1);

namespace app\controller\admin\store;

use app\controller\Controller;
use microthink\Request;
use microthink\Response;
use Throwable;

final class Role extends Controller
{
    public function index(): string|Response
    {
        $admin = $this->requireAdmin(true);

        if ($admin instanceof Response) {
            return $admin;
        }

        $site = (array) (db()->query('SELECT site_name FROM website WHERE id = 1')[0] ?? []);

        return $this->render('admin/store/role/index', [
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
        $allRoles = (array) $think->query('SELECT id, title FROM store_role ORDER BY sort ASC, id ASC');
        $allRules = (array) $think->query(
            'SELECT id, pid, title, name, type, is_menu FROM store_rule ORDER BY sort ASC, id ASC'
        );
        $rules = $this->flattenRules($allRules);

        $id = max(0, (int) $request->input('id', 0));
        $role = [];
        $selectedRules = [];

        if ($id > 0) {
            $role = (array) ($think->query('SELECT * FROM store_role WHERE id = ?', [$id])[0] ?? []);
            $selectedRules = array_map(
                static fn (array $row): int => (int) $row['rule_id'],
                (array) $think->query('SELECT rule_id FROM store_role_rule WHERE role_id = ?', [$id])
            );
        }

        return $this->render('admin/store/role/create', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'parentRoles' => $allRoles,
            'rules' => $rules,
            'role' => $role,
            'selectedRules' => $selectedRules,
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
        $status = $request->input('status', '');

        $where = [];
        $bindings = [];

        if ($status === '0' || $status === '1' || $status === 0 || $status === 1) {
            $where[] = 'r.status = ?';
            $bindings[] = (int) $status;
        }

        if ($keyword !== '') {
            $where[] = '(r.title LIKE ? OR r.intro LIKE ?)';
            $like = '%' . $keyword . '%';
            $bindings = array_merge($bindings, [$like, $like]);
        }

        $condition = $where !== [] ? ' WHERE ' . implode(' AND ', $where) : '';

        $total = (int) ($think->query('SELECT COUNT(*) AS total FROM store_role r' . $condition, $bindings)[0]['total'] ?? 0);

        $rows = (array) $think->query(
            'SELECT r.id, r.site_id, r.pid, r.title, r.sort, r.status, r.intro, r.is_last, r.is_system,'
            . ' r.create_time, r.update_time, p.title AS parent_title,'
            . ' (SELECT COUNT(*) FROM store_user u WHERE u.role_id = r.id AND u.delete_time = 0) AS user_count,'
            . ' (SELECT COUNT(*) FROM store_role_rule rr WHERE rr.role_id = r.id) AS rule_count'
            . ' FROM store_role r LEFT JOIN store_role p ON p.id = r.pid'
            . $condition . ' ORDER BY r.sort ASC, r.id ASC LIMIT ? OFFSET ?',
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
        $pid = (int) $request->input('pid', 0);
        $title = trim((string) $request->input('title', ''));
        $sort = (int) $request->input('sort', 0);
        $status = (int) $request->input('status', 1);
        $intro = trim((string) $request->input('intro', ''));
        $isLast = (int) $request->input('is_last', 0);
        $isSystem = (int) $request->input('is_system', 0);
        $ruleIds = $request->input('rule_ids', []);

        if ($title === '' || mb_strlen($title) > 32) {
            return Response::json(['error' => '角色标题不能为空且不能超过 32 个字符'], 422);
        }

        if (mb_strlen($intro) > 255) {
            return Response::json(['error' => '备注不能超过 255 个字符'], 422);
        }

        if (!in_array($status, [0, 1], true) || !in_array($isLast, [0, 1], true) || !in_array($isSystem, [0, 1], true)) {
            return Response::json(['error' => '状态值无效'], 422);
        }

        $ruleIds = is_string($ruleIds) ? explode(',', $ruleIds) : (is_array($ruleIds) ? $ruleIds : []);
        $ruleIds = array_values(array_unique(array_filter(array_map('intval', $ruleIds), static fn (int $v): bool => $v > 0)));

        $think = db();

        if ($pid === $id && $isUpdate) {
            return Response::json(['error' => '父角色不能为自身'], 422);
        }

        if ($pid > 0 && ($think->query('SELECT id FROM store_role WHERE id = ?', [$pid])[0] ?? null) === null) {
            return Response::json(['error' => '父角色不存在'], 422);
        }

        if ($ruleIds !== []) {
            $placeholders = implode(', ', array_fill(0, count($ruleIds), '?'));
            $found = (int) ($think->query('SELECT COUNT(*) AS total FROM store_rule WHERE id IN (' . $placeholders . ')', $ruleIds)[0]['total'] ?? 0);

            if ($found !== count($ruleIds)) {
                return Response::json(['error' => '包含无效的权限规则'], 422);
            }
        }

        try {
            $fields = [
                'site_id' => $siteId,
                'pid' => $pid,
                'title' => $title,
                'sort' => $sort,
                'status' => $status,
                'intro' => $intro,
                'is_last' => $isLast,
                'is_system' => $isSystem,
                'update_time' => time(),
            ];

            if ($isUpdate) {
                $current = (array) $think->query('SELECT id FROM store_role WHERE id = ?', [$id]);

                if ($current === []) {
                    return Response::json(['error' => '角色不存在'], 404);
                }

                $set = implode(', ', array_map(static fn (string $column): string => $column . ' = ?', array_keys($fields)));
                $think->query('UPDATE store_role SET ' . $set . ' WHERE id = ?', array_merge(array_values($fields), [$id]));
            } else {
                $fields['create_time'] = time();
                $columns = implode(', ', array_keys($fields));
                $placeholders = implode(', ', array_fill(0, count($fields), '?'));
                $id = (int) $think->query(
                    'INSERT INTO store_role (' . $columns . ') VALUES (' . $placeholders . ')',
                    array_values($fields)
                );
            }

            $think->query('DELETE FROM store_role_rule WHERE role_id = ?', [$id]);

            foreach ($ruleIds as $ruleId) {
                $think->query(
                    'INSERT INTO store_role_rule (rule_id, role_id, create_time, update_time) VALUES (?, ?, ?, ?)',
                    [$ruleId, $id, time(), time()]
                );
            }
        } catch (Throwable $e) {
            $data = ['error' => '保存角色失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        return ['ok' => true, 'id' => $id, 'message' => $isUpdate ? '角色已保存' : '角色已创建'];
    }

    public function delete(int $id): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        if ($id <= 0) {
            return Response::json(['error' => '角色 ID 无效'], 422);
        }

        $think = db();
        $used = (int) ($think->query('SELECT COUNT(*) AS total FROM store_user WHERE role_id = ? AND delete_time = 0', [$id])[0]['total'] ?? 0);

        if ($used > 0) {
            return Response::json(['error' => '该角色下存在 ' . $used . ' 个账号，无法删除'], 422);
        }

        try {
            $affected = (int) $think->query('UPDATE store_role SET pid = 0 WHERE pid = ?', [$id]);
            $think->query('DELETE FROM store_role_rule WHERE role_id = ?', [$id]);
            $affected = (int) $think->query('DELETE FROM store_role WHERE id = ?', [$id]);
        } catch (Throwable $e) {
            $data = ['error' => '删除角色失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        if ($affected === 0) {
            return Response::json(['error' => '角色不存在'], 404);
        }

        return ['ok' => true, 'message' => '角色已删除'];
    }

    private function flattenRules(array $rules, int $pid = 0, int $depth = 0, array &$result = [], array &$visited = []): array
    {
        foreach ($rules as $rule) {
            $id = (int) $rule['id'];

            if ((int) $rule['pid'] !== $pid || isset($visited[$id])) {
                continue;
            }

            $visited[$id] = true;
            $rule['depth'] = $depth;
            $result[] = $rule;
            $this->flattenRules($rules, $id, $depth + 1, $result, $visited);
        }

        return $result;
    }
}
