<?php

declare(strict_types=1);

namespace app\controller\admin;

use app\controller\Controller;
use microthink\Response;

final class Home extends Controller
{
    public function index(): string|Response
    {
        $admin = $this->requireAdmin();

        if ($admin instanceof Response) {
            return $admin;
        }

        return $this->render('admin/index');
    }
}
