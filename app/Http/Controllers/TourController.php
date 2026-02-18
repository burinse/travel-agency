<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TourController extends Controller
{
    // Статичний масив даних (імітація бази даних)
    private $tours = [
        1 => ['name' => 'Відпустка в Єгипті', 'price' => 25000, 'country' => 'Єгипет'],
        2 => ['name' => 'Weekend у Празі', 'price' => 12000, 'country' => 'Чехія'],
        3 => ['name' => 'Морський круїз', 'price' => 45000, 'country' => 'Італія'],
        4 => ['name' => 'Гірськолижна Туреччина', 'price' => 18000, 'country' => 'Туреччина'],
    ];

    // Список усіх турів
    public function index()
    {
        $output = "<h1>Список доступних турів</h1><ul>";
        foreach ($this->tours as $id => $tour) {
            $output .= "<li>
                            <a href='/tours/{$id}'>{$tour['name']}</a> — {$tour['price']} грн.
                        </li>";
        }
        $output .= "</ul><a href='/'>На головну</a>";
        
        return $output;
    }

    // Сторінка конкретного туру за ID
    public function show($id)
    {
        // Перевірка, чи існує тур з таким ID
        if (!array_key_exists($id, $this->tours)) {
            return "<h1>Тур не знайдено!</h1><a href='/tours'>Повернутися до списку</a>";
        }

        $tour = $this->tours[$id];

        return "<h1>Тур: {$tour['name']}</h1>
                <p><b>Країна:</b> {$tour['country']}</p>
                <p><b>Ціна:</b> {$tour['price']} грн.</p>
                <hr>
                <a href='/tours'>Назад до списку турів</a>";
    }
}