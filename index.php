<?php
// index.php - Main Entry Point
session_start();

// Define base constants
define('BASE_PATH', __DIR__);
define('BASE_URL', 'http://localhost/cashback-coupon-site');

// Autoloader
spl_autoload_register(function ($class) {
    $file = BASE_PATH . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Load configurations
require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/helpers/functions.php';

// Load routes
$router = require_once BASE_PATH . '/routes/web.php';

// Dispatch the request
try {
    $router->dispatch();
} catch (Exception $e) {
    if (config('debug')) {
        die($e->getMessage());
    } else {
        die('An error occurred. Please try again later.');
    }
}
