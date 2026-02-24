@extends('layouts.app')

@section('title', 'Наші тури')

@section('content')
<div class="mb-10">
    <h1 class="text-4xl font-black text-gray-900 mb-2">Каталог турів</h1>
    <p class="text-gray-500">Знайдіть найкращі пропозиції для вашого відпочинку</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @foreach($tours as $id => $tour)
        <x-card 
            :id="$id" 
            :title="$tour['name']" 
            :price="$tour['price']" 
            :description="$tour['desc']" 
        />
    @endforeach
</div>

<div class="mt-12">
    <a href="{{ route('home') }}" class="text-indigo-600 hover:underline">← На головну</a>
</div>
@endsection