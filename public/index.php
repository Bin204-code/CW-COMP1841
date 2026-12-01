<?php
// 1. Khởi động Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Định nghĩa các hằng số đường dẫn gốc
define('ROOT_PATH', dirname(__DIR__)); // Trỏ ra thư mục gốc của dự án

// Tự động xác định BASE_URL và PUBLIC_FOLDER dựa trên vị trí thực tế của project
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$scriptDir  = str_replace('\\', '/', dirname($scriptName));
$subDir     = str_replace('\\', '/', dirname($scriptDir));
$subFolder  = ($subDir === '/' || $subDir === '.' || $subDir === '\\') ? '' : rtrim($subDir, '/');

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'] ?? '127.0.0.1:8000';

define('BASE_URL', $scheme . '://' . $host . $subFolder);
if ($scriptDir === '/' || $scriptDir === '' || $scriptDir === '.' || str_ends_with($subFolder, '/public')) {
    define('PUBLIC_FOLDER', BASE_URL);
} else {
    define('PUBLIC_FOLDER', BASE_URL . '/public');
}

// 3. Tự động nạp các Class thông qua Composer Autoload (PSR-4)
if (file_exists(ROOT_PATH . '/vendor/autoload.php')) {
    require_once ROOT_PATH . '/vendor/autoload.php';
} else {
    die('Hệ thống thiếu thư mục vendor/autoload.php. Hãy chạy lệnh "composer install".');
}

// 4. Bật chế độ hiển thị lỗi (Chỉ bật khi DEV)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 5. Nạp file cấu hình hệ thống (Database, App Name...)
require_once ROOT_PATH . '/config/config.php';

// 6. Gọi bộ não điều hướng (Core App/Router) để kích hoạt ứng dụng
use App\Core\App;

$app = new App();
