<?php

namespace App\Models;

use App\Core\Model;

class Followup extends Model
{
    protected static string $table = 'followups';

    public static function dueToday(?int $assignedTo = null): array
    {
        $sql = "SELECT f.*, c.customer_name, c.company_name, c.mobile, c.status AS customer_status
                FROM followups f JOIN customers c ON c.id = f.customer_id
                WHERE f.status = 'pending' AND f.followup_date <= CURDATE()";
        $params = [];
        if ($assignedTo) {
            $sql .= ' AND f.assigned_to = ?';
            $params[] = $assignedTo;
        }
        $sql .= ' ORDER BY f.followup_date ASC';
        return static::raw($sql, $params);
    }

    public static function forCustomer(int $customerId): array
    {
        return static::raw(
            'SELECT f.*, u.name AS assigned_to_name FROM followups f
             LEFT JOIN users u ON u.id = f.assigned_to
             WHERE f.customer_id = ? ORDER BY f.followup_date DESC',
            [$customerId]
        );
    }

    public static function countDueToday(?int $assignedTo = null): int
    {
        $sql = "SELECT COUNT(*) c FROM followups WHERE status = 'pending' AND followup_date <= CURDATE()";
        $params = [];
        if ($assignedTo) {
            $sql .= ' AND assigned_to = ?';
            $params[] = $assignedTo;
        }
        $stmt = static::query()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetch()['c'];
    }
}
