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
            'SELECT site_name FROM website WHERE id = 1'
        )[0] ?? []);

        $categories = (array) $think->query(
            'SELECT bid, bname FROM feedback_category ORDER BY bid ASC'
        );

        return $this->view->render('home/index', [
            'siteName' => (string) ($site['site_name'] ?? 'microthink-framework'),
            'categories' => $categories,
        ]);
    }
}
