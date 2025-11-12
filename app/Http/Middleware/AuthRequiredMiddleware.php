<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthRequiredMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // ตรวจสอบว่า user ได้ล็อกอินหรือไม่
        if (!Auth::check()) {
            // ถ้ายังไม่ได้ล็อกอิน, redirect ไปยังหน้า login
            return redirect()->route('auth.login')->withErrors(['error' => 'กรุณาล็อกอินก่อน']);
        }

        // ถ้าผู้ใช้ล็อกอินแล้ว, ส่ง request ต่อไปยัง route ที่กำหนด
        return $next($request);
    }
}