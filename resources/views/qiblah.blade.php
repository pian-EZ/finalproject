@extends('layouts.app')

@section('title', 'Kompas Kiblat - Jadwal Solat Travel')

@section('styles')
<style>
    .compass-needle {
        width: 6px;
        height: 120px;
        background: linear-gradient(to top, #dc2626 50%, #fbbf24 50%);
        border-radius: 8px;
        position: absolute;
        transform-origin: bottom center;
        margin-left: -3px;
        left: 50%;
        top: 40px;
        transition: transform 0.3s ease;
    }
    
    .compass-inner {
        width: 160px;
        height: 160px;
        border-radius: 50%;
        background: white;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 24px;
        color: #1e3c72;
        box-shadow: inset 0 0 20px rgba(0,0,0,0.1);
    }
    
    .compass-text {
        position: absolute;
        font-weight: bold;
        color: white;
        font-size: 18px;
    }
    
    .compass-n { top: 10px; left: 50%; transform: translateX(-50%); }
    .compass-e { right: 10px; top: 50%; transform: translateY(-50%); }
    .compass-s { bottom: 10px; left: 50%; transform: translateX(-50%); }
    .compass-w { left: 10px; top: 50%; transform: translateY(-50%); }
</style>
@endsection

@section('content')
<div class="min-h-screen">
    <div class="mb-8">
        <h1 class="text-4xl font-bold mb-2 text-gray-800">
            <i class="fas fa-compass text-blue-600 mr-3"></i>Kompas Arah Kiblat
        </h1>
        <p class="text-gray-600">Temukan arah kiblat yang tepat berdasarkan lokasi Anda</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Compass Display -->
        <div class="bg-white rounded-lg shadow-md p-8 flex flex-col items-center justify-center">
            <h2 class="text-2xl font-bold mb-6">Kompas Kiblat</h2>
            
            <div class="relative" style="width: 300px; height: 300px;">
                <!-- Compass Outer Ring -->
                <div class="absolute inset-0 rounded-full" style="background: conic-gradient(from 0deg, #059669 0deg, #10b981 45deg, #059669 90deg, #10b981 135deg, #059669 180deg, #10b981 225deg, #059669 270deg, #10b981 315deg, #059669 360deg); box-shadow: 0 10px 40px rgba(0,0,0,0.2);"></div>
                
                <!-- Compass Text -->
                <span class="compass-text compass-n">U</span>
                <span class="compass-text compass-e">T</span>
                <span class="compass-text compass-s">S</span>
                <span class="compass-text compass-w">B</span>
                
                <!-- Needle -->
                <div class="compass-needle" id="compassNeedle"></div>
                
                <!-- Inner Circle -->
                <div class="compass-inner">
                    <div id="qiblahDegree">0°</div>
                </div>
            </div>

            <div class="mt-8 text-center">
                <p class="text-gray-600 mb-3">Arah Kiblat dari Posisi Anda</p>
                <div class="flex items-center justify-center space-x-4">
                    <div class="text-center">
                        <p class="text-sm text-gray-600">Derajat</p>
                        <p class="text-3xl font-bold text-blue-600" id="degreeDisplay">0°</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-600">Arah</p>
                        <p class="text-2xl font-bold text-green-600" id="directionDisplay">-</p>
                    </div>
                </div>
            </div>

            <button id="getLocationBtn" class="mt-8 bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition" disabled>
                <i class="fas fa-location-dot mr-2"></i>Mengambil Lokasi...
            </button>
        </div>

        <!-- Information Section -->
        <div class="space-y-6">
            <!-- Manual Input -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold mb-4">
                    <i class="fas fa-keyboard text-blue-600 mr-2"></i>Input Manual
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold mb-2">Latitude:</label>
                        <input type="number" id="latitude" placeholder="Contoh: -6.2088" step="0.0001" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-2">Longitude:</label>
                        <input type="number" id="longitude" placeholder="Contoh: 106.8456" step="0.0001" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                    <button id="calculateBtn" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 transition">
                        <i class="fas fa-calculator mr-2"></i>Hitung Arah Kiblat
                    </button>
                </div>
            </div>

            <!-- Information -->
            <div class="bg-blue-50 rounded-lg shadow-md p-6 border-l-4 border-blue-600">
                <h3 class="text-xl font-bold mb-4">
                    <i class="fas fa-info-circle text-blue-600 mr-2"></i>Tentang Kiblat
                </h3>
                <div class="space-y-3 text-sm text-gray-700">
                    <p><strong>Kaaba</strong> terletak di Masjidil Haram, Makkah, Arab Saudi</p>
                    <p><strong>Koordinat Kaaba:</strong> 21.4225° N, 39.8262° E</p>
                    <p><strong>Arah Kiblat</strong> dihitung menggunakan bearing geografis dari lokasi Anda ke Kaaba</p>
                    <p><strong>Derajat 0°</strong> adalah Utara, searah jarum jam</p>
                </div>
            </div>

            <!-- How to Use -->
            <div class="bg-green-50 rounded-lg shadow-md p-6 border-l-4 border-green-600">
                <h3 class="text-xl font-bold mb-4">
                    <i class="fas fa-question-circle text-green-600 mr-2"></i>Cara Menggunakan
                </h3>
                <ol class="space-y-2 text-sm text-gray-700 list-decimal list-inside">
                    <li>Klik tombol "Dapatkan Lokasi Saya" untuk menggunakan GPS</li>
                    <li>Atau masukkan koordinat latitude & longitude secara manual</li>
                    <li>Kompas akan menunjukkan arah Kaaba (merah menunjuk ke Kaaba)</li>
                    <li>Putar tubuh Anda hingga garis merah menghadap ke arah itu</li>
                    <li>Facenya ke arah Kaaba dan mulai solat</li>
                </ol>
            </div>

            <!-- Tips -->
            <div class="bg-yellow-50 rounded-lg shadow-md p-6 border-l-4 border-yellow-600">
                <h3 class="text-xl font-bold mb-4">
                    <i class="fas fa-lightbulb text-yellow-600 mr-2"></i>Tips Penting
                </h3>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li>✓ Izinkan akses lokasi GPS untuk hasil akurat</li>
                    <li>✓ Gunakan dalam area terbuka untuk sinyal GPS terbaik</li>
                    <li>✓ Jauhkan dari logam besar yang dapat mengganggu kompas</li>
                    <li>✓ Perangkat harus dalam posisi horizontal untuk akurasi maksimal</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    const compassNeedle = document.getElementById('compassNeedle');
    const qiblahDegree = document.getElementById('qiblahDegree');
    const degreeDisplay = document.getElementById('degreeDisplay');
    const directionDisplay = document.getElementById('directionDisplay');
    const getLocationBtn = document.getElementById('getLocationBtn');
    const calculateBtn = document.getElementById('calculateBtn');
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');

    function calculateQiblah(latitude, longitude) {
        // Kaaba coordinates
        const kaabeLat = 21.4225;
        const kaabeLng = 39.8262;

        // Convert to radians
        const lat1 = (latitude * Math.PI) / 180;
        const lat2 = (kaabeLat * Math.PI) / 180;
        const dLng = ((kaabeLng - longitude) * Math.PI) / 180;

        // Calculate bearing
        const y = Math.sin(dLng) * Math.cos(lat2);
        const x = Math.cos(lat1) * Math.sin(lat2) - Math.sin(lat1) * Math.cos(lat2) * Math.cos(dLng);

        let bearing = Math.atan2(y, x);
        bearing = (bearing * 180) / Math.PI;
        bearing = (bearing + 360) % 360;

        return Math.round(bearing * 100) / 100;
    }

    function updateCompass(degree) {
        compassNeedle.style.transform = `rotate(${degree}deg)`;
        qiblahDegree.textContent = `${degree}°`;
        degreeDisplay.textContent = `${degree}°`;
        
        // Determine direction
        let direction;
        if (degree >= 337.5 || degree < 22.5) direction = 'Utara';
        else if (degree >= 22.5 && degree < 67.5) direction = 'Timur Laut';
        else if (degree >= 67.5 && degree < 112.5) direction = 'Timur';
        else if (degree >= 112.5 && degree < 157.5) direction = 'Tenggara';
        else if (degree >= 157.5 && degree < 202.5) direction = 'Selatan';
        else if (degree >= 202.5 && degree < 247.5) direction = 'Barat Daya';
        else if (degree >= 247.5 && degree < 292.5) direction = 'Barat';
        else if (degree >= 292.5 && degree < 337.5) direction = 'Barat Laut';

        directionDisplay.textContent = direction;
    }

    // Get current location automatically on page load
    function getCurrentLocation() {
        if (navigator.geolocation) {
            getLocationBtn.disabled = true;
            getLocationBtn.textContent = 'Mengambil lokasi...';
            
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    latInput.value = lat.toFixed(6);
                    lngInput.value = lng.toFixed(6);
                    
                    const qiblah = calculateQiblah(lat, lng);
                    updateCompass(qiblah);
                    
                    getLocationBtn.disabled = false;
                    getLocationBtn.textContent = 'Lokasi Diperbarui';
                    getLocationBtn.innerHTML = '<i class="fas fa-check mr-2"></i>Lokasi Diperbarui';
                },
                (error) => {
                    console.log('GPS Error:', error.message);
                    getLocationBtn.disabled = false;
                    getLocationBtn.textContent = 'Dapatkan Lokasi Saya';
                    getLocationBtn.innerHTML = '<i class="fas fa-location-dot mr-2"></i>Dapatkan Lokasi Saya';
                    
                    // Show message to user
                    alert('Tidak dapat mengakses lokasi GPS. Silakan izinkan akses lokasi atau masukkan koordinat secara manual.');
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 300000 // 5 minutes
                }
            );
        } else {
            alert('GPS tidak tersedia di browser Anda. Silakan masukkan koordinat secara manual.');
            getLocationBtn.disabled = false;
            getLocationBtn.textContent = 'GPS Tidak Tersedia';
        }
    }

    // Auto-get location on page load
    document.addEventListener('DOMContentLoaded', () => {
        getCurrentLocation();
    });

    // Manual location button
    getLocationBtn.addEventListener('click', () => {
        getCurrentLocation();
    });

    // Calculate on button click
    calculateBtn.addEventListener('click', () => {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);

        if (isNaN(lat) || isNaN(lng)) {
            alert('Masukkan latitude dan longitude yang valid');
            return;
        }

        const qiblah = calculateQiblah(lat, lng);
        updateCompass(qiblah);
    });

    // Calculate on Enter key
    document.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            calculateBtn.click();
        }
    });
</script>
@endsection
