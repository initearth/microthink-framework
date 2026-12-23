<?php

declare(strict_types=1);

namespace app\controller\docs;

final class Index extends Docs
{
    public function index(): string
    {
        return $this->renderDoc('overview', 'overview', [
            'routeCount' => count($this->routes()),
            'configCount' => count($this->configFiles()),
            'tableCount' => count($this->tables()),
        ]);
    }
}
