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

    public function show($id)
    {
        $tours = Tour::all();
        if (!isset($tours[$id])) abort(404);
        
        return view('admin.tours.show', ['tour' => $tours[$id], 'id' => $id]);
    }

    // РЕАЛЬНЕ ДОДАВАННЯ В СЕСІЮ
    public function store(Request $request)
    {
        $tours = Tour::all();

        // Генеруємо новий ID (максимальний існуючий + 1)
        $newId = count($tours) > 0 ? max(array_keys($tours)) + 1 : 1;

        $tours[$newId] = [
            'name' => $request->name,
            'country' => $request->country,
            'price' => $request->price,
            'desc' => 'Новий тур доданий через адмін-панель',
            'long_description' => 'Детальний опис буде додано пізніше.'
        ];

        session(['tours' => $tours]);

        return redirect()->route('admin.tours.index')
                         ->with('success', "Тур '{$request->name}' реально додано до списку!");
    }

    public function edit($id)
    {
        $tours = Tour::all();
        if (!isset($tours[$id])) abort(404);
        
        return view('admin.tours.edit', ['tour' => $tours[$id], 'id' => $id]);
    }

    // РЕАЛЬНЕ ОНОВЛЕННЯ В СЕСІЇ
    public function update(Request $request, $id)
    {
        $tours = Tour::all();

        if (isset($tours[$id])) {
            $tours[$id]['name'] = $request->name;
            $tours[$id]['country'] = $request->country;
            $tours[$id]['price'] = $request->price;
            
            session(['tours' => $tours]);
        }

        return redirect()->route('admin.tours.index')
                         ->with('success', "Тур №{$id} успішно оновлено!");
    }

    // РЕАЛЬНЕ ВИДАЛЕННЯ ІЗ СЕСІЇ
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