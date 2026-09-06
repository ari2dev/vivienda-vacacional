<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use App\Models\Reservation;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;

Route::get('/', function () {
    $bookedDates = collect();
    $galleryImages = collect();

    // Apuntamos a la carpeta real dentro del storage público de Laravel
    $imageDirectory = storage_path('app/public/images');

    if (File::isDirectory($imageDirectory)) {
        $galleryImages = collect(File::files($imageDirectory))
            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp', 'avif', 'heic']))
            ->sortBy(fn ($file) => $file->getFilename())
            // Como están en storage/app/public/images, la ruta web pública es storage/images/nombre.jpg
            ->map(fn ($file) => 'storage/images/' . $file->getFilename())
            ->values();
    }

    if (Schema::hasTable('reservations')) {
        $bookedDates = Reservation::query()->whereNotNull('check_in')->whereNotNull('check_out')->get()->flatMap(function (Reservation $reservation) {
            return collect(CarbonPeriod::create($reservation->check_in, $reservation->check_out->copy()->subDay()))->map(fn ($date) => Carbon::parse((string) $date)->format('Y-m-d'));
        })->values();
    }

    return view('welcome', compact('bookedDates', 'galleryImages'));
});

Route::get('/dashboard', function () {
    return redirect()->route('admin.reservations');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/guest/{token}', [ReservationController::class, 'showGuestForm'])->name('guest.form');
Route::post('/guest/{token}', [ReservationController::class, 'storeGuest'])->name('guest.store');
Route::post('/request-reservation', [ReservationController::class, 'requestFromWebsite'])->name('reservation.request');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin/reservations', [ReservationController::class, 'index'])->name('admin.reservations');
    Route::post('/admin/reservations', [ReservationController::class, 'store'])->name('admin.reservations.store');
    Route::get('/admin/guests/{guest}/dni/{side}', [ReservationController::class, 'downloadDni'])->name('admin.guests.dni');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
