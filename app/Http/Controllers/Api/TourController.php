<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;

class TourController extends Controller
{
    // 1. Метод для отримання турів (з фільтрацією за категоріями)
    public function index(Request $request)
    {
        $query = Tour::query();

        // ВИКОНАННЯ ЗАВДАННЯ: Реалізуємо фільтрацію, якщо React присилає category_id
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $tours = $query->get(); // Отримуємо відфільтровані або всі тури
        return response()->json($tours, 200);
    }

    // 2. Метод для отримання одного туру за ID
    public function show($id)
    {
        $tour = Tour::find($id);

        if (!$tour) {
            return response()->json(['message' => 'Тур не знайдено'], 404);
        }

        return response()->json($tour, 200);
    }
}