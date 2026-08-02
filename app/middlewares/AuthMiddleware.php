<?php

namespace App\Middlewares;

use App\Core\Auth;

class AuthMiddleware
{
    public function handle(): void
    {
        if (!Auth::check()) {
            $config = require __DIR__ . '/../config/app.php';
            header('Location: ' . $config['base_url'] . '/login');
            exit;
        }
    }
}
