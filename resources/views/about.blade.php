@extends('layouts.app')

@section('title', 'Про проєкт')

@section('content')
    <h1 class="text-3xl font-bold mb-4">Про проєкт</h1>
    <p class="text-gray-700 mb-4">Дана система розроблена для автоматизації роботи туристичної фірми.</p>
    <p class="font-medium text-indigo-600">Виконавець: Томченко Владислав Русланович, студент 3 курсу.</p>
    <a href="{{ route('home') }}" class="mt-6 inline-block text-indigo-500 hover:underline">← Назад на головну</a>
@endsection