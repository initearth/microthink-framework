<?php

declare(strict_types=1);

namespace app\controller;

use app\BaseController;
use microthink\Response;

class Controller extends BaseController
{
    protected function adminUser(): ?array
    {
        return admin_user();
    }

    protected function isAdmin(): bool
    {
        return $this->adminUser() !== null;
    }

    protected function requireAdmin(bool $redirect = false): array|Response
    {
        $admin = $this->adminUser();

        if ($admin === null) {
            return $redirect
                ? Response::redirect('/admin/login')
                : Response::json(['error' => '未登录'], 401);
        }

        return $admin;
    }
}
