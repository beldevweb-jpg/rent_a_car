<?php

use Illuminate\Support\Facades\Route;
use Modules\Booking\Http\Controllers\BookingController;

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
    Route::put('update/{id}', [BookingController::class, 'update'])->name('booking.update');
    Route::get('show/{id}', [BookingController::class, 'show'])->name('booking.show');
    Route::delete('destroy/{id}', [BookingController::class, 'destroy'])->name('booking.destroy');
    Route::get('booking/installment_admin/{id?}', [BookingController::class, 'installment_admin'])->name('booking.installment_admin');
    Route::put('booking/update_intwallment/{id}', [BookingController::class, 'update_intwallment'])->name('booking.update_intwallment');
});


Route::put('booking/guarantor/{id}', [BookingController::class, 'guarantor'])->name('booking.guarantor');
Route::put('booking/store_intwallment/{id}', [BookingController::class, 'store_intwallment'])->name('booking.store_intwallment');
Route::get('booking/show_intwallment/{id?}', [BookingController::class, 'show_intwallment'])->name('booking.show_intwallment');
Route::get('booking/installment/{id?}', [BookingController::class, 'installment'])->name('booking.installment');

Route::get('edit/{id}', [BookingController::class, 'edit'])->name('booking.edit');
Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');


Route::PUT('booking_car/create/{id?}', [BookingController::class, 'booking_car'])->name('booking.booking_car');
Route::get('/booking/full/{id}/{type}', [BookingController::class, 'booking_car'])->name('booking.full');


Route::post('store/{id?}', [BookingController::class, 'store'])->name('booking.store');
Route::get('booking/create/{id?}', [BookingController::class, 'create'])->name('booking.create');

Route::get('booking/show/{id?}', [BookingController::class, 'show'])->name('booking.show');

Route::get('booking/download/{id}/{type}', [BookingController::class, 'download'])->name('booking.download');

Route::get('booking/intwallment_download/{id}', [BookingController::class, 'intwallment_download'])->name('booking.intwallment_download');

Route::get('booking/download_transfer_slip/{id}', [BookingController::class, 'download_transfer_slip'])->name('booking.download_transfer_slip');



// Route::get('booking/show/{id?}', [BookingController::class, 'create'])->name('booking.booking');
