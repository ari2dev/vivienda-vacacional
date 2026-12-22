<?php

use App\Http\Controllers\BookingCalendarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return redirect()->route('admin.reservations');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/guest/{token}', [ReservationController::class, 'showGuestForm'])->name('guest.form');
Route::post('/guest/{token}', [ReservationController::class, 'storeGuest'])->name('guest.store');
Route::post('/request-reservation', [ReservationController::class, 'requestFromWebsite'])->name('reservation.request');
Route::get('/calendario/{token}.ics', [BookingCalendarController::class, 'export'])->name('calendar.feed');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin/reservations', [ReservationController::class, 'index'])->name('admin.reservations');
    Route::post('/admin/reservations', [ReservationController::class, 'store'])->name('admin.reservations.store');
    Route::patch('/admin/reservations/{reservation}/confirm', [ReservationController::class, 'confirm'])->name('admin.reservations.confirm');
    Route::delete('/admin/reservations/{reservation}', [ReservationController::class, 'reject'])->name('admin.reservations.reject');
    Route::post('/admin/booking/sync', [BookingCalendarController::class, 'sync'])->name('admin.booking.sync');
    Route::get('/admin/guests/{guest}/dni/{side}', [ReservationController::class, 'downloadDni'])->name('admin.guests.dni');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
