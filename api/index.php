<?php

// Sembunyikan peringatan kompatibilitas PHP 8.x untuk Laravel 5.x
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_NOTICE);
ini_set('display_errors', '0');

// Pastikan folder cache/view sementara di /tmp tersedia pada environment serverless Vercel
$tmpDirs = [
    '/tmp/framework/views',
    '/tmp/framework/cache',
    '/tmp/framework/sessions',
];
foreach ($tmpDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

require __DIR__ . '/../public/index.php';