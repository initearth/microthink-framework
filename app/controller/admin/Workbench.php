<?php

declare(strict_types=1);

namespace app\controller\admin;

use app\controller\Controller;
use microthink\Response;

final class Workbench extends Controller
{
    public function index(): string|Response
    {
        $admin = $this->requireAdmin(true);

        if ($admin instanceof Response) {
            return $admin;
        }

        $think = db();

        $site = (array) ($think->query('SELECT site_name FROM website WHERE id = 1')[0] ?? []);

        $stats = [
            'users' => (int) ($think->query('SELECT COUNT(*) AS total FROM store_user WHERE delete_time = 0')[0]['total'] ?? 0),
            'categories' => (int) ($think->query('SELECT COUNT(*) AS total FROM feedback_category')[0]['total'] ?? 0),
            'feedbacks' => (int) ($think->query('SELECT COUNT(*) AS total FROM feedback')[0]['total'] ?? 0),
            'unread' => (int) ($think->query('SELECT COUNT(*) AS total FROM feedback WHERE haveread = 0')[0]['total'] ?? 0),
        ];

        $recent = (array) $think->query(
            'SELECT f.id, f.title, f.saytime, f.haveread, c.bname'
            . ' FROM feedback f LEFT JOIN feedback_category c ON c.bid = f.bid'
            . ' ORDER BY f.id DESC LIMIT 5'
        );

        foreach ($recent as &$row) {
            $row['saytime_text'] = date('Y-m-d H:i', (int) $row['saytime']);
            $row['status_text'] = (int) $row['haveread'] === 1 ? '已读' : '未读';
            $row['status_class'] = (int) $row['haveread'] === 1 ? 'layui-bg-green' : 'layui-bg-orange';
        }
        unset($row);

        return $this->render('admin/workbench/index', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'adminName' => (string) ((string) $admin['nickname'] !== '' ? $admin['nickname'] : $admin['mobile']),
            'stats' => $stats,
            'recent' => $recent,
        ]);
    }
}
