<?php

$app = new class(
    realpath(__DIR__.'/../')
) extends Illuminate\Foundation\Application {
    public function getCachedServicesPath()
    {
        if (isset($_ENV['VERCEL']) || is_dir('/tmp')) {
            return '/tmp/bootstrap/cache/services.php';
        }
        return parent::getCachedServicesPath();
    }

    public function getCachedConfigPath()
    {
        if (isset($_ENV['VERCEL']) || is_dir('/tmp')) {
            return '/tmp/bootstrap/cache/config.php';
        }
        return parent::getCachedConfigPath();
    }

    public function getCachedRoutesPath()
    {
        if (isset($_ENV['VERCEL']) || is_dir('/tmp')) {
            return '/tmp/bootstrap/cache/routes.php';
        }
        return parent::getCachedRoutesPath();
    }
};

$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);

return $app;