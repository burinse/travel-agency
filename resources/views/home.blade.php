@extends('layouts.app')

@section('title', 'Головна сторінка')

@section('content')
<div class="text-center py-20 bg-white rounded-3xl shadow-sm border border-gray-100 mt-10">
    <h1 class="text-5xl font-black text-gray-900 mb-6 tracking-tight">
        Вітаємо на сайті туристичної фірми!
    </h1>
    <p class="text-gray-500 text-xl mb-10 max-w-2xl mx-auto">
        Знайдіть тур своєї мрії разом з нами.
    </p>
    
    <div class="flex justify-center items-center gap-6">
        {{-- Синя кнопка для переходу до списку турів --}}
        <a href="{{ route('tours.public') }}" class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-bold text-lg hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 active:scale-95">
            Переглянути всі тури
        </a>
        
        {{-- Кнопка «Про проєкт» — тепер веде на сторінку tours/about.blade.php --}}
        <a href="{{ route('about') }}" class="border-2 border-gray-100 px-10 py-4 rounded-2xl font-bold text-lg hover:bg-gray-50 hover:border-gray-200 transition-all text-gray-600">
            Про проєкт
        </a>
    </div>
</div>
@endsection