<?php

declare(strict_types=1);

namespace app\controller\docs;

final class Database extends Docs
{
    public function index(): string
    {
        return $this->renderDoc('database', 'database', [
            'tables' => $this->tables(),
        ]);
    }
}
