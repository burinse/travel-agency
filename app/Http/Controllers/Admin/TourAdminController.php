<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TourAdminController extends Controller
{
    /**
     * ПУБЛІЧНИЙ МЕТОД: список турів для клієнтів
     */
    public function publicIndex()
    {
        return view('tours.index', ['tours' => Tour::all()]);
    }

    /**
     * АДМІНСЬКИЙ МЕТОД: таблиця турів для адміна
     */
    public function index()
    {
        // Прибираємо внутрішню перевірку, бо працює Middleware
        return view('admin.tours.index', ['tours' => Tour::all()]);
    }

    /**
     * ПУБЛІЧНИЙ МЕТОД: деталі туру
     */
    public function show($id)
    {
        $tours = session('tours', Tour::all());
        
        if (!isset($tours[$id])) {
            abort(404);
        }
        
        return view('tours.show', [
            'tour' => $tours[$id], 
            'id' => $id
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255|regex:/^[\pL\s\-]+$/u',
            'country' => 'required|string|min:2|regex:/^[\pL\s\-]+$/u',
            'price' => 'required|numeric|min:1',
        ], [
            'name.regex' => 'Назва не може містити цифри.',
            'country.regex' => 'Країна не може містити цифри.',
        ]);

        $currentTours = session('tours', Tour::all());
        $newId = count($currentTours) > 0 ? max(array_keys((array)$currentTours)) + 1 : 1;

        $newTour = [
            'name' => $validated['name'],
            'country' => $validated['country'],
            'price' => $validated['price'],
        ];

        $currentTours[$newId] = $newTour;
        session(['tours' => $currentTours]);

        return redirect()->route('admin.tours.index')
                         ->with('success', "Тур '{$validated['name']}' успішно додано!");
    }

    public function edit($id)
    {
        $tours = session('tours', Tour::all());
        if (!isset($tours[$id])) abort(404);
        
        return view('admin.tours.edit', ['tour' => $tours[$id], 'id' => $id]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255|regex:/^[\pL\s\-]+$/u',
            'country' => 'required|string|min:2|regex:/^[\pL\s\-]+$/u',
            'price' => 'required|numeric|min:1',
        ]);

        $currentTours = session('tours', Tour::all());
        if (isset($currentTours[$id])) {
            $currentTours[$id] = array_merge($currentTours[$id], $validated);
            session(['tours' => $currentTours]);
        }

        return redirect()->route('admin.tours.index')
                         ->with('success', "Тур №{$id} оновлено!");
    }

    public function destroy($id)
    {
        $currentTours = session('tours', Tour::all());

        if (isset($currentTours[$id])) {
            unset($currentTours[$id]);
            session(['tours' => $currentTours]);
        }

        return redirect()->route('admin.tours.index')
                         ->with('success', "Тур видалено!");
    }
}