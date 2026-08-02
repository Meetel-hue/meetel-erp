<?php

use App\Core\Auth;
use App\Core\Csrf;

/** Escape output for safe HTML rendering (XSS protection). */
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function asset(string $path): string
{
    $config = require __DIR__ . '/../config/app.php';
    return $config['base_url'] . '/public/' . ltrim($path, '/');
}

function url(string $path = ''): string
{
    $config = require __DIR__ . '/../config/app.php';
    return $config['base_url'] . '/' . ltrim($path, '/');
}

function old(string $key, $default = '')
{
    return e($_SESSION['old'][$key] ?? $default);
}

function flash_get(string $type): ?string
{
    if (!empty($_SESSION['flash'][$type])) {
        $msg = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $msg;
    }
    return null;
}

function csrf_field(): string
{
    return Csrf::field();
}

function current_user(): ?array
{
    return Auth::user();
}

function has_role(array $roles): bool
{
    return in_array(Auth::role(), $roles, true);
}

function format_date(?string $date, string $format = 'd-M-Y'): string
{
    if (empty($date) || $date === '0000-00-00') {
        return '-';
    }
    return date($format, strtotime($date));
}

function status_badge_class(string $status): string
{
    return match ($status) {
        'assigned' => 'bg-primary',
        'unassigned' => 'bg-secondary',
        'pending' => 'bg-warning text-dark',
        'visited' => 'bg-info text-dark',
        'follow_up' => 'bg-warning text-dark',
        'ordered' => 'bg-success',
        'difficult_client' => 'bg-danger',
        'dormant' => 'bg-dark',
        'not_ordering' => 'bg-danger',
        default => 'bg-secondary',
    };
}

function flag_badge_class(string $flag): string
{
    return match ($flag) {
        'gold' => 'bg-warning text-dark',
        'green' => 'bg-success',
        'blue' => 'bg-primary',
        'red' => 'bg-danger',
        default => 'bg-secondary',
    };
}

function status_label(string $status): string
{
    return ucwords(str_replace('_', ' ', $status));
}
