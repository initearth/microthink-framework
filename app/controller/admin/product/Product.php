<?php

declare(strict_types=1);

namespace app\controller\admin\product;

use app\controller\Controller;
use microthink\Request;
use microthink\Response;
use Throwable;

final class Product extends Controller
{
    public function index(): string|Response
    {
        $admin = $this->requireAdmin(true);

        if ($admin instanceof Response) {
            return $admin;
        }

        $think = db();
        $site = (array) ($think->query('SELECT site_name FROM website WHERE id = 1')[0] ?? []);
        $categories = (array) $think->query('SELECT id, name FROM product_category ORDER BY sort ASC, id ASC');

        return $this->render('admin/product/product/index', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'categories' => $categories,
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
        $categories = (array) $think->query('SELECT id, name FROM product_category ORDER BY sort ASC, id ASC');
        $id = max(0, (int) $request->input('id', 0));
        $product = [];

        if ($id > 0) {
            $product = (array) ($think->query('SELECT * FROM product WHERE id = ?', [$id])[0] ?? []);
        }

        return $this->render('admin/product/product/create', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'categories' => $categories,
            'product' => $product,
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
        $cid = (int) $request->input('cid', 0);
        $status = $request->input('status', '');

        $where = [];
        $bindings = [];

        if ($cid > 0) {
            $where[] = 'p.cid = ?';
            $bindings[] = $cid;
        }

        if ($status === '0' || $status === '1' || $status === 0 || $status === 1) {
            $where[] = 'p.status = ?';
            $bindings[] = (int) $status;
        }

        if ($keyword !== '') {
            $where[] = '(p.name LIKE ? OR p.subtitle LIKE ? OR p.description LIKE ?)';
            $like = '%' . $keyword . '%';
            $bindings = array_merge($bindings, [$like, $like, $like]);
        }

        $condition = $where !== [] ? ' WHERE ' . implode(' AND ', $where) : '';

        $total = (int) ($think->query('SELECT COUNT(*) AS total FROM product p' . $condition, $bindings)[0]['total'] ?? 0);

        $rows = (array) $think->query(
            'SELECT p.id, p.cid, p.name, p.subtitle, p.price, p.market_price, p.stock, p.sales,'
            . ' p.unit, p.image, p.status, p.sort, p.create_time, p.update_time, c.name AS category_name'
            . ' FROM product p LEFT JOIN product_category c ON c.id = p.cid'
            . $condition . ' ORDER BY p.sort ASC, p.id DESC LIMIT ? OFFSET ?',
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
        $cid = (int) $request->input('cid', 1);
        $name = trim((string) $request->input('name', ''));
        $subtitle = trim((string) $request->input('subtitle', ''));
        $description = trim((string) $request->input('description', ''));
        $price = round((float) $request->input('price', 0), 2);
        $marketPrice = round((float) $request->input('market_price', 0), 2);
        $stock = (int) $request->input('stock', 0);
        $sales = (int) $request->input('sales', 0);
        $unit = trim((string) $request->input('unit', ''));
        $image = trim((string) $request->input('image', ''));
        $status = (int) $request->input('status', 1);
        $sort = (int) $request->input('sort', 0);

        if ($name === '' || mb_strlen($name) > 200) {
            return Response::json(['error' => '商品名称不能为空且不能超过 200 个字符'], 422);
        }

        foreach (['副标题' => $subtitle, '描述' => $description, '单位' => $unit, '主图地址' => $image] as $label => $value) {
            $max = $label === '描述' ? 5000 : 255;
            if (mb_strlen($value) > $max) {
                return Response::json(['error' => $label . ' 不能超过 ' . $max . ' 个字符'], 422);
            }
        }

        if ($price < 0 || $price > 99999999.99 || $marketPrice < 0 || $marketPrice > 99999999.99) {
            return Response::json(['error' => '价格无效'], 422);
        }

        if ($stock < 0 || $sales < 0) {
            return Response::json(['error' => '库存与销量不能为负数'], 422);
        }

        if (!in_array($status, [0, 1], true)) {
            return Response::json(['error' => '上架状态无效'], 422);
        }

        $think = db();

        $category = (array) ($think->query('SELECT id FROM product_category WHERE id = ?', [$cid])[0] ?? []);

        if ($category === []) {
            return Response::json(['error' => '请选择有效的商品分类'], 422);
        }

        try {
            $fields = [
                'cid' => $cid,
                'name' => $name,
                'subtitle' => $subtitle,
                'description' => $description,
                'price' => $price,
                'market_price' => $marketPrice,
                'stock' => $stock,
                'sales' => $sales,
                'unit' => $unit,
                'image' => $image,
                'status' => $status,
                'sort' => $sort,
                'update_time' => time(),
            ];

            if ($isUpdate) {
                $current = (array) $think->query('SELECT id FROM product WHERE id = ?', [$id]);

                if ($current === []) {
                    return Response::json(['error' => '商品不存在'], 404);
                }

                $set = implode(', ', array_map(static fn (string $column): string => $column . ' = ?', array_keys($fields)));
                $think->query('UPDATE product SET ' . $set . ' WHERE id = ?', array_merge(array_values($fields), [$id]));
            } else {
                $fields['create_time'] = time();
                $columns = implode(', ', array_keys($fields));
                $placeholders = implode(', ', array_fill(0, count($fields), '?'));
                $id = (int) $think->query(
                    'INSERT INTO product (' . $columns . ') VALUES (' . $placeholders . ')',
                    array_values($fields)
                );
            }
        } catch (Throwable $e) {
            $data = ['error' => '保存商品失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        return ['ok' => true, 'id' => $id, 'message' => $isUpdate ? '商品已保存' : '商品已创建'];
    }

    public function delete(int $id): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        if ($id <= 0) {
            return Response::json(['error' => '商品 ID 无效'], 422);
        }

        try {
            $affected = (int) db()->query('DELETE FROM product WHERE id = ?', [$id]);
        } catch (Throwable $e) {
            $data = ['error' => '删除商品失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        if ($affected === 0) {
            return Response::json(['error' => '商品不存在'], 404);
        }

        return ['ok' => true, 'message' => '商品已删除'];
    }
}
