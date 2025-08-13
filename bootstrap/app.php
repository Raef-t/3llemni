<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        api: __DIR__.'/../routes/api.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role.admin' => \App\Http\Middleware\CheckAdminRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // تخصيص عرض خطأ 404 في API
        $exceptions->renderable(function (
            Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e,
            $request
        ) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'الرابط الذي طلبته غير موجود.',
                ], 404);
            }
        });

        // عرض تفصيلي لأي خطأ في API
        $exceptions->renderable(function (Throwable $e, $request) {
             if ($request->is('api/*')) {
        if ($e instanceof AuthenticationException) {
            $status = 401;
            $message = 'غير مصرح: يجب تسجيل الدخول.';
        } elseif ($e instanceof HttpExceptionInterface) {
            $status = $e->getStatusCode();
            $message = $e->getMessage();
        } else {
            $status = 500;
            $message = 'خطأ داخلي في الخادم.';
        }
        return response()->json([
            'status' => false,
            'message' => $message,
            'exception' => get_class($e),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => config('app.debug') ? collect($e->getTrace())->take(5) : [],
        ], $status);
            }
        });
    })
    ->create();
