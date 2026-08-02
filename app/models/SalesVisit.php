<?php

namespace App\Models;

use App\Core\Model;

class SalesVisit extends Model
{
    protected static string $table = 'sales_visits';

    public static function today(?int $executiveId = null): array
    {
        $sql = 'SELECT v.*, c.customer_name, c.company_name, c.address, c.city
                FROM sales_visits v JOIN customers c ON c.id = v.customer_id
                WHERE v.visit_date = CURDATE()';
        $params = [];
        if ($executiveId) {
            $sql .= ' AND v.sales_executive_id = ?';
            $params[] = $executiveId;
        }
        $sql .= ' ORDER BY v.created_at DESC';
        return static::raw($sql, $params);
    }

    public static function forCustomer(int $customerId): array
    {
        return static::raw(
            'SELECT v.*, u.name AS executive_name FROM sales_visits v
             JOIN users u ON u.id = v.sales_executive_id
             WHERE v.customer_id = ? ORDER BY v.visit_date DESC',
            [$customerId]
        );
    }

    public static function countToday(?int $executiveId = null): int
    {
        $sql = 'SELECT COUNT(*) c FROM sales_visits WHERE visit_date = CURDATE()';
        $params = [];
        if ($executiveId) {
            $sql .= ' AND sales_executive_id = ?';
            $params[] = $executiveId;
        }
        $stmt = static::query()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetch()['c'];
    }
}
