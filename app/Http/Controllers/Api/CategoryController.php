<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category; // Модель, яка працює з таблицею категорій
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Отримуємо всі категорії з бази даних
        $categories = Category::all();

        // Відправляємо їх у React у форматі JSON
        return response()->json($categories, 200);
    }
}