<?php



namespace App\Http\Controllers;



use Illuminate\Http\Request;

use App\Models\Tour; // <--- Підключаємо єдине джерело



class TourController extends Controller

{

    public function index()

    {

        // Беремо дані з моделі

        return view('tours.index', ['tours' => Tour::all()]);

    }



    public function show($id)

    {

        $tours = Tour::all();



        if (!isset($tours[$id])) {

            abort(404, 'Тур не знайдено');

        }



        return view('tours.show', ['tour' => $tours[$id]]);

    }

}