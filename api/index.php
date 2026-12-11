<?php

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_NOTICE & ~E_STRICT);
ini_set('display_errors', '1');

$tmpStorage = '/tmp/storage';
$dirs = [
    $tmpStorage . '/app/public',
    $tmpStorage . '/framework/cache/data',
    $tmpStorage . '/framework/sessions',
    $tmpStorage . '/framework/views',
    $tmpStorage . '/logs',
];
foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

$logFile = $tmpStorage . '/logs/laravel.log';
@unlink($logFile);

require __DIR__ . '/../bootstrap/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath($tmpStorage);

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::capture();

$app->booting(function () {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_NOTICE & ~E_STRICT);
});

$prevHandler = null;
$app->booted(function () use (&$prevHandler) {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_NOTICE & ~E_STRICT);
    $prevHandler = set_error_handler(function ($level, $message, $file = '', $line = 0) use (&$prevHandler) {
        if ($level === E_DEPRECATED || $level === E_USER_DEPRECATED || $level === E_NOTICE || $level === E_STRICT) {
            return true;
        }
        if ($prevHandler) {
            return call_user_func($prevHandler, $level, $message, $file, $line);
        }
        return false;
    });
});

$response = $kernel->handle($request);

if ($response->getStatusCode() >= 500 && file_exists($logFile)) {
    header('Content-Type: text/plain; charset=utf-8');
    echo "ISI LARAVEL.LOG:\n\n";
    echo file_get_contents($logFile);
    exit;
}

$response->send();
$kernel->terminate($request, $response);