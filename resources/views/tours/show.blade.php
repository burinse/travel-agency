@extends('layouts.app')

@section('title', $tour['name'])

@section('content')
<div class="max-w-4xl mx-auto py-8">
    {{-- Основна картка туру --}}
    <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden relative">
        <div class="p-8 md:p-12">
            <h1 class="text-4xl font-black text-gray-900 mb-2">{{ $tour['name'] }}</h1>
            <p class="text-indigo-600 font-bold mb-8 uppercase tracking-widest text-sm">Країна: {{ $tour['country'] }}</p>
            
            <div class="prose max-w-none text-gray-600 mb-10 text-lg leading-relaxed">
                {{-- Перевірка на випадок, якщо long_description порожній --}}
                {{ $tour['long_description'] ?? 'Детальний опис цього туру згодом з\'явиться на сайті. Очікуйте на оновлення!' }}
            </div>

            <div class="flex items-center justify-between p-8 bg-gray-50 rounded-2xl border border-gray-100">
                <div>
                    <p class="text-sm text-gray-400 uppercase font-bold mb-1">Ціна туру</p>
                    <span class="text-3xl font-black text-indigo-600">{{ $tour['price'] }} грн</span>
                </div>
                {{-- Кнопка, яка відкриває модальне вікно --}}
                <button onclick="toggleModal(true)" class="bg-indigo-600 text-white px-10 py-4 rounded-xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100">
                    Забронювати зараз
                </button>
            </div>
        </div>
    </div>

    {{-- ТУТ ВИПРАВЛЕНО: веде на публічний список, а не в адмінку --}}
    <a href="{{ route('tours.public') }}" class="inline-block mt-8 text-gray-400 hover:text-indigo-600 transition-colors ml-4">
        ← Повернутися до списку турів
    </a>
</div>

{{-- МОДАЛЬНЕ ВІКНО --}}
<div id="bookingModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="toggleModal(false)"></div>
    
    <div class="relative bg-white w-full max-w-lg rounded-3xl shadow-2xl p-8 transform transition-all">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-black text-gray-900">Бронювання туру</h2>
            <button onclick="toggleModal(false)" class="text-gray-400 hover:text-gray-600 text-2xl font-bold transition-colors">&times;</button>
        </div>

        <form action="#" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-1">Ім'я</label>
                    <input type="text" id="user_name" placeholder="Олександр" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-1">Прізвище</label>
                    <input type="text" id="user_surname" placeholder="Коваленко" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 outline-none transition-all">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-1">Контактний телефон</label>
                <input type="tel" id="user_phone" placeholder="+380..." class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 outline-none transition-all">
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-1">Кількість людей</label>
                    <select class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 outline-none transition-all">
                        <option>1 особа</option>
                        <option selected>2 особи</option>
                        <option>3+ особи</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-1">Дата виїзду</label>
                    <input type="date" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 outline-none transition-all">
                </div>
            </div>

            <button type="button" onclick="confirmBooking()" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-bold text-lg hover:bg-indigo-700 transition shadow-xl shadow-indigo-100 mt-4 active:scale-[0.98]">
                Підтвердити замовлення
            </button>
        </form>
    </div>
</div>

<script>
    function toggleModal(show) {
        const modal = document.getElementById('bookingModal');
        if (show) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        } else {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }

    function confirmBooking() {
        const name = document.getElementById('user_name').value;
        const surname = document.getElementById('user_surname').value;
        const phone = document.getElementById('user_phone').value;

        if(!name || !surname || !phone) {
            alert('Будь ласка, заповніть Ім\'я, Прізвище та Номер телефону!');
            return;
        }

        alert('🎉 Дякуємо, ' + name + ' ' + surname + '! Ваше бронювання на тур "{{ $tour['name'] }}" успішно оформлено. Очікуйте на дзвінок менеджера!');
        toggleModal(false);
    }
</script>
@endsection