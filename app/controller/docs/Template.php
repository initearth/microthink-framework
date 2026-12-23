<?php

declare(strict_types=1);

namespace app\controller\docs;

use microthink\View;

final class Template
{
    public function __construct(private View $view)
    {
    }

    public function index(): string
    {
        $think = db();

        $feedbacks = (array) $think->query(
            'SELECT id, title, name, saytime FROM feedback ORDER BY id DESC LIMIT 20'
        );

        return $this->view->render('docs/template', [
            'think' => $think,
            'feedbacks' => $feedbacks,
        ]);
    }
}
