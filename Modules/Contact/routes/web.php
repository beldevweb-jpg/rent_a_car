<?php

use Illuminate\Support\Facades\Route;
use Modules\Contact\Http\Controllers\ContactController;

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
    Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
});

Route::middleware(['role'])->group(function () {
    Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.store');
    Route::post('/contact/store1', [ContactController::class, 'store1'])->name('contact.store1');
    Route::get('/contact/list', [ContactController::class, 'list'])->name('contact.list');

    Route::get('/contact/show/{id}', [ContactController::class, 'show'])->name('contact.show');
    Route::put('/contact/update/{id}', [ContactController::class, 'update'])->name('contact.update');

    // Route::get('/contact/edit/{id}', [ContactController::class, 'edit'])->name('contact.edit');
    Route::delete('/contact/{id}', [ContactController::class, 'destroy'])->name('contact.destroy');
});
