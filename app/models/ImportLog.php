<?php

namespace App\Models;

use App\Core\Model;

class ImportLog extends Model
{
    protected static string $table = 'import_logs';

    public static function record(string $filename, array $summary, ?int $importedBy): int
    {
        return static::insert([
            'filename' => $filename,
            'total_rows' => $summary['total'],
            'imported_count' => $summary['imported'],
            'updated_count' => $summary['updated'],
            'skipped_count' => $summary['skipped'],
            'failed_count' => count($summary['failed']),
            'failed_rows' => json_encode($summary['failed']),
            'imported_by' => $importedBy,
        ]);
    }

    public static function recent(int $limit = 20): array
    {
        return static::raw(
            'SELECT l.*, u.name AS imported_by_name FROM import_logs l
             LEFT JOIN users u ON u.id = l.imported_by
             ORDER BY l.created_at DESC LIMIT ' . (int) $limit
        );
    }
}
