<?php

declare(strict_types=1);

namespace app\controller;

use microthink\View;

final class Index
{
    public function __construct(private View $view)
    {
    }

    public function index(): string
    {
        $think = db();

        $site = (array) ($think->query(
            'SELECT site_name, site_intro FROM setting WHERE id = 1'
        )[0] ?? []);

        $feedbacks = (array) $think->query(
            'SELECT f.id, f.bid, f.title, f.saytext, f.name, f.saytime, f.haveread, c.bname AS category_name
             FROM feedback f
             LEFT JOIN category c ON c.bid = f.bid
             ORDER BY f.id DESC
             LIMIT 10'
        );

        $categories = (array) $think->query(
            'SELECT bid, bname, bzs FROM category ORDER BY bid ASC LIMIT 12'
        );

        $stats = [
            'feedbacks' => (int) ($think->query(
                'SELECT COUNT(*) AS total FROM feedback'
            )[0]['total'] ?? 0),
            'unread' => (int) ($think->query(
                'SELECT COUNT(*) AS total FROM feedback WHERE haveread = 0'
            )[0]['total'] ?? 0),
            'categories' => count($categories),
            'users' => (int) ($think->query(
                'SELECT COUNT(*) AS total FROM user'
            )[0]['total'] ?? 0),
        ];

        return $this->view->render('home/index', [
            'site' => $site,
            'feedbacks' => $feedbacks,
            'categories' => $categories,
            'stats' => $stats,
        ]);
    }

    public function page(): string
    {
        $think = db();

        $feedbacks = (array) $think->query(
            'SELECT id, title, name, saytime FROM feedback ORDER BY id DESC LIMIT 20'
        );

        return $this->view->render('index', [
            'feedbacks' => $feedbacks,
        ]);
    }
}
