<?php

declare(strict_types=1);

namespace app\controller\docs;

final class Route extends Docs
{
    public function index(): string
    {
        return $this->renderDoc('route', 'route', [
            'routes' => $this->routes(),
        ]);
    }
}
