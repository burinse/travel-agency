@props(['title', 'price', 'description', 'id'])

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-shadow duration-300 flex flex-col h-full">
    <div class="p-6 flex flex-col flex-grow">
        <div class="flex justify-between items-start mb-3">
            <h3 class="text-xl font-bold text-gray-900 leading-tight">{{ $title }}</h3>
            <span class="bg-indigo-50 text-indigo-700 text-xs font-bold px-2.5 py-1 rounded-lg uppercase tracking-wider">
                Top
            </span>
        </div>
        
        <p class="text-gray-500 text-sm mb-6 flex-grow">
            {{ $description }}
        </p>

        <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-50">
            <div>
                <p class="text-xs text-gray-400 uppercase font-semibold">Ціна від</p>
                <p class="text-lg font-black text-indigo-600">{{ $price }} грн</p>
            </div>
            
            {{-- Замінюємо <button> на <a>, щоб посилання працювало --}}
            <a href="{{ route('tours.show', $id) }}" class="bg-gray-900 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-indigo-600 transition-colors">
                Детальніше
            </a>
        </div>
    </div>
</div>