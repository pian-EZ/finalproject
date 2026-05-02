@extends('layouts.app')

@section('title', 'Jadwal Solat - Jadwal Solat Travel')

@section('content')
<div class="min-h-screen">
    <div class="mb-8">
        <h1 class="text-4xl font-bold mb-2 text-gray-800">
            <i class="fas fa-clock text-blue-600 mr-3"></i>Jadwal Solat
        </h1>
        <p class="text-gray-600">Temukan waktu solat yang akurat untuk lokasi Anda</p>
    </div>

    <!-- Country Selector -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <label class="block text-sm font-semibold mb-3">Pilih Negara:</label>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
            @foreach($countries as $c)
                <a href="{{ route('prayer-times', ['country' => $c]) }}" 
                   class="p-4 rounded-lg text-center font-semibold transition-all {{ $country === $c ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    @switch($c)
                        @case('japan')
                            🇯🇵 Jepang
                            @break
                        @case('germany')
                            🇩🇪 Jerman
                            @break
                        @case('usa')
                            🇺🇸 Amerika
                            @break
                        @case('mexico')
                            🇲🇽 Meksiko
                            @break
                        @case('russia')
                            🇷🇺 Rusia
                            @break
                    @endswitch
                </a>
            @endforeach
        </div>
    </div>

    <!-- Prayer Times Display -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <div class="mb-8">
            <h2 class="text-3xl font-bold mb-2">{{ $prayerInfo['city'] }}</h2>
            <p class="text-gray-600">Zona Waktu: {{ $prayerInfo['timezone'] }}</p>
        </div>

        <!-- Prayer Times Cards -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <!-- Fajr -->
            <div class="prayer-card bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-lg p-6 border-2 border-indigo-200">
                <div class="flex items-center mb-3">
                    <i class="fas fa-sun text-3xl text-indigo-600 mr-3"></i>
                    <div>
                        <p class="text-sm text-gray-600">Subuh</p>
                        <h3 class="text-lg font-bold text-gray-800">Fajr</h3>
                    </div>
                </div>
                <p class="text-4xl font-bold text-indigo-600">{{ $prayerInfo['times']['fajr'] }}</p>
                <p class="text-xs text-gray-600 mt-2">Mulai: {{ $prayerInfo['times']['fajr'] }}</p>
            </div>

            <!-- Dhuhr -->
            <div class="prayer-card bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-lg p-6 border-2 border-yellow-200">
                <div class="flex items-center mb-3">
                    <i class="fas fa-sun text-3xl text-yellow-600 mr-3"></i>
                    <div>
                        <p class="text-sm text-gray-600">Dzuhur</p>
                        <h3 class="text-lg font-bold text-gray-800">Dhuhr</h3>
                    </div>
                </div>
                <p class="text-4xl font-bold text-yellow-600">{{ $prayerInfo['times']['dhuhr'] }}</p>
                <p class="text-xs text-gray-600 mt-2">Mulai: {{ $prayerInfo['times']['dhuhr'] }}</p>
            </div>

            <!-- Asr -->
            <div class="prayer-card bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-6 border-2 border-orange-200">
                <div class="flex items-center mb-3">
                    <i class="fas fa-cloud-sun text-3xl text-orange-600 mr-3"></i>
                    <div>
                        <p class="text-sm text-gray-600">Ashar</p>
                        <h3 class="text-lg font-bold text-gray-800">Asr</h3>
                    </div>
                </div>
                <p class="text-4xl font-bold text-orange-600">{{ $prayerInfo['times']['asr'] }}</p>
                <p class="text-xs text-gray-600 mt-2">Mulai: {{ $prayerInfo['times']['asr'] }}</p>
            </div>

            <!-- Maghrib -->
            <div class="prayer-card bg-gradient-to-br from-red-50 to-red-100 rounded-lg p-6 border-2 border-red-200">
                <div class="flex items-center mb-3">
                    <i class="fas fa-moon text-3xl text-red-600 mr-3"></i>
                    <div>
                        <p class="text-sm text-gray-600">Maghrib</p>
                        <h3 class="text-lg font-bold text-gray-800">Maghrib</h3>
                    </div>
                </div>
                <p class="text-4xl font-bold text-red-600">{{ $prayerInfo['times']['maghrib'] }}</p>
                <p class="text-xs text-gray-600 mt-2">Mulai: {{ $prayerInfo['times']['maghrib'] }}</p>
            </div>

            <!-- Isha -->
            <div class="prayer-card bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-6 border-2 border-purple-200">
                <div class="flex items-center mb-3">
                    <i class="fas fa-star text-3xl text-purple-600 mr-3"></i>
                    <div>
                        <p class="text-sm text-gray-600">Isya</p>
                        <h3 class="text-lg font-bold text-gray-800">Isha</h3>
                    </div>
                </div>
                <p class="text-4xl font-bold text-purple-600">{{ $prayerInfo['times']['isha'] }}</p>
                <p class="text-xs text-gray-600 mt-2">Mulai: {{ $prayerInfo['times']['isha'] }}</p>
            </div>
        </div>
    </div>

    <!-- Location Information -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold mb-4">
                <i class="fas fa-info-circle text-blue-600 mr-2"></i>Informasi Lokasi
            </h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Kota</p>
                    <p class="font-semibold">{{ $prayerInfo['city'] }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Koordinat</p>
                    <p class="font-semibold">{{ $prayerInfo['coordinates']['lat'] }}, {{ $prayerInfo['coordinates']['lng'] }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Zona Waktu</p>
                    <p class="font-semibold">{{ $prayerInfo['timezone'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-blue-50 rounded-lg shadow-md p-6 border-l-4 border-blue-600">
            <h3 class="text-xl font-bold mb-4">
                <i class="fas fa-lightbulb text-yellow-600 mr-2"></i>Tips Penting
            </h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li><i class="fas fa-check text-green-600 mr-2"></i>Waktu yang ditampilkan adalah waktu lokal setempat</li>
                <li><i class="fas fa-check text-green-600 mr-2"></i>Pastikan lokasi GPS Anda akurat untuk hasil terbaik</li>
                <li><i class="fas fa-check text-green-600 mr-2"></i>Gunakan kompas kiblat untuk menentukan arah sholat</li>
                <li><i class="fas fa-check text-green-600 mr-2"></i>Cari masjid terdekat di sekitar lokasi Anda</li>
            </ul>
        </div>
    </div>
</div>
@endsection
