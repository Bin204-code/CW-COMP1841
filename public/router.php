<?php
// router.php for PHP built-in web server with document root public/
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

if ($uri !== '/' && file_exists(__DIR__ . $uri) && !is_dir(__DIR__ . $uri)) {
    return false; // let built-in web server serve static files directly
}

$_GET['url'] = ltrim($uri, '/');
require_once __DIR__ . '/index.php';
