@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-10">
    <h1 class="text-3xl font-black text-gray-900 mb-8">Управління турами</h1>

    {{-- Повідомлення про успішну дію (Flash-повідомлення) --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- 1. ФОРМА ШВИДКОГО ДОДАВАННЯ З ВАЛІДАЦІЄЮ --}}
    <div class="bg-white p-6 rounded-2xl shadow-xl mb-8 border border-gray-100">
        <h2 class="text-xl font-bold mb-4 text-gray-800">Швидке додавання</h2>
        <form action="{{ route('admin.tours.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-start">
                
                {{-- Поле Назва --}}
                <div>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Назва" 
                           class="w-full border @error('name') border-red-500 @else border-gray-200 @enderror p-2.5 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 transition">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Поле Країна --}}
                <div>
                    <input type="text" name="country" value="{{ old('country') }}" placeholder="Країна" 
                           class="w-full border @error('country') border-red-500 @else border-gray-200 @enderror p-2.5 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 transition">
                    @error('country')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Поле Ціна --}}
                <div>
                    <input type="text" name="price" value="{{ old('price') }}" placeholder="Ціна" 
                           class="w-full border @error('price') border-red-500 @else border-gray-200 @enderror p-2.5 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 transition">
                    @error('price')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="bg-indigo-600 text-white rounded-xl font-bold py-3 hover:bg-indigo-700 transition shadow-md">
                    + Додати
                </button>
            </div>
        </form>
    </div>

    {{-- 2. ТАБЛИЦЯ ТУРІВ --}}
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead class="bg-gray-50 uppercase text-xs font-bold text-gray-500">
                <tr>
                    <th class="px-6 py-4">ID</th>
                    <th class="px-6 py-4">Назва</th>
                    <th class="px-6 py-4">Країна</th>
                    <th class="px-6 py-4">Ціна</th>
                    <th class="px-6 py-4 text-right">Дії</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($tours as $id => $tour)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium text-gray-900">#{{ $id }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $tour['name'] }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $tour['country'] }}</td>
                    <td class="px-6 py-4 text-indigo-600 font-bold">{{ $tour['price'] }} грн</td>
                    <td class="px-6 py-4 text-right space-x-3">
                        <a href="{{ route('admin.tours.show', $id) }}" class="text-blue-600 hover:underline">Перегляд</a>
                        <a href="{{ route('admin.tours.edit', $id) }}" class="text-amber-600 hover:underline">Редагувати</a>
                        
                        <form action="{{ route('admin.tours.destroy', $id) }}" method="POST" class="inline">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Видалити цей тур?')">
                                Видалити
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection