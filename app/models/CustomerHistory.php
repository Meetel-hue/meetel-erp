<?php

namespace App\Models;

use App\Core\Model;

class CustomerHistory extends Model
{
    protected static string $table = 'customer_history';

    public static function log(int $customerId, string $eventType, string $description, ?int $createdBy = null): int
    {
        return static::insert([
            'customer_id' => $customerId,
            'event_type'  => $eventType,
            'description' => $description,
            'created_by'  => $createdBy,
        ]);
    }

    public static function forCustomer(int $customerId): array
    {
        return static::raw(
            'SELECT h.*, u.name AS created_by_name FROM customer_history h
             LEFT JOIN users u ON u.id = h.created_by
             WHERE h.customer_id = ? ORDER BY h.created_at DESC',
            [$customerId]
        );
    }
}
