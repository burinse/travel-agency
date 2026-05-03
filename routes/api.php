<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TourController;
use App\Http\Controllers\Api\CategoryController; // Додаємо цей імпорт

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// 1. Отримання списку турів (підтримує фільтрацію, якщо додати логіку в контролер)
// GET http://127.0.0.1:8000/api/tours
Route::get('/tours', [TourController::class, 'index']);

// 2. Отримання одного туру за ID
// GET http://127.0.0.1:8000/api/tours/{id}
Route::get('/tours/{id}', [TourController::class, 'show']);

// 3. НОВЕ: Отримання списку категорій для фільтра (згідно із завданням)
// GET http://127.0.0.1:8000/api/categories
Route::get('/categories', [CategoryController::class, 'index']);