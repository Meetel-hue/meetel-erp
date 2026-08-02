<?php

namespace App\Models;

use App\Core\Model;

class CustomerStatus extends Model
{
    protected static string $table = 'customer_status';

    public static function log(int $customerId, ?string $oldStatus, string $newStatus, ?string $oldFlag, ?string $newFlag, ?string $remarks, ?int $changedBy): int
    {
        return static::insert([
            'customer_id' => $customerId,
            'old_status'  => $oldStatus,
            'new_status'  => $newStatus,
            'old_flag'    => $oldFlag,
            'new_flag'    => $newFlag,
            'remarks'     => $remarks,
            'changed_by'  => $changedBy,
        ]);
    }

    public static function forCustomer(int $customerId): array
    {
        return static::where(['customer_id' => $customerId]);
    }
}
