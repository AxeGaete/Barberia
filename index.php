<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$esVercel = getenv('VERCEL') !== false || isset($_ENV['VERCEL']);

if ($esVercel) {
    define('BASE_URL', '/');
    if (!isset($_GET['url'])) {
        $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $_GET['url'] = trim($uriPath, '/');
    }
} else {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $basePath = rtrim($scriptDir, '/');
    define('BASE_URL', ($basePath === '' ? '' : $basePath) . '/');
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Router.php';

$router = new Router();
$router->dispatch();
