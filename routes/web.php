<?php

use App\Http\Controllers\Authcontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('register', [AuthController::class, 'register'])->name('auth.register');
Route::post('register/{id?}', [AuthController::class, 'registerpost'])->name('auth.registerpost');



// หน้า login จะไม่สามารถเข้าถึงได้หากผู้ใช้ล็อกอินแล้ว
Route::middleware('guest')->get('login', [AuthController::class, 'login'])->name('auth.login');

Route::middleware('guest')->post('login', [AuthController::class, 'loginpost'])->name('auth.loginpost');

Route::get('logout', [AuthController::class, 'logout'])->name('auth.logout');

