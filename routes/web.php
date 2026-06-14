<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookingController::class, 'landing'])->name('home');
Route::get('/home', function () {
    return redirect()->to('/');
})->name('home.redirect');

Route::prefix('booking')->name('booking.')->group(function () {
    Route::get('/', [BookingController::class, 'create'])->name('create');
    Route::post('/', [BookingController::class, 'store'])->name('store');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $bookings = Auth::check()
            ? Booking::where('user_id', Auth::id())
                ->with(['service', 'barber'])
                ->latest()
                ->get()
            : collect();

        return view('dashboard', compact('bookings'));
    })->name('dashboard');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [BookingController::class, 'admin'])->name('admin.dashboard');
    Route::get('/admin/bookings', [BookingController::class, 'bookingsIndex'])->name('admin.bookings.index');
    Route::get('/admin/reports', [BookingController::class, 'financeReport'])->name('admin.reports.index');
    Route::get('/admin/settings', [SettingController::class, 'index'])->name('admin.settings.index');
    Route::post('/admin/settings', [SettingController::class, 'update'])->name('admin.settings.update');
    Route::post('/admin/services', [BookingController::class, 'storeService'])->name('admin.services.store');
    Route::patch('/admin/services/{service}', [BookingController::class, 'updateService'])->name('admin.services.update');
    Route::post('/admin/barbers', [BookingController::class, 'storeBarber'])->name('admin.barbers.store');
    Route::patch('/admin/barbers/{barber}', [BookingController::class, 'updateBarber'])->name('admin.barbers.update');
    Route::post('/admin/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('admin.bookings.status');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    // Jalur rute untuk ke halaman edit terpisah
    Route::get('/admin/services/{service}/edit', [BookingController::class, 'editService'])->name('admin.services.edit');
    Route::get('/admin/barbers/{barber}/edit', [BookingController::class, 'editBarber'])->name('admin.barbers.edit');
    
    // Jalur proses update data (Tetap sama)
    Route::put('/admin/services/{service}', [BookingController::class, 'updateService'])->name('admin.services.update');
    Route::put('/admin/barbers/{barber}', [BookingController::class, 'updateBarber'])->name('admin.barbers.update');
});

require __DIR__.'/auth.php';
