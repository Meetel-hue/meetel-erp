<?php

namespace App\Core;

use App\Middlewares\AuthMiddleware;
use App\Middlewares\RoleMiddleware;

class Middleware
{
    public static function run(string $name): void
    {
        if ($name === 'auth') {
            (new AuthMiddleware())->handle();
            return;
        }

        if (str_starts_with($name, 'role:')) {
            $roles = explode(',', substr($name, 5));
            (new RoleMiddleware())->handle($roles);
        }
    }
}
