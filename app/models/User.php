<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected static string $table = 'users';

    public static function findByUsername(string $username): ?array
    {
        return static::rawOne(
            'SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.username = ? OR u.email = ? LIMIT 1',
            [$username, $username]
        );
    }

    public static function salesExecutives(): array
    {
        return static::raw("SELECT u.* FROM users u JOIN roles r ON r.id = u.role_id WHERE r.name = 'sales_executive' AND u.status = 'active' ORDER BY u.name");
    }

    public static function crmExecutives(): array
    {
        return static::raw("SELECT u.* FROM users u JOIN roles r ON r.id = u.role_id WHERE r.name = 'crm_executive' AND u.status = 'active' ORDER BY u.name");
    }

    public static function withRole(): array
    {
        return static::raw('SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id ORDER BY u.name');
    }
}
