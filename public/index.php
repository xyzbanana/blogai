<?php

use App\Core\DbSessionHandler;
use App\Core\Router;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config.php';

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Production: không in lỗi ra màn hình, chỉ ghi log (xem Runtime Logs trên Vercel)
error_reporting(E_ALL);
ini_set('display_errors', getenv('APP_DEBUG') === '1' ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', 'php://stderr');

// Session lưu trong DB
$handler = new DbSessionHandler();
session_set_save_handler($handler, true);
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => str_starts_with(APP_URL, 'https://'),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

$router = new Router();
require BASE_PATH . '/app/routes.php';
registerRoutes($router);

// Lấy path của request, bỏ phần base path (nếu APP_URL có thư mục con như /sodio-blogs/public)
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$basePath = rtrim(parse_url(APP_URL, PHP_URL_PATH) ?: '', '/');
if ($basePath !== '' && str_starts_with($path, $basePath)) {
    $path = substr($path, strlen($basePath));
}
$requestUri = ltrim($path, '/');
define('CURRENT_URL', $requestUri);

$router->dispatch($requestUri);
