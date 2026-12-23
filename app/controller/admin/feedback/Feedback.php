<?php

declare(strict_types=1);

namespace app\controller\admin\feedback;

use app\controller\Controller;
use microthink\Request;
use microthink\Response;
use Throwable;

final class Feedback extends Controller
{
    public function index(Request $request): string|Response
    {
        $admin = $this->requireAdmin(true);

        if ($admin instanceof Response) {
            return $admin;
        }

        $think = db();
        $site = (array) ($think->query('SELECT site_name FROM website WHERE id = 1')[0] ?? []);
        $categories = (array) $think->query('SELECT bid, bname FROM feedback_category ORDER BY bid ASC');
        $haveread = $request->input('haveread', null);

        return $this->render('admin/feedback/feedback/index', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'categories' => $categories,
            'haveread' => $haveread === null || $haveread === '' ? '' : (string) (int) $haveread,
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
        $bid = (int) $request->input('bid', 0);
        $haveread = $request->input('haveread', '');

        $where = [];
        $bindings = [];

        if ($bid > 0) {
            $where[] = 'f.bid = ?';
            $bindings[] = $bid;
        }

        if ($haveread === '0' || $haveread === '1' || $haveread === 0 || $haveread === 1) {
            $where[] = 'f.haveread = ?';
            $bindings[] = (int) $haveread;
        }

        if ($keyword !== '') {
            $where[] = '(f.title LIKE ? OR f.saytext LIKE ? OR f.name LIKE ? OR f.email LIKE ? OR f.mycall LIKE ?)';
            $like = '%' . $keyword . '%';
            $bindings = array_merge($bindings, [$like, $like, $like, $like, $like]);
        }

        $condition = $where !== [] ? ' WHERE ' . implode(' AND ', $where) : '';

        $total = (int) ($think->query(
            'SELECT COUNT(*) AS total FROM feedback f' . $condition,
            $bindings
        )[0]['total'] ?? 0);

        $rows = (array) $think->query(
            'SELECT f.id, f.bid, f.title, f.saytext, f.name, f.email, f.mycall, f.saytime, f.ip,'
            . ' f.haveread, f.create_time, c.bname'
            . ' FROM feedback f LEFT JOIN feedback_category c ON c.bid = f.bid'
            . $condition . ' ORDER BY f.id DESC LIMIT ? OFFSET ?',
            array_merge($bindings, [$limit, ($page - 1) * $limit])
        );

        return ['code' => 0, 'msg' => '', 'count' => $total, 'data' => $rows];
    }

    public function detail(int $id): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        if ($id <= 0) {
            return Response::json(['error' => '反馈 ID 无效'], 422);
        }

        $row = (array) ($this->db()->query(
            'SELECT f.*, c.bname FROM feedback f LEFT JOIN feedback_category c ON c.bid = f.bid WHERE f.id = ?',
            [$id]
        )[0] ?? []);

        if ($row === []) {
            return Response::json(['error' => '反馈不存在'], 404);
        }

        return $row;
    }

    public function read(int $id, Request $request): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        if ($id <= 0) {
            return Response::json(['error' => '反馈 ID 无效'], 422);
        }

        $haveread = (int) $request->input('haveread', 1);

        if (!in_array($haveread, [0, 1], true)) {
            return Response::json(['error' => '阅读状态无效'], 422);
        }

        try {
            $affected = (int) $this->db()->query(
                'UPDATE feedback SET haveread = ?, update_time = ? WHERE id = ?',
                [$haveread, time(), $id]
            );
        } catch (Throwable $e) {
            $data = ['error' => '更新反馈状态失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        if ($affected === 0) {
            return Response::json(['error' => '反馈不存在'], 404);
        }

        return ['ok' => true, 'id' => $id, 'haveread' => $haveread, 'message' => $haveread === 1 ? '已标为已读' : '已标为未读'];
    }

    public function delete(int $id): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        if ($id <= 0) {
            return Response::json(['error' => '反馈 ID 无效'], 422);
        }

        try {
            $affected = (int) $this->db()->query('DELETE FROM feedback WHERE id = ?', [$id]);
        } catch (Throwable $e) {
            $data = ['error' => '删除反馈失败'];

            if (config('app.debug', false)) {
                $data['message'] = $e->getMessage();
            }

            return Response::json($data, 500);
        }

        if ($affected === 0) {
            return Response::json(['error' => '反馈不存在'], 404);
        }

        return ['ok' => true, 'message' => '反馈已删除'];
    }
}
