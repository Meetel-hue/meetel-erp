<?php

namespace App\Models;

use App\Core\Model;

class Customer extends Model
{
    protected static string $table = 'customers';

    public const STATUSES = ['assigned', 'unassigned', 'pending', 'visited', 'follow_up', 'ordered', 'difficult_client', 'dormant', 'not_ordering', 'na'];
    public const FLAGS = ['gold', 'green', 'blue', 'red'];

    /**
     * Paginated, searchable, sortable customer listing with current assignment.
     */
    public static function search(array $filters, int $page = 1, int $perPage = 20): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(c.customer_name LIKE ? OR c.company_name LIKE ? OR c.mobile LIKE ? OR c.email LIKE ?)';
            $like = '%' . $filters['q'] . '%';
            array_push($params, $like, $like, $like, $like);
        }
        if (!empty($filters['status'])) {
            $where[] = 'c.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['flag'])) {
            $where[] = 'c.flag = ?';
            $params[] = $filters['flag'];
        }
        if (!empty($filters['customer_type'])) {
            $where[] = 'c.customer_type = ?';
            $params[] = $filters['customer_type'];
        }
        if (!empty($filters['city'])) {
            $where[] = 'c.city = ?';
            $params[] = $filters['city'];
        }
        if (!empty($filters['sales_executive_id'])) {
            $where[] = 'EXISTS (SELECT 1 FROM sales_assignment sax WHERE sax.customer_id = c.id AND sax.is_current = 1
                                 AND (sax.primary_executive_id = ? OR sax.secondary_executive_id = ? OR sax.support_executive_id = ?))';
            array_push($params, $filters['sales_executive_id'], $filters['sales_executive_id'], $filters['sales_executive_id']);
        }
        if (!empty($filters['crm_executive_id'])) {
            $where[] = 'EXISTS (SELECT 1 FROM crm_assignment cax WHERE cax.customer_id = c.id AND cax.is_current = 1
                                 AND (cax.primary_executive_id = ? OR cax.secondary_executive_id = ? OR cax.backup_executive_id = ?))';
            array_push($params, $filters['crm_executive_id'], $filters['crm_executive_id'], $filters['crm_executive_id']);
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $sortable = ['customer_name', 'city', 'status', 'flag', 'created_at', 'last_order_date'];
        $sort = in_array($filters['sort'] ?? '', $sortable, true) ? $filters['sort'] : 'created_at';
        $dir = ($filters['dir'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';

        $offset = max(0, ($page - 1) * $perPage);

        $sql = "SELECT c.*, se.name AS sales_executive_name, ce.name AS crm_executive_name
                FROM customers c
                LEFT JOIN sales_assignment sa ON sa.customer_id = c.id AND sa.is_current = 1
                LEFT JOIN crm_assignment ca ON ca.customer_id = c.id AND ca.is_current = 1
                LEFT JOIN users se ON se.id = sa.primary_executive_id
                LEFT JOIN users ce ON ce.id = ca.primary_executive_id
                $whereSql
                ORDER BY c.$sort $dir
                LIMIT $perPage OFFSET $offset";

        $rows = static::raw($sql, $params);

        $countSql = "SELECT COUNT(*) c FROM customers c $whereSql";
        $stmt = static::query()->prepare($countSql);
        $stmt->execute($params);
        $total = (int) $stmt->fetch()['c'];

        return ['rows' => $rows, 'total' => $total, 'page' => $page, 'per_page' => $perPage];
    }

    /**
     * Full customer record plus its current Sales Team (primary/secondary/support)
     * and CRM Team (primary/secondary/backup).
     */
    public static function withAssignment(int $id): ?array
    {
        return static::rawOne(
            "SELECT c.*,
                    sa.primary_executive_id AS sales_executive_id, spe.name AS sales_executive_name,
                    sa.secondary_executive_id AS sales_secondary_id, sse.name AS sales_secondary_name,
                    sa.support_executive_id AS sales_support_id, ssu.name AS sales_support_name,
                    ca.primary_executive_id AS crm_executive_id, cpe.name AS crm_executive_name,
                    ca.secondary_executive_id AS crm_secondary_id, cse.name AS crm_secondary_name,
                    ca.backup_executive_id AS crm_backup_id, cba.name AS crm_backup_name
             FROM customers c
             LEFT JOIN sales_assignment sa ON sa.customer_id = c.id AND sa.is_current = 1
             LEFT JOIN crm_assignment ca ON ca.customer_id = c.id AND ca.is_current = 1
             LEFT JOIN users spe ON spe.id = sa.primary_executive_id
             LEFT JOIN users sse ON sse.id = sa.secondary_executive_id
             LEFT JOIN users ssu ON ssu.id = sa.support_executive_id
             LEFT JOIN users cpe ON cpe.id = ca.primary_executive_id
             LEFT JOIN users cse ON cse.id = ca.secondary_executive_id
             LEFT JOIN users cba ON cba.id = ca.backup_executive_id
             WHERE c.id = ?",
            [$id]
        );
    }

    public static function dashboardCounts(): array
    {
        return [
            'total' => static::count(),
            'corporate' => static::count(['customer_type' => 'corporate']),
            'retail' => static::count(['customer_type' => 'retail']),
            'assigned' => static::count(['status' => 'assigned']),
            'unassigned' => static::count(['status' => 'unassigned']),
            'not_ordering' => static::count(['status' => 'not_ordering']),
        ];
    }

    public static function statusCounts(): array
    {
        return static::raw('SELECT status, COUNT(*) AS total FROM customers GROUP BY status');
    }

    public static function flagCounts(): array
    {
        return static::raw('SELECT flag, COUNT(*) AS total FROM customers GROUP BY flag');
    }

    public static function generateCustomerCode(): string
    {
        $stmt = static::query()->query('SELECT COUNT(*) c FROM customers');
        $count = (int) $stmt->fetch()['c'] + 1;
        do {
            $code = sprintf('CUST-%05d', $count);
            $exists = static::whereFirst(['customer_code' => $code]);
            $count++;
        } while ($exists);

        return $code;
    }

    /** Customers with no order for the given number of days, not already flagged not_ordering. */
    public static function overdueForOrder(int $days): array
    {
        return static::raw(
            "SELECT * FROM customers
             WHERE status != 'not_ordering'
               AND (
                    (last_order_date IS NOT NULL AND last_order_date < DATE_SUB(CURDATE(), INTERVAL ? DAY))
                 OR (last_order_date IS NULL AND created_at < DATE_SUB(NOW(), INTERVAL ? DAY))
               )",
            [$days, $days]
        );
    }
}
