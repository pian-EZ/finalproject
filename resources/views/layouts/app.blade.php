<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Jadwal Solat Travel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .islamic-gradient {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5caa 100%);
        }
        .nav-link-active {
            border-bottom: 3px solid #10b981;
            color: #10b981;
        }
        .prayer-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .prayer-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .compass-container {
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: conic-gradient(
                from 0deg,
                #10b981 0deg,
                #059669 90deg,
                #10b981 180deg,
                #059669 270deg,
                #10b981 360deg
            );
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .compass-center {
            width: 200px;
            height: 200px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .needle {
            width: 8px;
            height: 150px;
            background: linear-gradient(to top, #ef4444 50%, #fbbf24 50%);
            border-radius: 10px;
            position: absolute;
            transform-origin: bottom center;
            transition: transform 0.3s ease;
        }
        .map-container {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
    </style>
    @yield('styles')
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="islamic-gradient text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-mosque text-2xl"></i>
                    <span class="text-xl font-bold">Jadwal Solat Travel</span>
                </div>
                <div class="hidden md:flex space-x-1">
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded hover:bg-opacity-80 {{ request()->routeIs('home') ? 'nav-link-active' : '' }}">
                        <i class="fas fa-home mr-2"></i>Beranda
                    </a>
                    <a href="{{ route('prayer-times') }}" class="px-4 py-2 rounded hover:bg-opacity-80 {{ request()->routeIs('prayer-times') ? 'nav-link-active' : '' }}">
                        <i class="fas fa-clock mr-2"></i>Jadwal Solat
                    </a>
                    <a href="https://qiblafinder.withgoogle.com/intl/en/desktop" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded hover:bg-opacity-80">
                        <i class="fas fa-compass mr-2"></i>Kompas Kiblat
                    </a>
                    <a href="{{ route('halal-food') }}" class="px-4 py-2 rounded hover:bg-opacity-80 {{ request()->routeIs('halal-food') ? 'nav-link-active' : '' }}">
                        <i class="fas fa-utensils mr-2"></i>Makanan Halal
                    </a>
                    <a href="{{ route('quran') }}" class="px-4 py-2 rounded hover:bg-opacity-80 {{ request()->routeIs('quran') ? 'nav-link-active' : '' }}">
                        <i class="fas fa-book mr-2"></i>Al-Quran Digital
                    </a>
                </div>
                <button id="menuBtn" class="md:hidden text-white">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden pb-4 space-y-2">
                <a href="{{ route('home') }}" class="block px-4 py-2 rounded hover:bg-opacity-80">
                    <i class="fas fa-home mr-2"></i>Beranda
                </a>
                <a href="{{ route('prayer-times') }}" class="block px-4 py-2 rounded hover:bg-opacity-80">
                    <i class="fas fa-clock mr-2"></i>Jadwal Solat
                </a>
                <a href="https://qiblafinder.withgoogle.com/intl/en/desktop" target="_blank" rel="noopener noreferrer" class="block px-4 py-2 rounded hover:bg-opacity-80">
                    <i class="fas fa-compass mr-2"></i>Kompas Kiblat
                </a>
                <a href="{{ route('halal-food') }}" class="block px-4 py-2 rounded hover:bg-opacity-80">
                    <i class="fas fa-utensils mr-2"></i>Makanan Halal
                </a>
                <a href="{{ route('quran') }}" class="block px-4 py-2 rounded hover:bg-opacity-80">
                    <i class="fas fa-book mr-2"></i>Al-Quran Digital
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="islamic-gradient text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="font-bold mb-4 text-lg">Tentang Kami</h3>
                    <p class="text-gray-200">Jadwal Solat Travel membantu umat muslim menemukan waktu solat di mana pun mereka berada, dengan fitur kompas kiblat dan panduan makanan halal.</p>
                </div>
                <div>
                    <h3 class="font-bold mb-4 text-lg">Fitur</h3>
                    <ul class="space-y-2 text-gray-200">
                        <li>📱 Jadwal Solat Otomatis</li>
                        <li>🧭 Kompas Arah Kiblat</li>
                        <li>🍽️ Locator Makanan Halal</li>
                        <li>📖 Al-Quran Digital</li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold mb-4 text-lg">Kontak</h3>
                    <p class="text-gray-200">
                        <i class="fas fa-envelope mr-2"></i>info@jadwalsolattravel.com<br>
                        <i class="fas fa-phone mr-2"></i>+62 xxx xxxx xxxx<br>
                        <i class="fas fa-map-marker-alt mr-2"></i>Indonesia
                    </p>
                </div>
            </div>
            <div class="border-t border-gray-400 mt-8 pt-8 text-center text-gray-200">
                <p>&copy; 2026 Jadwal Solat Travel. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        
        menuBtn?.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>

    @yield('scripts')
</body>
</html>
