@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-lg border border-gray-100">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 text-center">Редагування туру #{{ $id }}</h1>
    
    <form action="{{ route('admin.tours.update', $id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Назва туру</label>
            <input type="text" name="name" value="{{ $tour['name'] }}" class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Країна</label>
                <input type="text" name="country" value="{{ $tour['country'] }}" class="w-full border p-2 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ціна (грн)</label>
                <input type="number" name="price" value="{{ $tour['price'] }}" class="w-full border p-2 rounded-lg">
            </div>
        </div>

        <div class="pt-4 flex justify-between items-center">
            <a href="{{ route('admin.tours.index') }}" class="text-gray-500 hover:underline">Скасувати</a>
            <button type="submit" class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition shadow-md">
                Зберегти зміни
            </button>
        </div>
    </form>
</div>
@endsection