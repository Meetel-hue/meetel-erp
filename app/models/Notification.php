<?php

namespace App\Models;

use App\Core\Model;

class Notification extends Model
{
    protected static string $table = 'notifications';

    public static function notify(int $userId, string $title, ?string $message, string $type = 'info', ?string $link = null): int
    {
        return static::insert([
            'user_id' => $userId,
            'title'   => $title,
            'message' => $message,
            'type'    => $type,
            'link'    => $link,
        ]);
    }

    public static function forUser(int $userId, int $limit = 10): array
    {
        return static::raw(
            'SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ' . (int) $limit,
            [$userId]
        );
    }

    public static function unreadCount(int $userId): int
    {
        return static::count(['user_id' => $userId, 'is_read' => 0]);
    }
}
