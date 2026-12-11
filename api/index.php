<?php

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_NOTICE & ~E_STRICT);
ini_set('display_errors', '1');

$tmpStorage = '/tmp/storage';
$tmpBootstrapCache = '/tmp/bootstrap/cache';
$dirs = [
    $tmpStorage . '/app/public',
    $tmpStorage . '/framework/cache/data',
    $tmpStorage . '/framework/sessions',
    $tmpStorage . '/framework/views',
    $tmpStorage . '/logs',
    $tmpBootstrapCache,
];
foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

// Patch kompatibilitas Carbon 1.x di PHP 8.2+: DateTime::getLastErrors() mengembalikan false jika tidak ada error
$originalCarbon = __DIR__ . '/../vendor/nesbot/carbon/src/Carbon/Carbon.php';
$patchedCarbon = '/tmp/Carbon_patched.php';
if (file_exists($originalCarbon)) {
    if (!file_exists($patchedCarbon) || filemtime($originalCarbon) > filemtime($patchedCarbon)) {
        $code = file_get_contents($originalCarbon);
        $code = str_replace(
            'protected static function setLastErrors(array $lastErrors)',
            'protected static function setLastErrors($lastErrors)',
            $code
        );
        $code = str_replace(
            'static::$lastErrors = $lastErrors;',
            'static::$lastErrors = is_array($lastErrors) ? $lastErrors : ["warning_count" => 0, "warnings" => [], "error_count" => 0, "errors" => []];',
            $code
        );
        file_put_contents($patchedCarbon, $code);
    }
    require_once $patchedCarbon;
}

require __DIR__ . '/../bootstrap/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath($tmpStorage);

$app->afterBootstrapping(
    Illuminate\Foundation\Bootstrap\HandleExceptions::class,
    function () {
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_NOTICE & ~E_STRICT);
        set_error_handler(function ($level, $message, $file = '', $line = 0) {
            if (in_array($level, [E_DEPRECATED, E_USER_DEPRECATED, E_NOTICE, E_STRICT, E_WARNING], true)) {
                return true;
            }
            throw new \ErrorException($message, 0, $level, $file, $line);
        });
    }
);

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);
$response->send();
$kernel->terminate($request, $response);