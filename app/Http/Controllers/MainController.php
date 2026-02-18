<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    // Головна сторінка
    public function index()
    {
        return "<h1>Вітаємо на сайті туристичної фірми!</h1>
                <p>Знайдіть тур своєї мрії разом з нами.</p>
                <ul>
                    <li><a href='/tours'>Переглянути всі тури</a></li>
                    <li><a href='/about'>Про проєкт</a></li>
                </ul>";
    }

    // Сторінка "Про проєкт"
    public function about()
    {
        return "<h1>Про проєкт</h1>
                <p>Дана система розроблена для автоматизації роботи туристичної фірми.</p>
                <p>Виконавець: Томченко Владислав Русланович, студент 3 курсу.</p>
                <a href='/'>Назад на головну</a>";
    }
}