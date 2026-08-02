<?php

namespace App\Models;

use App\Core\Model;

class Order extends Model
{
    protected static string $table = 'orders';

    public static function countToday(): int
    {
        $stmt = static::query()->prepare("SELECT COUNT(*) c FROM orders WHERE order_date = CURDATE()");
        $stmt->execute();
        return (int) $stmt->fetch()['c'];
    }

    public static function countPending(): int
    {
        $stmt = static::query()->prepare("SELECT COUNT(*) c FROM orders WHERE status = 'new'");
        $stmt->execute();
        return (int) $stmt->fetch()['c'];
    }

    public static function withCustomer(int $id): ?array
    {
        return static::rawOne(
            'SELECT o.*, c.customer_name, c.company_name FROM orders o JOIN customers c ON c.id = o.customer_id WHERE o.id = ?',
            [$id]
        );
    }

    public static function listWithCustomer(int $limit = 50): array
    {
        return static::raw(
            'SELECT o.*, c.customer_name, c.company_name FROM orders o JOIN customers c ON c.id = o.customer_id
             ORDER BY o.order_date DESC, o.id DESC LIMIT ' . (int) $limit
        );
    }

    public static function forCustomer(int $customerId): array
    {
        return static::where(['customer_id' => $customerId], 'order_date DESC');
    }

    public static function generateOrderNo(): string
    {
        $year = date('Y');
        $stmt = static::query()->prepare("SELECT COUNT(*) c FROM orders WHERE order_no LIKE ?");
        $stmt->execute(["ORD-$year-%"]);
        $count = (int) $stmt->fetch()['c'] + 1;
        return sprintf('ORD-%s-%04d', $year, $count);
    }
}
