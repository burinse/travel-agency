<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Туристична фірма')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    <header class="bg-indigo-600 text-white shadow-lg p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">TourAgency</h1>
            <nav class="space-x-4">
                <a href="{{ url('/') }}" class="hover:underline">Головна</a>
                <a href="{{ url('/tours') }}" class="hover:underline">Тури</a>
            </nav>
        </div>
    </header>

    <main class="container mx-auto p-8 flex-grow">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-gray-400 text-center p-4">
        <p>&copy; 2026 Лабораторна робота Laravel</p>
    </footer>

</body>
</html>