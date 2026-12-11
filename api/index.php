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

require __DIR__ . '/../bootstrap/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath($tmpStorage);

// Override jalur manifest services.php Laravel 5.4 ke /tmp/bootstrap/cache/services.php
$app->singleton(Illuminate\Foundation\ProviderRepository::class, function ($app) use ($tmpBootstrapCache) {
    return new Illuminate\Foundation\ProviderRepository(
        $app,
        new Illuminate\Filesystem\Filesystem,
        $tmpBootstrapCache . '/services.php'
    );
});

// Override Application::getCachedServicesPath() jika dipanggil langsung
$ref = new ReflectionObject($app);
if ($ref->hasProperty('storagePath')) {
    // Pastikan path services cache mengarah ke /tmp
    putenv('APP_SERVICES_CACHE=' . $tmpBootstrapCache . '/services.php');
    $_ENV['APP_SERVICES_CACHE'] = $tmpBootstrapCache . '/services.php';
}

// Pasang error handler anti-E_DEPRECATED segera setelah HandleExceptions di-register, SEBELUM RegisterProviders berjalan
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