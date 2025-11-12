<?php

use Illuminate\Support\Facades\Route;
use Modules\RentACar\Http\Controllers\RentACarController;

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

// Route::group([], function () {
// Route::resource('/rentacar', RentACarController::class)->names('rentacar');
// Route::get('/rentacar/create', [RentACarController::class, 'create'])->name('rentacar.create');
// Route::POST('/rentacar/store', [RentACarController::class, 'create'])->name('rentacar.create');



Route::middleware(['role'])->group(function () {
    Route::get('rentacar/create', [RentACarController::class, 'create'])->name('rentacar.create');
    Route::post('rentacar', [RentACarController::class, 'store'])->name('rentacar.store');
    Route::delete('rentacar/{id}', [RentACarController::class, 'destroy'])->name('rentacar.destroy');
    Route::get('rentacar/{id}/edit', [RentACarController::class, 'edit'])->name('rentacar.edit');
    Route::post('update/{id}', [RentACarController::class, 'update'])->name('rentacar.update');
    Route::delete('rentacar/{id}/destroyimgcar', [RentACarController::class, 'destroyimgcar'])->name('rentacar.destroyimgcar');
    Route::post('rentacar/set_default_user/{id}', [RentACarController::class, 'set_default_user'])->name('rentacar.set_default_user');
});

Route::middleware(['auth.required'])->group(function () {
    Route::post('rentacar/set_default/{id}', [RentACarController::class, 'set_default'])->name('rentacar.set_default');
    Route::post('rentacar/basket_set/{id}', [RentACarController::class, 'basket_set'])->name('rentacar.basket_set');
});
// Route::post('rentacar/credit', [RentACarController::class, 'credit'])->name('rentacar.credit');
Route::get('rentacar/basket/{id?}/', [RentACarController::class, 'basket'])->name('rentacar.basket');





// Route::get('index', [RentACarController::class, 'index'])->name('rentacar.create');
Route::get('rentacar', [RentACarController::class, 'index'])->name('rentacar.index');
Route::get('rentacar/show/{id}', [RentACarController::class, 'show'])->name('rentacar.show');
Route::get('rentacar/favorite/{id}', [RentACarController::class, 'favorite'])->name('rentacar.favorite');
// Route::get('rentacar/compare', [RentACarController::class, 'compare'])->name('rentacar.compare');
// Route::get('search', [RentACarController::class, 'search'])->name('rentacar.search');
// Route::get('rentacar/{id}/edit', [RentACarController::class, 'edit'])->name('rentacar.edit');


// Route::post('/rentacar/{id}', [RentACarController::class, 'update'])->name('rentacar.update');

// Route::resource('created', RentACarController::class)->names('rentacar.update');
