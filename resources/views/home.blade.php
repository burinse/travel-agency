@extends('layouts.app')

@section('title', 'Головна сторінка')

@section('content')
<div class="text-center py-10 bg-white rounded-xl shadow-md border border-gray-100">
    <h1 class="text-4xl font-extrabold text-gray-900 mb-4">
        Вітаємо на сайті туристичної фірми!
    </h1>
    <p class="text-gray-600 text-lg mb-8">Знайдіть тур своєї мрії разом з нами.</p>
    
    <div class="flex justify-center flex-wrap gap-4">
        {{-- Кнопка перегляду турів для клієнтів --}}
        <a href="{{ route('tours.index') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
            Переглянути всі тури
        </a>
        
        {{-- Кнопка інформації про проект --}}
        <a href="{{ route('about') }}" class="border border-gray-300 px-6 py-2 rounded-lg hover:bg-gray-50 transition text-gray-700">
            Про проєкт
        </a>
    </div>
</div>
@endsection