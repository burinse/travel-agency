<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\TourAdminController;
use Illuminate\Support\Facades\Route;

// Головна та публічні сторінки
Route::get('/', function () { return view('home'); })->name('home');
Route::get('/about', function () { return view('tours.about'); })->name('about');
Route::get('/dashboard', function () { return redirect()->route('home'); })->name('dashboard');

Route::get('/tours', [TourAdminController::class, 'publicIndex'])->name('tours.public');
Route::get('/tours/{id}', [TourAdminController::class, 'show'])->name('tours.show');

// Захищені маршрути
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Адмін-панель (доступна лише для ttopboy228@gmail.com)
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('tours', TourAdminController::class);
    });

    // Профіль користувача
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';