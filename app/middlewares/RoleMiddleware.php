<?php

namespace App\Middlewares;

use App\Core\Auth;

class RoleMiddleware
{
    public function handle(array $allowedRoles): void
    {
        $role = Auth::role();
        if (!$role || !in_array($role, $allowedRoles, true)) {
            http_response_code(403);
            require __DIR__ . '/../views/errors/403.php';
            exit;
        }
    }
}
