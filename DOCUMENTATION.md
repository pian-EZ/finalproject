# 📖 Dokumentasi Komprehensif - Jadwal Solat Travel

## 📑 Daftar Isi
1. [Instalasi](#instalasi)
2. [Konfigurasi](#konfigurasi)
3. [Fitur-Fitur](#fitur-fitur)
4. [Struktur Database](#struktur-database)
5. [API Documentation](#api-documentation)
6. [Troubleshooting](#troubleshooting)

---

## 🚀 Instalasi

### Persyaratan Sistem
```
PHP              >= 8.2
Composer         Latest
Node.js          >= 18.0
npm              >= 9.0
Laravel          11.x
```

### Langkah-Langkah Instalasi

#### 1. Persiapan Project
```bash
# Navigasi ke folder project
cd c:\laragon\www\jadwalsolattravel

# Clone atau buat fresh project (jika baru)
composer install
```

#### 2. Setup Environment
```bash
# Copy environment file
copy .env.example .env

# Generate app key
php artisan key:generate

# Setup database (jika ada)
php artisan migrate
php artisan seed:fresh
```

#### 3. Install Dependencies JS
```bash
npm install
npm run build
```

#### 4. Jalankan Development Server
```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite (untuk HMR)
npm run dev
```

#### 5. Akses Aplikasi
```
URL: http://localhost:8000
```

---

## ⚙️ Konfigurasi

### File Konfigurasi Utama

#### `config/prayerapp.php`
```php
return [
    'prayer_times' => [
        'fajr_adjustment' => 0,      // Penyesuaian Fajr (dalam menit)
        'dhuhr_adjustment' => 0,     // Penyesuaian Dhuhr
        'asr_adjustment' => 0,       // Penyesuaian Asr
        'maghrib_adjustment' => 0,   // Penyesuaian Maghrib
        'isha_adjustment' => 0,      // Penyesuaian Isha
    ],
    'supported_countries' => ['japan', 'germany', 'usa', 'mexico', 'russia'],
];
```

#### `.env` - Environment Variables
```env
APP_NAME="Jadwal Solat Travel"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

GOOGLE_MAPS_API_KEY=your_api_key_here
```

### Google Maps API Setup

1. **Dapatkan API Key**
   - Buka [Google Cloud Console](https://console.cloud.google.com)
   - Buat project baru
   - Enable "Maps Embed API"
   - Generate API Key

2. **Set di .env**
   ```env
   GOOGLE_MAPS_API_KEY=your_key_here
   ```

3. **Verify di Code**
   ```php
   $apiKey = config('prayerapp.google_maps.api_key');
   ```

---

## 🎯 Fitur-Fitur

### 1. Jadwal Solat

#### Lokasi yang Didukung
```
Jepang      - Tokyo          (35.6762, 139.6503)
Jerman      - Berlin         (52.5200, 13.4050)
Amerika     - New York       (40.7128, -74.0060)
Meksiko     - Mexico City    (19.4326, -99.1332)
Rusia       - Moscow         (55.7558, 37.6173)
```

#### Mengupdate Waktu Solat
Edit di `app/Http/Controllers/PrayerTimeController.php`:
```php
private $prayerData = [
    'japan' => [
        'city' => 'Tokyo',
        'timezone' => 'Asia/Tokyo',
        'coordinates' => ['lat' => 35.6762, 'lng' => 139.6503],
        'times' => [
            'fajr' => '05:15',
            'dhuhr' => '12:30',
            'asr' => '15:45',
            'maghrib' => '18:20',
            'isha' => '19:45'
        ]
    ],
    // ... negara lainnya
];
```

### 2. Kompas Kiblat

#### Cara Kerja
1. **Input Koordinat**: User memasukkan latitude & longitude
2. **Calculate Bearing**: Server menghitung bearing ke Kaaba
3. **Display**: Kompas menampilkan arah dengan jarum penunjuk

#### Rumus Perhitungan (Haversine)
```javascript
latitude1 = user position latitude
latitude2 = kaaba latitude (21.4225°N)
deltaLng = kaaba longitude - user longitude (39.8262°E)

y = sin(deltaLng) * cos(latitude2)
x = cos(latitude1) * sin(latitude2) - 
    sin(latitude1) * cos(latitude2) * cos(deltaLng)

bearing = atan2(y, x)
bearing = (bearing * 180 / PI + 360) % 360
```

### 3. Lokasi Makanan Halal

#### Data Lokasi
Setiap negara memiliki 3 restoran dengan:
- Nama
- Lokasi
- Koordinat (lat, lng)
- Alamat lengkap
- Rating (1-5 bintang)

#### Mengupdate Lokasi
Edit di `app/Http/Controllers/HalalFoodController.php`:
```php
private $halalPlaces = [
    'japan' => [
        [
            'name' => 'Nama Restoran',
            'location' => 'Kota, Area',
            'lat' => 0.0000,
            'lng' => 0.0000,
            'address' => 'Jalan Lengkap',
            'rating' => 4.5
        ]
    ]
];
```

#### Google Maps Embed
```html
<iframe 
    width="100%" 
    height="100%" 
    frameborder="0" 
    src="https://www.google.com/maps/embed/v1/place?key=API_KEY&q=ADDRESS"
    allowfullscreen="" 
    aria-hidden="false" 
    tabindex="0">
</iframe>
```

---

## 🗄️ Struktur Database

Data disimpan dalam **Controller (In-Memory)**, bukan database. Untuk production, migrasi ke database:

### Migration Example
```bash
php artisan make:migration create_prayer_times_table
php artisan make:migration create_halal_places_table
```

### Migration Schema
```php
// Prayer Times Table
Schema::create('prayer_times', function (Blueprint $table) {
    $table->id();
    $table->string('country');
    $table->string('city');
    $table->string('timezone');
    $table->decimal('latitude', 10, 6);
    $table->decimal('longitude', 10, 6);
    $table->time('fajr');
    $table->time('dhuhr');
    $table->time('asr');
    $table->time('maghrib');
    $table->time('isha');
    $table->timestamps();
});

// Halal Places Table
Schema::create('halal_places', function (Blueprint $table) {
    $table->id();
    $table->string('country');
    $table->string('name');
    $table->string('location');
    $table->decimal('latitude', 10, 6);
    $table->decimal('longitude', 10, 6);
    $table->string('address');
    $table->decimal('rating', 2, 1);
    $table->timestamps();
});
```

---

## 📡 API Documentation

### Prayer Times API

#### GET /jadwal-solat
Halaman jadwal solat
```
Query Parameters:
- country: 'japan' | 'germany' | 'usa' | 'mexico' | 'russia'

Response: HTML (Blade Template)
```

#### GET /api/prayer-times/{country}
Get JSON data
```
Response:
{
    "city": "Tokyo",
    "timezone": "Asia/Tokyo",
    "coordinates": {"lat": 35.6762, "lng": 139.6503},
    "times": {
        "fajr": "05:15",
        "dhuhr": "12:30",
        "asr": "15:45",
        "maghrib": "18:20",
        "isha": "19:45"
    }
}
```

### Qiblah API

#### POST /api/qiblah
Calculate qiblah direction
```
Request Body:
{
    "latitude": -6.2088,
    "longitude": 106.8456
}

Response:
{
    "direction": 294.56,
    "latitude": -6.2088,
    "longitude": 106.8456
}
```

### Halal Food API

#### GET /makanan-halal
Halaman lokasi makanan halal
```
Query Parameters:
- country: 'japan' | 'germany' | 'usa' | 'mexico' | 'russia'

Response: HTML (Blade Template)
```

#### GET /api/halal-food/{country}
Get JSON data
```
Response:
[
    {
        "name": "Halal Ramen Shinjuku",
        "location": "Tokyo, Shinjuku",
        "lat": 35.6895,
        "lng": 139.7038,
        "address": "2 Chome Shinjuku, Shinjuku City, Tokyo 160-0022, Japan",
        "rating": 4.5
    }
]
```

---

## 🔧 Troubleshooting

### Error 1: Routes Not Found
```
Error: Route not found

Solution:
1. Clear route cache: php artisan route:clear
2. Restart server: php artisan serve
3. Check routes/web.php exists
```

### Error 2: Views Not Found
```
Error: View [home] not found

Solution:
1. Verify view files in resources/views/
2. Check for typos in blade.php filenames
3. Clear view cache: php artisan view:clear
```

### Error 3: CSS/JS Not Loading
```
Error: Assets not loading (404)

Solution:
1. Run: npm run build
2. Check resources/css/app.css exists
3. Restart development server
```

### Error 4: GPS Not Working
```
Error: Geolocation not available

Solution:
1. Use https (not http) for GPS to work
2. Allow browser permission
3. Check browser console for errors
4. Use manual coordinate input as fallback
```

### Error 5: Maps Not Displaying
```
Error: Google Maps iframe shows error

Solution:
1. Verify API Key in .env
2. Check API Key has Maps Embed enabled
3. Verify billing is enabled
4. Check address format in iframe src
```

---

## 📝 Cheat Sheet

### Useful Commands
```bash
# Clear all cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Generate fresh key
php artisan key:generate

# Run tinker shell
php artisan tinker

# Check routes
php artisan route:list

# Database
php artisan migrate
php artisan migrate:rollback
php artisan seed:fresh

# Compilation
npm run dev
npm run build
npm run prod
```

### File Locations
```
Controllers     : app/Http/Controllers/
Views           : resources/views/
Routes          : routes/web.php
Config          : config/prayerapp.php
CSS/JS          : resources/css/ & resources/js/
```

---

## 🎓 Learning Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS](https://tailwindcss.com/docs)
- [Blade Templates](https://laravel.com/docs/blade)
- [Google Maps API](https://developers.google.com/maps/documentation/embed)
- [JavaScript Geolocation API](https://developer.mozilla.org/en-US/docs/Web/API/Geolocation_API)

---

## 📞 Support

Untuk pertanyaan atau issue:
1. Check troubleshooting section
2. Review controller & view files
3. Check browser console for errors
4. Contact: info@jadwalsolattravel.com

---

**Last Updated**: 2 Mei 2026
**Version**: 1.0.0
