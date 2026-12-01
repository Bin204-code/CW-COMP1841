<?php
/**
 * Greenwich Gourmet Hub - System Configuration
 * COMP1841 Web Programming 1
 * Module Leader: Matt Prichard
 */

// 1. Database Configuration (PDO Connection Settings)
define('DB_HOST',     'localhost');
define('DB_PORT',     '3306');
define('DB_NAME',     'recipe_hub_db');
define('DB_USER',     'root');
define('DB_PASS',     '');
define('DB_CHARSET',  'utf8mb4');

// 2. Application Identity
define('APP_NAME',    'Greenwich Gourmet Hub');
define('APP_TAGLINE', 'Culinary Recipe Sharing & Chef Community');
define('APP_VERSION', '2.0.0');

// 3. Upload Directories
define('UPLOAD_DIR_RECIPES', ROOT_PATH . '/public/uploads/recipes/');
define('UPLOAD_DIR_CHEFS',   ROOT_PATH . '/public/uploads/chefs/');
define('MAX_FILE_SIZE',      2 * 1024 * 1024); // 2 Megabytes limit

// 4. Session Lifetime (2 hours)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    session_start();
}
