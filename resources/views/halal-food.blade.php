@extends('layouts.app')

@section('title', 'Makanan Halal Terdekat - Jadwal Solat Travel')

@section('content')
<div class="min-h-screen">
    <div class="mb-8">
        <h1 class="text-4xl font-bold mb-2 text-gray-800">
            <i class="fas fa-utensils text-blue-600 mr-3"></i>Makanan Halal Terdekat
        </h1>
        <p class="text-gray-600">Temukan restoran dan tempat makan halal di sekitar Anda</p>
    </div>

    <!-- Country Selector -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <label class="block text-sm font-semibold mb-3">Pilih Negara:</label>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
            @foreach($countries as $c)
                <a href="{{ route('halal-food', ['country' => $c]) }}" 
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

    <!-- Places List with Maps -->
    <div class="space-y-8">
        @foreach($places as $index => $place)
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                    <!-- Map Section -->
                    <div class="map-container h-80">
                        @if($place['name'] === 'Wagyu (Halal) Ramen Noodle Shinjuku Kabuki Restaurant')
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12147.520615690846!2d139.68505182431787!3d35.696538864858965!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x60188f57c1327ceb%3A0xac971a3c16c04fe0!2zV2FneXUgKEhhbGFsKSBSYW1lbiBOb29kbGUgU2hpbmp1a3UgS2FidWtpIFJlc3RhdXJhbnQg5ZKM54mbIOaWsOWuvyDmi4npnaIg6aSQ5Y6F!5e0!3m2!1sid!2sid!4v1777692645256!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        @elseif($place['name'] === 'Tokyo Chinese Muslim Restaurant')
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d207374.448535772!2d139.63355963896515!3d35.6960617168288!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x601889286f3caa51%3A0x18ac064657714721!2sTokyo%20Chinese%20Muslim%20Restaurant!5e0!3m2!1sid!2sid!4v1777693005803!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                
                        @elseif($place['name'] === 'Osaka Spice & Halal Food')
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d22070.916771068514!2d135.48199040234022!3d34.68344718641984!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6000e68e391a4b6d%3A0x1893c81ffe55a4ce!2sOsaka%20Spice%20%26%20Halal%20Food.!5e0!3m2!1sid!2sid!4v1777693326094!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                
                        @else
                            <iframe
                                width="100%"
                                height="100%"
                                frameborder="0"
                                style="border:0"
                                src="https://maps.google.com/maps?q={{ urlencode($place['address']) }}&t=&z=14&ie=UTF8&iwloc=&output=embed"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        @endif
                    </div>

                    <!-- Information Section -->
                    <div class="p-8 flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-800">{{ $place['name'] }}</h3>
                                    <p class="text-gray-600 mt-1">
                                        <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>{{ $place['location'] }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <div class="flex items-center space-x-1 mb-2">
                                        @for($i = 0; $i < 5; $i++)
                                            @if($i < floor($place['rating']))
                                                <i class="fas fa-star text-yellow-400"></i>
                                            @elseif($i < $place['rating'])
                                                <i class="fas fa-star-half-alt text-yellow-400"></i>
                                            @else
                                                <i class="far fa-star text-gray-300"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <p class="text-sm text-gray-600">{{ $place['rating'] }}/5</p>
                                </div>
                            </div>

                            <div class="bg-gray-50 rounded-lg p-4 mb-4 space-y-3">
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Alamat Lengkap:</p>
                                    <p class="text-gray-800 font-semibold">{{ $place['address'] }}</p>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-600">Latitude:</p>
                                        <p class="font-mono text-sm text-gray-800">{{ $place['lat'] }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Longitude:</p>
                                        <p class="font-mono text-sm text-gray-800">{{ $place['lng'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex space-x-3">
                            <a href="https://www.google.com/maps/place/{{ $place['lat'] }},{{ $place['lng'] }}" 
                               target="_blank" 
                               class="flex-1 bg-blue-600 text-white px-4 py-3 rounded-lg font-semibold hover:bg-blue-700 transition text-center">
                                <i class="fas fa-directions mr-2"></i>Lihat di Maps
                            </a>
                            <a href="https://www.google.com/maps/place/{{ $place['lat'] }},{{ $place['lng'] }}" 
                               target="_blank" 
                               class="flex-1 bg-green-600 text-white px-4 py-3 rounded-lg font-semibold hover:bg-green-700 transition text-center">
                                <i class="fas fa-location-dot mr-2"></i>Navigasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Tips Section -->
    <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-green-50 rounded-lg shadow-md p-6 border-l-4 border-green-600">
            <h3 class="text-xl font-bold mb-4">
                <i class="fas fa-check-circle text-green-600 mr-2"></i>Restoran Halal Terpercaya
            </h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li>✓ Memiliki sertifikat halal resmi</li>
                <li>✓ Memasak tanpa bahan-bahan yang haram</li>
                <li>✓ Tidak menggunakan minyak babi atau alkohol</li>
                <li>✓ Disediakan oleh pemilik atau karyawan muslim</li>
                <li>✓ Dilayani dengan standar kebersihan tinggi</li>
            </ul>
        </div>

        <div class="bg-blue-50 rounded-lg shadow-md p-6 border-l-4 border-blue-600">
            <h3 class="text-xl font-bold mb-4">
                <i class="fas fa-lightbulb text-blue-600 mr-2"></i>Tips Mencari Makanan Halal
            </h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li>💡 Cari tanda "Halal" atau segel halal di tempat makan</li>
                <li>💡 Tanyakan kepada pemilik tentang bahan-bahan yang digunakan</li>
                <li>💡 Gunakan aplikasi halal atau website untuk verifikasi</li>
                <li>💡 Minta rekomendasi dari komunitas muslim lokal</li>
                <li>💡 Periksa menu untuk produk yang pasti halal (sayuran, buah, dll)</li>
            </ul>
        </div>
    </div>
</div>

<script>
    // Optional: Add interactivity for map
    document.addEventListener('DOMContentLoaded', () => {
        // Auto-scroll to first map if needed
        console.log('Halal Food page loaded successfully');
    });
</script>
@endsection
