<?php

declare(strict_types=1);

namespace app\controller\docs;

final class Config extends Docs
{
    public function index(): string
    {
        return $this->renderDoc('config', 'config', [
            'configFiles' => $this->configFiles(),
        ]);
    }
}
