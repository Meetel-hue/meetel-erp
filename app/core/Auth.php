<?php

namespace App\Core;

class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        if (!isset($_SESSION['user_cache'])) {
            $stmt = Database::connection()->prepare(
                'SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ?'
            );
            $stmt->execute([$_SESSION['user_id']]);
            $_SESSION['user_cache'] = $stmt->fetch() ?: null;
        }
        return $_SESSION['user_cache'];
    }

    public static function role(): ?string
    {
        return self::user()['role_name'] ?? null;
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_cache'] = null;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }
}
