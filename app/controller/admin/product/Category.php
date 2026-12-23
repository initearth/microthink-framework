<?php

declare(strict_types=1);

namespace app\controller\admin\product;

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

        $site = (array) (db()->query('SELECT site_name FROM website WHERE id = 1')[0] ?? []);

        return $this->render('admin/product/category/index', [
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
        $id = max(0, (int) $request->input('id', 0));
        $category = [];

        if ($id > 0) {
            $category = (array) ($think->query('SELECT * FROM product_category WHERE id = ?', [$id])[0] ?? []);
        }

        return $this->render('admin/product/category/create', [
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
            $where = ' WHERE name LIKE ? OR description LIKE ?';
            $like = '%' . $keyword . '%';
            $bindings = [$like, $like];
        }

        $total = (int) ($think->query('SELECT COUNT(*) AS total FROM product_category' . $where, $bindings)[0]['total'] ?? 0);

        $rows = (array) $think->query(
            'SELECT id, name, description, sort, status, create_time, update_time'
            . ' FROM product_category' . $where . ' ORDER BY sort ASC, id ASC LIMIT ? OFFSET ?',
            array_merge($bindings, [$limit, ($page - 1) * $limit])
        );

        foreach ($rows as &$row) {
            $row['product_count'] = (int) ($think->query(
                'SELECT COUNT(*) AS total FROM product WHERE cid = ?',
                [(int) $row['id']]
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

        $id = (int) $request->input('id', 0);
        $isUpdate = $id > 0;
        $name = trim((string) $request->input('name', ''));
        $description = trim((string) $request->input('description', ''));
        $sort = (int) $request->input('sort', 0);
        $status = (int) $request->input('status', 1);

        if ($name === '' || mb_strlen($name) > 100) {
            return Response::json(['error' => '分类名称不能为空且不能超过 100 个字符'], 422);
        }

        if (mb_strlen($description) > 500) {
            return Response::json(['error' => '分类描述不能超过 500 个字符'], 422);
        }

        if (!in_array($status, [0, 1], true)) {
            return Response::json(['error' => '状态无效'], 422);
        }

        $think = db();

        try {
            $fields = [
                'name' => $name,
                'description' => $description,
                'sort' => $sort,
                'status' => $status,
                'update_time' => time(),
            ];

            if ($isUpdate) {
                $current = (array) $think->query('SELECT id FROM product_category WHERE id = ?', [$id]);

                if ($current === []) {
                    return Response::json(['error' => '商品分类不存在'], 404);
                }

                $set = implode(', ', array_map(static fn (string $column): string => $column . ' = ?', array_keys($fields)));
                $think->query('UPDATE product_category SET ' . $set . ' WHERE id = ?', array_merge(array_values($fields), [$id]));
            } else {
                $fields['create_time'] = time();
                $columns = implode(', ', array_keys($fields));
                $placeholders = implode(', ', array_fill(0, count($fields), '?'));
                $id = (int) $think->query(
                    'INSERT INTO product_category (' . $columns . ') VALUES (' . $placeholders . ')',
                    array_values($fields)
                );
            }
        } catch (Throwable $e) {
            $data = ['error' => '保存商品分类失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        return ['ok' => true, 'id' => $id, 'message' => $isUpdate ? '分类已保存' : '分类已创建'];
    }

    public function delete(int $id): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        if ($id <= 0) {
            return Response::json(['error' => '分类 ID 无效'], 422);
        }

        $think = db();
        $used = (int) ($think->query('SELECT COUNT(*) AS total FROM product WHERE cid = ?', [$id])[0]['total'] ?? 0);

        if ($used > 0) {
            return Response::json(['error' => '该分类下存在 ' . $used . ' 件商品，无法删除'], 422);
        }

        try {
            $affected = (int) $think->query('DELETE FROM product_category WHERE id = ?', [$id]);
        } catch (Throwable $e) {
            $data = ['error' => '删除商品分类失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        if ($affected === 0) {
            return Response::json(['error' => '商品分类不存在'], 404);
        }

        return ['ok' => true, 'message' => '分类已删除'];
    }
}
