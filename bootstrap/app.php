<?php

use Illuminate\Foundation\Application;

try {
    $app = new Application(
        $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
    );

    // Bind HTTP Kernel
    $app->singleton(
        Illuminate\Contracts\Http\Kernel::class,
        App\Http\Kernel::class
    );

    // Bind Console Kernel
    $app->singleton(
        Illuminate\Contracts\Console\Kernel::class,
        App\Console\Kernel::class
    );

    // Bind Exception Handler
    $app->singleton(
        Illuminate\Contracts\Debug\ExceptionHandler::class,
        App\Exceptions\Handler::class
    );

    return $app;
} catch (Exception $e) {
    // Fallback for bootstrap errors
    header('Content-Type: text/html; charset=utf-8');
    http_response_code(500);
    echo '<h1>Application Bootstrap Error</h1>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
    exit(1);
}
