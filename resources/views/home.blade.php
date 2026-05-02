@extends('layouts.app')

@section('title', 'Beranda - Jadwal Solat Travel')

@section('content')
<div class="min-h-full">
    <!-- Hero Section -->
    <div class="islamic-gradient text-white rounded-lg shadow-lg mb-12 p-12">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                <i class="fas fa-mosque mb-4"></i> Jadwal Solat Travel
            </h1>
            <p class="text-xl text-gray-100 mb-6">
                Solusi lengkap untuk umat muslim yang berperjalanan. Temukan jadwal solat, arah kiblat, dan makanan halal di negara manapun Anda berada.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('prayer-times') }}" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                    <i class="fas fa-clock mr-2"></i>Lihat Jadwal Solat
                </a>
                <a href="{{ route('qiblah') }}" class="border-2 border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition">
                    <i class="fas fa-compass mr-2"></i>Cari Arah Kiblat
                </a>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
            <div class="text-4xl text-blue-600 mb-4">⏰</div>
            <h3 class="text-xl font-bold mb-2">Jadwal Solat</h3>
            <p class="text-gray-600">Dapatkan jadwal sholat yang akurat untuk kota-kota besar di berbagai negara.</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
            <div class="text-4xl text-blue-600 mb-4">🧭</div>
            <h3 class="text-xl font-bold mb-2">Kompas Kiblat</h3>
            <p class="text-gray-600">Temukan arah kiblat yang tepat menggunakan GPS dan kompas digital.</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
            <div class="text-4xl text-blue-600 mb-4">🍽️</div>
            <h3 class="text-xl font-bold mb-2">Makanan Halal</h3>
            <p class="text-gray-600">Cari restoran dan tempat makan halal di sekitar Anda dengan Google Maps.</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
            <div class="text-4xl text-blue-600 mb-4">📖</div>
            <h3 class="text-xl font-bold mb-2">Al-Quran Digital</h3>
            <p class="text-gray-600">Akses Al-Quran online lengkap dengan terjemahan dan bacaan MP3.</p>
        </div>
    </div>

    <!-- Countries Section -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-12">
        <h2 class="text-3xl font-bold mb-6">Negara yang Didukung</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="flex items-center space-x-3 p-4 bg-gray-50 rounded-lg">
                <span class="text-2xl">🇯🇵</span>
                <div>
                    <h4 class="font-bold">Jepang</h4>
                    <p class="text-sm text-gray-600">Tokyo</p>
                </div>
            </div>
            <div class="flex items-center space-x-3 p-4 bg-gray-50 rounded-lg">
                <span class="text-2xl">🇩🇪</span>
                <div>
                    <h4 class="font-bold">Jerman</h4>
                    <p class="text-sm text-gray-600">Berlin</p>
                </div>
            </div>
            <div class="flex items-center space-x-3 p-4 bg-gray-50 rounded-lg">
                <span class="text-2xl">🇺🇸</span>
                <div>
                    <h4 class="font-bold">Amerika</h4>
                    <p class="text-sm text-gray-600">New York</p>
                </div>
            </div>
            <div class="flex items-center space-x-3 p-4 bg-gray-50 rounded-lg">
                <span class="text-2xl">🇲🇽</span>
                <div>
                    <h4 class="font-bold">Meksiko</h4>
                    <p class="text-sm text-gray-600">Mexico City</p>
                </div>
            </div>
            <div class="flex items-center space-x-3 p-4 bg-gray-50 rounded-lg">
                <span class="text-2xl">🇷🇺</span>
                <div>
                    <h4 class="font-bold">Rusia</h4>
                    <p class="text-sm text-gray-600">Moscow</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-green-400 to-blue-500 text-white rounded-lg shadow-lg p-12 text-center">
        <h2 class="text-3xl font-bold mb-4">Siap Memulai?</h2>
        <p class="text-lg mb-8">Jangan lewatkan waktu solat Anda, apapun di mana Anda berada di dunia.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('prayer-times') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition">
                Mulai Sekarang
            </a>
            <a href="{{ route('halal-food') }}" class="border-2 border-white px-8 py-3 rounded-lg font-bold hover:bg-white hover:text-blue-600 transition">
                Temukan Makanan Halal
            </a>
        </div>
    </div>
</div>
@endsection
