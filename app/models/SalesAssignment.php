<?php

namespace App\Models;

use App\Core\Model;

/**
 * Append-only Sales Executive assignment history for a customer.
 * The latest row (is_current = 1) is the active assignment; every prior row
 * is kept forever for audit/performance tracking. Never update or delete a
 * row here except to flip is_current to 0 via reassign().
 */
class SalesAssignment extends Model
{
    protected static string $table = 'sales_assignment';

    public static function currentFor(int $customerId): ?array
    {
        return static::rawOne(
            'SELECT sa.*, pe.name AS primary_name, se.name AS secondary_name, su.name AS support_name
             FROM sales_assignment sa
             LEFT JOIN users pe ON pe.id = sa.primary_executive_id
             LEFT JOIN users se ON se.id = sa.secondary_executive_id
             LEFT JOIN users su ON su.id = sa.support_executive_id
             WHERE sa.customer_id = ? AND sa.is_current = 1 LIMIT 1',
            [$customerId]
        );
    }

    /** Supersede the current assignment (if any) and insert a new one. */
    public static function reassign(int $customerId, array $data): int
    {
        $stmt = static::query()->prepare('UPDATE sales_assignment SET is_current = 0 WHERE customer_id = ? AND is_current = 1');
        $stmt->execute([$customerId]);

        return static::insert(array_merge(['customer_id' => $customerId, 'is_current' => 1], $data));
    }

    public static function historyFor(int $customerId): array
    {
        return static::raw(
            'SELECT sa.*, pe.name AS primary_name, se.name AS secondary_name, su.name AS support_name, ab.name AS assigned_by_name
             FROM sales_assignment sa
             LEFT JOIN users pe ON pe.id = sa.primary_executive_id
             LEFT JOIN users se ON se.id = sa.secondary_executive_id
             LEFT JOIN users su ON su.id = sa.support_executive_id
             LEFT JOIN users ab ON ab.id = sa.assigned_by
             WHERE sa.customer_id = ? ORDER BY sa.assigned_at DESC',
            [$customerId]
        );
    }

    public static function loadCounts(): array
    {
        return static::raw(
            'SELECT primary_executive_id, COUNT(*) c FROM sales_assignment
             WHERE is_current = 1 AND primary_executive_id IS NOT NULL
             GROUP BY primary_executive_id'
        );
    }
}
