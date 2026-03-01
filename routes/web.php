<?php

use Illuminate\Support\Facades\Route;
// Імпортуємо створені контролери
use App\Http\Controllers\MainController;
use App\Http\Controllers\TourController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Головна сторінка
Route::get('/', [MainController::class, 'index'])->name('home');

// Сторінка "Про проєкт"
Route::get('/about', [MainController::class, 'about'])->name('about');

// Каталог турів
Route::get('/tours', [TourController::class, 'index'])->name('tours.index');

// Детальна сторінка туру
Route::get('/tours/{id}', [TourController::class, 'show'])->name('tours.show');

use App\Http\Controllers\Admin\TourAdminController;

// Адмінська частина 
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('tours', TourAdminController::class);
});