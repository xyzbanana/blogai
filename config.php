<?php

// Đọc cấu hình từ biến môi trường (Vercel > Settings > Environment Variables).
// Chạy local (XAMPP) vẫn dùng được nhờ các giá trị mặc định bên dưới.
function env_get(string $key, $default = null) {
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
}

define('DB_HOST', env_get('DB_HOST', 'localhost'));
define('DB_PORT', env_get('DB_PORT', '3306'));          // TiDB Cloud: 4000
define('DB_NAME', env_get('DB_NAME', 'blog_db'));
define('DB_USER', env_get('DB_USER', 'root'));
define('DB_PASS', env_get('DB_PASS', ''));
define('DB_SSL', env_get('DB_SSL', '0') === '1');       // TiDB Cloud: bắt buộc 1
define('DB_SSL_CA', env_get('DB_SSL_CA', ''));          // để trống = tự dò CA hệ thống

define('BASE_PATH', realpath(__DIR__));
define('APP_URL', rtrim(env_get('APP_URL', 'http://localhost/sodio-blogs/public'), '/'));
// Ảnh upload: trên Vercel phải là URL của dịch vụ lưu trữ ngoài (Blob/Cloudinary/S3...)
define('UPLOAD_URL', rtrim(env_get('UPLOAD_URL', APP_URL . '/uploads'), '/') . '/');

// SMTP (Brevo)
define('SMTP_HOST', env_get('SMTP_HOST', 'smtp-relay.brevo.com'));
define('SMTP_PORT', (int) env_get('SMTP_PORT', 587));
define('SMTP_USER', env_get('SMTP_USER', ''));
define('SMTP_PASS', env_get('SMTP_PASS', ''));
define('MAIL_FROM', env_get('MAIL_FROM', ''));
define('MAIL_FROM_NAME', env_get('MAIL_FROM_NAME', 'Blog'));
