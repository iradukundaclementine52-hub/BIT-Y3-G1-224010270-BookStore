<?php
define('ROOT', dirname(__DIR__));

require ROOT . '/config/config.php';
require ROOT . '/app/helpers.php';

spl_autoload_register(function (string $class): void {
    foreach (['Core', 'Models', 'Controllers'] as $dir) {
        $file = ROOT . "/app/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

ini_set('display_errors', APP_DEBUG ? '1' : '0');
error_reporting(E_ALL);

// Secure session cookie
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_name('BOOKSTORESESS');
session_start();

// Basic security headers
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

set_exception_handler(function (Throwable $e): void {
    error_log('[bookstore] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    $isApi = (($_GET['r'] ?? '') !== '') && str_starts_with((string)$_GET['r'], 'api/');
    http_response_code(500);
    if ($isApi) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'Server error']);
        return;
    }
    $message = APP_DEBUG ? $e->getMessage() : 'Something went wrong. Please check the database connection and try again.';
    $title = 'Server error';
    require ROOT . '/app/Views/layout/header.php';
    echo '<section class="card"><h1>Server error</h1><p>' . e($message) . '</p></section>';
    require ROOT . '/app/Views/layout/footer.php';
});
