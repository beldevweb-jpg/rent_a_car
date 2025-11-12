<?php

use Illuminate\Support\Facades\Route;
use Modules\Core\Http\Controllers\CoreController;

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
Route::resource('/home', controller: CoreController::class)->names('core');
Route::post('/core/type_car', [CoreController::class, 'type_car'])->name('core.type_car');

Route::middleware(['role'])->group(function () {
    Route::get('/head', [CoreController::class, 'count'])->name('core.count');
    Route::get('coer/edit/{id?}', [CoreController::class, 'edit'])->name('core.edit');
    Route::put('/update/{id?}', [CoreController::class, 'update'])->name('core.update');
    Route::put('/update_QR/{id?}', [CoreController::class, 'update_QR'])->name('core.update_QR');
    Route::delete('destroy_bill/{id}', [CoreController::class, 'destroy_bill'])->name('core.destroy_bill');
});

Route::delete('/image/{id}', [CoreController::class, 'destroy'])->name('image.delete');

// Route::group([], function () {
//     Route::resource('/', CoreController::class)->names('core.index');

// });
