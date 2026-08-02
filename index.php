<?php

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '0'); // set to '1' only while debugging locally

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);

// --- Simple PSR-4-ish autoloader for the app/ namespace ---
spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $path = __DIR__ . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($path)) {
        require $path;
    }
});

require __DIR__ . '/app/helpers/functions.php';

$config = require __DIR__ . '/app/config/app.php';
date_default_timezone_set($config['timezone']);

use App\Core\Router;
use App\Core\Csrf;

// CSRF check for every state-changing request
Csrf::verifyRequest();

$routes = require __DIR__ . '/app/config/routes.php';
$router = new Router($routes);
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
