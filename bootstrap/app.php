<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\RoleidMiddleware;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // ลงทะเบียน Middleware โดยการใช้ alias
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleidMiddleware::class,
            'auth.required' => \App\Http\Middleware\AuthRequiredMiddleware::class, // ตัวอย่างเพิ่ม middleware ใหม่
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // จัดการข้อผิดพลาด
    })
    ->create();
