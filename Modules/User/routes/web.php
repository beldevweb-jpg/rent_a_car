<?php

use Illuminate\Support\Facades\Route;
use Modules\User\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['role'])->group(function () {
    Route::resource('/user', UserController::class)->names('user');
    Route::get('user/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
    Route::POST('/destroy', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/show/{id}', [UserController::class, 'show'])->name('users.show');
});
    