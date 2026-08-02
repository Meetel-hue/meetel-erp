<?php

namespace App\Models;

use App\Core\Model;

/**
 * Append-only CRM Executive assignment history for a customer.
 * The latest row (is_current = 1) is the active assignment; every prior row
 * is kept forever for audit/performance tracking. Never update or delete a
 * row here except to flip is_current to 0 via reassign().
 */
class CrmAssignment extends Model
{
    protected static string $table = 'crm_assignment';

    public static function currentFor(int $customerId): ?array
    {
        return static::rawOne(
            'SELECT ca.*, pe.name AS primary_name, se.name AS secondary_name, ba.name AS backup_name
             FROM crm_assignment ca
             LEFT JOIN users pe ON pe.id = ca.primary_executive_id
             LEFT JOIN users se ON se.id = ca.secondary_executive_id
             LEFT JOIN users ba ON ba.id = ca.backup_executive_id
             WHERE ca.customer_id = ? AND ca.is_current = 1 LIMIT 1',
            [$customerId]
        );
    }

    /** Supersede the current assignment (if any) and insert a new one. */
    public static function reassign(int $customerId, array $data): int
    {
        $stmt = static::query()->prepare('UPDATE crm_assignment SET is_current = 0 WHERE customer_id = ? AND is_current = 1');
        $stmt->execute([$customerId]);

        return static::insert(array_merge(['customer_id' => $customerId, 'is_current' => 1], $data));
    }

    public static function historyFor(int $customerId): array
    {
        return static::raw(
            'SELECT ca.*, pe.name AS primary_name, se.name AS secondary_name, ba.name AS backup_name, ab.name AS assigned_by_name
             FROM crm_assignment ca
             LEFT JOIN users pe ON pe.id = ca.primary_executive_id
             LEFT JOIN users se ON se.id = ca.secondary_executive_id
             LEFT JOIN users ba ON ba.id = ca.backup_executive_id
             LEFT JOIN users ab ON ab.id = ca.assigned_by
             WHERE ca.customer_id = ? ORDER BY ca.assigned_at DESC',
            [$customerId]
        );
    }

    public static function loadCounts(): array
    {
        return static::raw(
            'SELECT primary_executive_id, COUNT(*) c FROM crm_assignment
             WHERE is_current = 1 AND primary_executive_id IS NOT NULL
             GROUP BY primary_executive_id'
        );
    }
}
