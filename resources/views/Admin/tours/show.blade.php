@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-10">
    <div class="bg-white p-8 rounded-3xl shadow-lg border border-gray-100">
        <h1 class="text-2xl font-black mb-4">Деталі туру (Адмін-панель)</h1>
        <hr class="mb-6">
        <div class="space-y-4">
            <p><span class="font-bold text-gray-400 uppercase text-xs">Назва:</span> <br> 
               <span class="text-xl font-bold text-gray-900">{{ $tour['name'] }}</span></p>
            <p><span class="font-bold text-gray-400 uppercase text-xs">Країна:</span> <br> 
               <span class="text-gray-600">{{ $tour['country'] }}</span></p>
            <p><span class="font-bold text-gray-400 uppercase text-xs">Ціна:</span> <br> 
               <span class="text-indigo-600 font-black text-2xl">{{ $tour['price'] }} грн</span></p>
        </div>
        <div class="mt-10">
            <a href="{{ route('admin.tours.index') }}" class="inline-block bg-gray-100 text-gray-600 px-6 py-3 rounded-xl font-bold hover:bg-gray-200 transition">
                ← Назад до таблиці
            </a>
        </div>
    </div>
</div>
@endsection