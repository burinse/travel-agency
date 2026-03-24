<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TourController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Тут реєструються API маршрути для твого проєкту. 
| Префікс "/api" додається автоматично.
*/

// 1. Отримання списку всіх турів (GET http://127.0.0.1:8000/api/tours)
Route::get('/tours', [TourController::class, 'index']);

// 2. Отримання одного туру за ID (GET http://127.0.0.1:8000/api/tours/{id})
Route::get('/tours/{id}', [TourController::class, 'show']);