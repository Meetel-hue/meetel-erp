<?php

namespace App\Models;

use App\Core\Model;

class AuditLog extends Model
{
    protected static string $table = 'audit_logs';

    public static function record(string $table, int $recordId, string $action, ?array $oldData, ?array $newData, ?int $changedBy): int
    {
        return static::insert([
            'table_name' => $table,
            'record_id'  => $recordId,
            'action'     => $action,
            'old_data'   => $oldData ? json_encode($oldData) : null,
            'new_data'   => $newData ? json_encode($newData) : null,
            'changed_by' => $changedBy,
        ]);
    }
}
