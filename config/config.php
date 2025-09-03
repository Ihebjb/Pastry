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