<?php

/**
 * Daily scheduled tasks for Meetel ERP.
 *
 * Run this from the command line (php cron/daily_tasks.php) via:
 *  - Windows Task Scheduler on XAMPP/local
 *  - cron on Hostinger/cPanel/VPS, e.g.: 0 2 * * * /usr/bin/php /path/to/meetel-erp/cron/daily_tasks.php
 *
 * Tasks:
 *  1. Recalculate Gold/Green/Blue/Red flags from order recency.
 *  2. Move customers idle 120+ days to NOT ORDERING and assign a sales executive.
 *  3. Mark overdue pending follow-ups as missed.
 */

declare(strict_types=1);

if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    die('This script may only be run from the command line.');
}

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $path = __DIR__ . '/../app/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($path)) {
        require $path;
    }
});

$config = require __DIR__ . '/../app/config/app.php';
date_default_timezone_set($config['timezone']);

use App\Services\FlaggingService;
use App\Services\NoOrderService;
use App\Services\FollowupService;

$flagsChanged = (new FlaggingService($config['no_order_threshold_days']))->recalculateAll();
echo "[" . date('Y-m-d H:i:s') . "] Flags recalculated: $flagsChanged customer(s) changed.\n";

$movedToNotOrdering = (new NoOrderService($config['no_order_threshold_days']))->run();
echo "[" . date('Y-m-d H:i:s') . "] Customers moved to NOT ORDERING: $movedToNotOrdering.\n";

$missedFollowups = (new FollowupService($config['follow_up_buffer_days'], $config['default_order_cycle_days']))->markOverdueAsMissed();
echo "[" . date('Y-m-d H:i:s') . "] Follow-ups marked missed: $missedFollowups.\n";

echo "Daily tasks completed.\n";
