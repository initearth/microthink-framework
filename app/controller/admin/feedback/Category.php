<?php

declare(strict_types=1);

namespace app\controller\admin\feedback;

use app\controller\Controller;
use microthink\Request;
use microthink\Response;
use Throwable;

final class Category extends Controller
{
    public function index(): string|Response
    {
        $admin = $this->requireAdmin(true);

        if ($admin instanceof Response) {
            return $admin;
        }

        $think = db();
        $site = (array) ($think->query('SELECT site_name FROM website WHERE id = 1')[0] ?? []);

        return $this->render('admin/feedback/category/index', [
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
        $bid = max(0, (int) $request->input('bid', 0));
        $category = [];

        if ($bid > 0) {
            $category = (array) ($think->query('SELECT * FROM feedback_category WHERE bid = ?', [$bid])[0] ?? []);
        }

        return $this->render('admin/feedback/category/create', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'category' => $category,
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
            $where = ' WHERE bname LIKE ? OR bzs LIKE ?';
            $like = '%' . $keyword . '%';
            $bindings = [$like, $like];
        }

        $total = (int) ($think->query('SELECT COUNT(*) AS total FROM feedback_category' . $where, $bindings)[0]['total'] ?? 0);

        $rows = (array) $think->query(
            'SELECT bid, bname, bzs, enter, mustenter, groupid, usernames, create_time, update_time'
            . ' FROM feedback_category' . $where . ' ORDER BY bid ASC LIMIT ? OFFSET ?',
            array_merge($bindings, [$limit, ($page - 1) * $limit])
        );

        foreach ($rows as &$row) {
            $row['feedback_count'] = (int) ($think->query(
                'SELECT COUNT(*) AS total FROM feedback WHERE bid = ?',
                [(int) $row['bid']]
            )[0]['total'] ?? 0);
        }
        unset($row);

        return ['code' => 0, 'msg' => '', 'count' => $total, 'data' => $rows];
    }

    public function save(Request $request): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        $bid = (int) $request->input('bid', 0);
        $isUpdate = $bid > 0;
        $bname = trim((string) $request->input('bname', ''));
        $bzs = trim((string) $request->input('bzs', ''));
        $enter = trim((string) $request->input('enter', ''));
        $mustenter = trim((string) $request->input('mustenter', ''));
        $groupid = (int) $request->input('groupid', 0);
        $usernames = trim((string) $request->input('usernames', ''));

        if ($bname === '' || mb_strlen($bname) > 60) {
            return Response::json(['error' => '分类名称不能为空且不能超过 60 个字符'], 422);
        }

        foreach (['注释' => $bzs, '提交项' => $enter, '必填项' => $mustenter, '管理员' => $usernames] as $label => $value) {
            if (mb_strlen($value) > 255) {
                return Response::json(['error' => $label . ' 不能超过 255 个字符'], 422);
            }
        }

        if ($groupid < 0 || $groupid > 1000000) {
            return Response::json(['error' => '提交限制会员组 ID 无效'], 422);
        }

        $think = db();

        try {
            $fields = [
                'bname' => $bname,
                'bzs' => $bzs,
                'enter' => $enter,
                'mustenter' => $mustenter,
                'groupid' => $groupid,
                'usernames' => $usernames,
                'update_time' => time(),
            ];

            if ($isUpdate) {
                $current = (array) $think->query('SELECT bid FROM feedback_category WHERE bid = ?', [$bid]);

                if ($current === []) {
                    return Response::json(['error' => '分类不存在'], 404);
                }

                $set = implode(', ', array_map(static fn (string $column): string => $column . ' = ?', array_keys($fields)));
                $think->query('UPDATE feedback_category SET ' . $set . ' WHERE bid = ?', array_merge(array_values($fields), [$bid]));
            } else {
                $fields['create_time'] = time();
                $columns = implode(', ', array_keys($fields));
                $placeholders = implode(', ', array_fill(0, count($fields), '?'));
                $bid = (int) $think->query(
                    'INSERT INTO feedback_category (' . $columns . ') VALUES (' . $placeholders . ')',
                    array_values($fields)
                );
            }
        } catch (Throwable $e) {
            $data = ['error' => '保存分类失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        return ['ok' => true, 'id' => $bid, 'message' => $isUpdate ? '分类已保存' : '分类已创建'];
    }

    public function delete(int $bid): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        if ($bid <= 0) {
            return Response::json(['error' => '分类 ID 无效'], 422);
        }

        $think = db();

        $used = (int) ($think->query('SELECT COUNT(*) AS total FROM feedback WHERE bid = ?', [$bid])[0]['total'] ?? 0);

        if ($used > 0) {
            return Response::json(['error' => '该分类下存在 ' . $used . ' 条反馈，无法删除'], 422);
        }

        try {
            $affected = (int) $think->query('DELETE FROM feedback_category WHERE bid = ?', [$bid]);
        } catch (Throwable $e) {
            $data = ['error' => '删除分类失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        if ($affected === 0) {
            return Response::json(['error' => '分类不存在'], 404);
        }

        return ['ok' => true, 'message' => '分类已删除'];
    }
}
