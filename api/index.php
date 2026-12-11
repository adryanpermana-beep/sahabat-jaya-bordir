<?php

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_NOTICE & ~E_STRICT);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

// Tangkap Fatal Error / Compile Error sebelum Laravel sempat membungkamnya
register_shutdown_function(function () {
    $err = error_get_last();
    if ($err !== null && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true)) {
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/plain; charset=utf-8');
        }
        echo "\n=== FATAL ERROR TERDETEKSI ===\n";
        echo "Pesan : " . $err['message'] . "\n";
        echo "File  : " . $err['file'] . "\n";
        echo "Baris : " . $err['line'] . "\n";
    }
});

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

require __DIR__ . '/../bootstrap/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath($tmpStorage);

// Ganti error & exception handler bawaan Laravel 5.4 dengan handler transparan agar error asli tampil di layar
$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    function () {
        return new class implements Illuminate\Contracts\Debug\ExceptionHandler {
            public function report(\Exception $e) {}
            public function render($request, \Exception $e) {
                return new Illuminate\Http\Response(
                    "=== LARAVEL EXCEPTION ===\n" .
                    get_class($e) . ": " . $e->getMessage() . "\n" .
                    "File: " . $e->getFile() . " (Line " . $e->getLine() . ")\n\n" .
                    $e->getTraceAsString(),
                    500,
                    ['Content-Type' => 'text/plain; charset=utf-8']
                );
            }
            public function renderForConsole($output, \Exception $e) {}
        };
    }
);

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Paksa error_handler PHP untuk mengabaikan E_DEPRECATED setelah HandleExceptions Laravel di-bootstrap
$app->booted(function () {
    set_error_handler(function ($level, $message, $file = '', $line = 0) {
        if (in_array($level, [E_DEPRECATED, E_USER_DEPRECATED, E_NOTICE, E_STRICT, E_WARNING], true)) {
            return true;
        }
        throw new \ErrorException($message, 0, $level, $file, $line);
    });
});

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);
$response->send();
$kernel->terminate($request, $response);