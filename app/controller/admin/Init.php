<?php

declare(strict_types=1);

namespace app\controller\admin;

use app\controller\Controller;
use microthink\Response;

final class Init extends Controller
{
    public function index(): array|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        return config('init');
    }
}
