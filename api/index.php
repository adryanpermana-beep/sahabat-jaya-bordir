<?php

if ((isset(<?php

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_NOTICE & ~E_STRICT);
ini_set('display_errors', '0');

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

// Patch kompatibilitas Carbon 1.x di PHP 8.2+: ubah private/protected static function setLastErrors(array $lastErrors)
$originalCarbon = __DIR__ . '/../vendor/nesbot/carbon/src/Carbon/Carbon.php';
$patchedCarbon = '/tmp/Carbon_patched_v2.php';
if (file_exists($originalCarbon)) {
    if (!file_exists($patchedCarbon)) {
        $code = file_get_contents($originalCarbon);
        $code = preg_replace(
            '/(private|protected|public)\s+static\s+function\s+setLastErrors\s*\(\s*array\s+\$lastErrors\s*\)/',
            '$1 static function setLastErrors($lastErrors)',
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
$kernel->terminate($request, $response);SERVER['HTTP_X_FORWARDED_PROTO']) && <?php

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_NOTICE & ~E_STRICT);
ini_set('display_errors', '0');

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

// Patch kompatibilitas Carbon 1.x di PHP 8.2+: ubah private/protected static function setLastErrors(array $lastErrors)
$originalCarbon = __DIR__ . '/../vendor/nesbot/carbon/src/Carbon/Carbon.php';
$patchedCarbon = '/tmp/Carbon_patched_v2.php';
if (file_exists($originalCarbon)) {
    if (!file_exists($patchedCarbon)) {
        $code = file_get_contents($originalCarbon);
        $code = preg_replace(
            '/(private|protected|public)\s+static\s+function\s+setLastErrors\s*\(\s*array\s+\$lastErrors\s*\)/',
            '$1 static function setLastErrors($lastErrors)',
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
$kernel->terminate($request, $response);SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') || isset(<?php

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_NOTICE & ~E_STRICT);
ini_set('display_errors', '0');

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

// Patch kompatibilitas Carbon 1.x di PHP 8.2+: ubah private/protected static function setLastErrors(array $lastErrors)
$originalCarbon = __DIR__ . '/../vendor/nesbot/carbon/src/Carbon/Carbon.php';
$patchedCarbon = '/tmp/Carbon_patched_v2.php';
if (file_exists($originalCarbon)) {
    if (!file_exists($patchedCarbon)) {
        $code = file_get_contents($originalCarbon);
        $code = preg_replace(
            '/(private|protected|public)\s+static\s+function\s+setLastErrors\s*\(\s*array\s+\$lastErrors\s*\)/',
            '$1 static function setLastErrors($lastErrors)',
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
$kernel->terminate($request, $response);ENV['VERCEL'])) {
    <?php

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_NOTICE & ~E_STRICT);
ini_set('display_errors', '0');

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

// Patch kompatibilitas Carbon 1.x di PHP 8.2+: ubah private/protected static function setLastErrors(array $lastErrors)
$originalCarbon = __DIR__ . '/../vendor/nesbot/carbon/src/Carbon/Carbon.php';
$patchedCarbon = '/tmp/Carbon_patched_v2.php';
if (file_exists($originalCarbon)) {
    if (!file_exists($patchedCarbon)) {
        $code = file_get_contents($originalCarbon);
        $code = preg_replace(
            '/(private|protected|public)\s+static\s+function\s+setLastErrors\s*\(\s*array\s+\$lastErrors\s*\)/',
            '$1 static function setLastErrors($lastErrors)',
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
$kernel->terminate($request, $response);SERVER['HTTPS'] = 'on';
    <?php

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_NOTICE & ~E_STRICT);
ini_set('display_errors', '0');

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

// Patch kompatibilitas Carbon 1.x di PHP 8.2+: ubah private/protected static function setLastErrors(array $lastErrors)
$originalCarbon = __DIR__ . '/../vendor/nesbot/carbon/src/Carbon/Carbon.php';
$patchedCarbon = '/tmp/Carbon_patched_v2.php';
if (file_exists($originalCarbon)) {
    if (!file_exists($patchedCarbon)) {
        $code = file_get_contents($originalCarbon);
        $code = preg_replace(
            '/(private|protected|public)\s+static\s+function\s+setLastErrors\s*\(\s*array\s+\$lastErrors\s*\)/',
            '$1 static function setLastErrors($lastErrors)',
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
$kernel->terminate($request, $response);SERVER['SERVER_PORT'] = 443;
}

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_NOTICE & ~E_STRICT);
ini_set('display_errors', '0');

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

// Patch kompatibilitas Carbon 1.x di PHP 8.2+: ubah private/protected static function setLastErrors(array $lastErrors)
$originalCarbon = __DIR__ . '/../vendor/nesbot/carbon/src/Carbon/Carbon.php';
$patchedCarbon = '/tmp/Carbon_patched_v2.php';
if (file_exists($originalCarbon)) {
    if (!file_exists($patchedCarbon)) {
        $code = file_get_contents($originalCarbon);
        $code = preg_replace(
            '/(private|protected|public)\s+static\s+function\s+setLastErrors\s*\(\s*array\s+\$lastErrors\s*\)/',
            '$1 static function setLastErrors($lastErrors)',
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