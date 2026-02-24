<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    // Головна сторінка
    public function index()
    {
        // Вказуємо назву файлу resources/views/home.blade.php
        return view('home'); 
    }

    // Сторінка "Про проєкт"
    public function about()
    {
        // Вказуємо назву файлу resources/views/about.blade.php
        // (переконайтеся, що ви створили файл about.blade.php)
        return view('about');
    }
}