<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;

class TourController extends Controller
{
    // Метод для отримання всіх турів
    public function index()
    {
        $tours = Tour::all(); // Отримуємо всі тури з бази
        return response()->json($tours, 200);
    }

    // Метод для отримання одного туру
    public function show($id)
    {
        $tour = Tour::find($id); // Шукаємо тур за ID

        if (!$tour) {
            return response()->json(['message' => 'Тур не знайдено'], 404);
        }

        return response()->json($tour, 200);
    }
}