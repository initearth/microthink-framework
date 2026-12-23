<?php

declare(strict_types=1);

namespace app\controller\docs;

final class Template extends Docs
{
    public function index(): string
    {
        $feedbacks = (array) db()->query(
            'SELECT id, title, name, saytime FROM feedback ORDER BY id DESC LIMIT 20'
        );

        return $this->renderDoc('template', 'template', [
            'think' => db(),
            'feedbacks' => $feedbacks,
        ]);
    }
}
