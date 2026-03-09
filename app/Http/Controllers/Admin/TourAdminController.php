<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;

class TourAdminController extends Controller
{
    public function index()
    {
        return view('admin.tours.index', ['tours' => Tour::all()]);
    }

    // Додаємо метод show, щоб виправити помилку зі скріншоту
    public function show($id)
    {
        $tours = Tour::all();
        if (!isset($tours[$id])) abort(404);
        
        return view('admin.tours.show', ['tour' => $tours[$id], 'id' => $id]);
    }

    public function store(Request $request)
    {
        // 1. Валідація з перевіркою на відсутність цифр у назві та країні
        $validated = $request->validate([
            // Regex дозволяє літери (включаючи укр), пробіли та дефіси. Забороняє цифри.
            'name' => 'required|string|min:3|max:255|regex:/^[\pL\s\-]+$/u',
            'country' => 'required|string|min:2|regex:/^[\pL\s\-]+$/u',
            'price' => 'required|numeric|min:1',
        ], [
            'name.required' => 'Назва туру є обов’язковою.',
            'name.regex' => 'Назва туру не може містити цифри.',
            'country.required' => 'Вкажіть країну.',
            'country.regex' => 'Назва країни не може містити цифри.',
            'price.numeric' => 'Ціна має бути числом.',
            'price.min' => 'Ціна повинна бути більше 0.',
        ]);

        $tours = Tour::all();
        $newId = count($tours) > 0 ? max(array_keys($tours)) + 1 : 1;

        $tours[$newId] = [
            'name' => $validated['name'],
            'country' => $validated['country'],
            'price' => $validated['price'],
            'desc' => 'Тур додано з посиленою валідацією',
            'long_description' => 'Детальний опис для валідованого туру.'
        ];

        session(['tours' => $tours]);

        return redirect()->route('admin.tours.index')
                         ->with('success', "Тур '{$validated['name']}' успішно перевірено та додано!");
    }

    public function edit($id)
    {
        $tours = Tour::all();
        if (!isset($tours[$id])) abort(404);
        
        return view('admin.tours.edit', ['tour' => $tours[$id], 'id' => $id]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255|regex:/^[\pL\s\-]+$/u',
            'country' => 'required|string|min:2|regex:/^[\pL\s\-]+$/u',
            'price' => 'required|numeric|min:1',
        ], [
            'name.regex' => 'Назва туру не може містити цифри.',
            'country.regex' => 'Назва країни не може містити цифри.',
        ]);

        $tours = Tour::all();

        if (isset($tours[$id])) {
            $tours[$id]['name'] = $validated['name'];
            $tours[$id]['country'] = $validated['country'];
            $tours[$id]['price'] = $validated['price'];
            
            session(['tours' => $tours]);
        }

        return redirect()->route('admin.tours.index')
                         ->with('success', "Дані туру №{$id} успішно оновлено!");
    }

    public function destroy($id)
    {
        $tours = Tour::all();

        if (isset($tours[$id])) {
            unset($tours[$id]);
            session(['tours' => $tours]);
        }

        return redirect()->route('admin.tours.index')
                         ->with('success', "Тур №{$id} видалено назавжди!");
    }
}