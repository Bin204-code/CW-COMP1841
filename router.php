<?php
// router.php for PHP built-in web server
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

function serveFile($filePath) {
    $mimeTypes = [
        'css'   => 'text/css; charset=UTF-8',
        'js'    => 'application/javascript; charset=UTF-8',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'gif'   => 'image/gif',
        'svg'   => 'image/svg+xml',
        'ico'   => 'image/x-icon',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
        'eot'   => 'application/vnd.ms-fontobject',
        'json'  => 'application/json',
        'map'   => 'application/json',
    ];
    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    if (isset($mimeTypes[$ext])) {
        header('Content-Type: ' . $mimeTypes[$ext]);
    } elseif (function_exists('mime_content_type')) {
        header('Content-Type: ' . mime_content_type($filePath));
    }
    header('Content-Length: ' . filesize($filePath));
    readfile($filePath);
    exit;
}

$fileInRoot = __DIR__ . $uri;
if ($uri !== '/' && is_file($fileInRoot)) {
    serveFile($fileInRoot);
}

$fileInPublic = __DIR__ . '/public' . $uri;
if ($uri !== '/' && is_file($fileInPublic)) {
    serveFile($fileInPublic);
}

// Route through index.php
$_GET['url'] = ltrim($uri, '/');
require_once __DIR__ . '/public/index.php';
