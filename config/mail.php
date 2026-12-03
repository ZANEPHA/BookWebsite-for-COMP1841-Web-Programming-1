<?php

define('MAIL_HOST', $_ENV['MAIL_HOST'] ?? getenv('MAIL_HOST') ?: 'smtp.gmail.com');
define('MAIL_PORT', (int) ($_ENV['MAIL_PORT'] ?? getenv('MAIL_PORT') ?: 587));
define('MAIL_USERNAME', $_ENV['MAIL_USERNAME'] ?? getenv('MAIL_USERNAME') ?: '');
define('MAIL_PASSWORD', $_ENV['MAIL_PASSWORD'] ?? getenv('MAIL_PASSWORD') ?: '');
define('MAIL_FROM_ADDRESS', $_ENV['MAIL_FROM_ADDRESS'] ?? getenv('MAIL_FROM_ADDRESS') ?: MAIL_USERNAME);
define('MAIL_FROM_NAME', $_ENV['MAIL_FROM_NAME'] ?? getenv('MAIL_FROM_NAME') ?: 'Book Review System');

// Khuyên dùng biến ADMIN_EMAIL riêng để tách biệt quyền admin khỏi tài khoản gửi SMTP
define('ADMIN_EMAIL', $_ENV['ADMIN_EMAIL'] ?? getenv('ADMIN_EMAIL') ?: MAIL_USERNAME);

function isAdmin()
{
    return !empty($_SESSION['email'])
        && defined('ADMIN_EMAIL')
        && ADMIN_EMAIL !== ''
        && strcasecmp($_SESSION['email'], ADMIN_EMAIL) === 0;
}
?>