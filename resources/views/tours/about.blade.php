@extends('layouts.app')

@section('title', 'Про проєкт')

@section('content')
<div class="max-w-4xl mx-auto mt-10">
    <div class="bg-white p-10 rounded-3xl shadow-sm border border-gray-100 text-center">
        <h1 class="text-4xl font-black text-gray-900 mb-6 tracking-tight">
            Про проєкт
        </h1>
        
        <div class="space-y-4 text-lg text-gray-600">
            <p>
                Дана система розроблена для автоматизації роботи туристичної фірми. 
                Вона дозволяє зручно переглядати доступні тури та керувати ними.
            </p>
            
            <div class="py-6 border-y border-gray-50 my-6">
                <p class="text-sm uppercase tracking-widest text-gray-400 font-bold mb-2">Виконавець</p>
                <p class="text-2xl font-bold text-indigo-600">
                    Томченко Владислав Русланович
                </p>
                <p class="text-gray-500">студент 3 курсу</p>
            </div>
        </div>

        <div class="mt-8">
            <a href="{{ route('home') }}" class="inline-flex items-center text-indigo-600 font-semibold hover:text-indigo-800 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Назад на головну
            </a>
        </div>
    </div>
</div>
@endsection