<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleidMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role  บทบาทที่ต้องการตรวจสอบ เช่น 'User' หรือ 'Administrator'
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ตรวจสอบว่าผู้ใช้ล็อกอินแล้ว และบทบาทตรงกับที่กำหนดหรือไม่
        if (Auth::check() && Auth::user()->role_id == 1) {
            return $next($request);
        }

        // ถ้าไม่มีสิทธิ์ เข้าถึงหน้านี้ไม่ได้ ให้คืนค่าเป็นการแจ้งเตือนหรือไปยังหน้าอื่น
        return redirect()->route('auth.login')->withErrors(['error' => 'กรุณา login']);
    }
}
