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
Route::get('/', [MainController::class, 'index']);

// Сторінка "Про проєкт"
Route::get('/about', [MainController::class, 'about']);

// Каталог об'єктів (Тури)
Route::get('/tours', [TourController::class, 'index']);

// Сторінка конкретного об'єкту (за ID)
Route::get('/tours/{id}', [TourController::class, 'show']);