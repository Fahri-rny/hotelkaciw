<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Hotel - HotelKu</title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    @vite('resources/css/app.css')
    
    <!-- Script untuk Dark Mode -->
    <script>
        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        }
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen transition-colors duration-500">
    
    <!-- Navigation -->
    <nav class="fixed w-full z-50 top-0 bg-white/90 dark:bg-gray-800/90 backdrop-blur-md border-b border-gray-200 dark:border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="/" class="text-2xl font-bold text-gray-900 dark:text-white">HotelKu</a>

                <!-- Navigation Items -->
                <div class="flex items-center space-x-4">
                    @guest
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">
                            Daftar
                        </a>
                    @endguest
                    
                    @auth
                        <span class="hidden sm:block text-sm text-gray-600 dark:text-gray-400">
                            Halo, {{ Auth::user()->name }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors">
                                Logout
                            </button>
                        </form>
                    @endauth
                    
                    <!-- Dark Mode Toggle -->
                    <button onclick="toggleTheme()" class="p-2 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                        <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>
    <div class="h-16"></div>

    <!-- Hero Section -->
    <header class="bg-blue-600 dark:bg-blue-900 text-white text-center py-24 px-4 transition-colors duration-500">
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4">
            Selamat Datang di HotelKu
        </h1>
        <p class="text-lg md:text-xl lg:text-2xl font-light max-w-2xl mx-auto">
            Platform reservasi hotel terpercaya untuk pengalaman menginap tak terlupakan.
        </p>
        <a href="#rooms" class="mt-8 inline-block px-8 py-3 text-lg font-semibold bg-white text-blue-600 rounded-lg hover:bg-gray-100 transition-colors">
            Lihat Kamar
        </a>
    </header>

    <!-- Daftar Kamar -->
    <section id="rooms" class="py-20 bg-white dark:bg-gray-800 transition-colors duration-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-12">Kamar Tersedia</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($rooms as $room)
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg shadow-lg overflow-hidden transition-all duration-300 transform hover:scale-105">
                    <div class="h-56 w-full relative">
                        <img src="{{ asset('storage/' . $room->images[0]) }}" alt="{{ $room->name }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/30"></div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold mb-2">{{ $room->name }}</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">{{ Str::limit($room->description, 100) }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xl font-bold text-blue-600">Rp. {{ number_format($room->price_per_night) }}</span>
                            <a href="{{ route('rooms.show', $room) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('components.footer')
</body>
</html>
```