<?php

namespace App\Models;

use App\Core\Model;

class GpsTracking extends Model
{
    protected static string $table = 'gps_tracking';

    public static function record(int $userId, ?int $visitId, float $lat, float $lng): int
    {
        return static::insert([
            'user_id'  => $userId,
            'visit_id' => $visitId,
            'latitude' => $lat,
            'longitude' => $lng,
        ]);
    }
}
