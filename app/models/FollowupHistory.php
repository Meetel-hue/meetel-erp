<?php

namespace App\Models;

use App\Core\Model;

class FollowupHistory extends Model
{
    protected static string $table = 'followup_history';

    public static function log(int $followupId, int $customerId, string $action, ?string $remarks, ?int $createdBy): int
    {
        return static::insert([
            'followup_id' => $followupId,
            'customer_id' => $customerId,
            'action'      => $action,
            'remarks'     => $remarks,
            'created_by'  => $createdBy,
        ]);
    }
}
