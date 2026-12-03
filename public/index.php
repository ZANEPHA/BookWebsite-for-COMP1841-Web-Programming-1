<?php

// 1. Khởi động Session (Nếu ứng dụng của bạn cần dùng Session để đăng nhập, giỏ hàng...)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Định nghĩa các hằng số đường dẫn gốc (Giúp require file chính xác, không sợ sai lệch thư mục)
define('ROOT_PATH', dirname(__DIR__)); // Trỏ ra thư mục gốc của dự án
define('ROOT_URL', "http://localhost/book-review-website/"); // URL gốc của dự án (Bạn cần sửa lại cho đúng với tên dự án của bạn)
define('PUBLIC_PATH', "http://localhost/book-review-website/public/");
define('UPLOAD_PATH', __DIR__ . '/uploads/');
define('UPLOAD_URL', "http://localhost/book-review-website/public/uploads/");


// 3. Tự động nạp các Class thông qua Composer Autoload (PSR-4)
if (file_exists(ROOT_PATH . '/vendor/autoload.php')) {
    require_once ROOT_PATH . '/vendor/autoload.php';
} else {
    die('Hệ thống thiếu thư mục vendor/autoload.php. Hãy chạy lệnh "composer install".');
}

// 4. Bật chế độ hiển thị lỗi (Chỉ bật khi DEV)
// Bạn có thể quản lý việc này qua file cấu hình .env hoặc config.php
$dotenv = Dotenv\Dotenv::createImmutable(ROOT_PATH);
$dotenv->load();

ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
error_reporting(E_ALL);


// 5. Nạp file cấu hình hệ thống (Database, Base URL...)
require_once ROOT_PATH . '/config/mail.php';

// 6. Gọi bộ não điều hướng (Core App/Router) để kích hoạt ứng dụng
use App\Core\App;

$app = new App();
