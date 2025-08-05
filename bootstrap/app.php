<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\LocaleMiddleware;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

return Application::configure(basePath: dirname(__DIR__))
  ->withRouting(
    web: __DIR__ . '/../routes/web.php',
    api: __DIR__ . '/../routes/api.php', // Add this if not added by install:api
    commands: __DIR__ . '/../routes/console.php',
    channels: __DIR__ . '/../routes/channels.php',
    health: '/up',
  )
  ->withMiddleware(function (Middleware $middleware) {
    $middleware->web(LocaleMiddleware::class);
    // $middleware->api(EnsureFrontendRequestsAreStateful::class);
    $middleware->alias([
      'role.permission' => \App\Http\Middleware\CheckRolePermission::class,
    ]);
    $middleware->validateCsrfTokens(except: [
      'import-sheets',
      'webhook-sendgrid' // <-- exclude this route
    ]);
  })
  ->withExceptions(function (Exceptions $exceptions) {
    //
  })->create();
