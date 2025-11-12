<?php

use Illuminate\Support\Facades\Route;
use Modules\About\Http\Controllers\AboutController;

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

Route::group([], function () {
    // Route::resource('/about', controller: AboutController::class)->names('about.index');
    // Route::group(['middleware' => 'role:1'], function () {
    //     Route::get('/about', [AboutController::class, 'index'])->name('about.index');
    // });

    Route::get('/about', [AboutController::class, 'index'])->name('about.index');
    Route::post('/about/edit', [AboutController::class, 'store'])->name('about.store');
    Route::post('/about/store1', [AboutController::class, 'store1'])->name('about.store1');
});
