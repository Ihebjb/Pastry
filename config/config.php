<?php

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'pastry_shop');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application configuration
define('APP_NAME', 'Pastry Shop MVC');
define('APP_URL', 'http://localhost:8000');
define('APP_ROOT', dirname(__DIR__));
define('APP_DEBUG', true);

// Session configuration
define('SESSION_NAME', 'pastry_shop_session');
define('SESSION_LIFETIME', 3600); // 1 hour

// Security configuration
define('HASH_COST', 12);

// Pagination
define('ITEMS_PER_PAGE', 10);

// Email configuration
define('MAIL_MAILER', 'smtp'); // smtp, sendmail, or mail
define('MAIL_HOST', 'smtp.gmail.com'); // SMTP server host
define('MAIL_PORT', 587); // SMTP server port
define('MAIL_USERNAME', 'ihebjbir10@gmail.com'); // SMTP username (your email)
define('MAIL_PASSWORD', 'lcxv iayc untr sppm'); // SMTP password or app password
define('MAIL_ENCRYPTION', 'tls'); // tls or ssl
define('MAIL_FROM_ADDRESS', 'ihebjbir10@gmail.com'); // From email address
define('MAIL_FROM_NAME', 'Pastry Shop'); // From name 