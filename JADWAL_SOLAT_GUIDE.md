# Jadwal Solat Travel - Website Jadwal Solat untuk Pelancong Muslim

Aplikasi web komprehensif untuk membantu umat muslim menemukan jadwal solat, arah kiblat, dan makanan halal di berbagai negara.

## 🌟 Fitur Utama

### 1. **Jadwal Solat (Prayer Times)**
- Jadwal solat otomatis untuk 5 negara: Jepang, Jerman, USA, Meksiko, dan Rusia
- Menampilkan waktu untuk 5 waktu solat: Subuh (Fajr), Dzuhur (Dhuhr), Ashar (Asr), Maghrib, dan Isya (Isha)
- Informasi lokasi dan zona waktu
- Interface yang user-friendly dengan kartu warna-warni untuk setiap waktu solat

### 2. **Kompas Arah Kiblat (Qiblah Compass)**
- Kompas digital interaktif untuk menentukan arah kiblat
- Menggunakan GPS untuk lokasi otomatis
- Input manual koordinat latitude & longitude
- Menampilkan derajat bearing dan arah mata angin
- Desain kompas yang intuitif dengan jarum penunjuk

### 3. **Lokator Makanan Halal (Halal Food Locator)**
- Daftar restoran dan tempat makan halal di setiap negara
- 3 rekomendasi per negara dengan rating dan informasi lengkap
- Integrasi Google Maps untuk setiap lokasi menggunakan iframe
- Tombol navigasi langsung ke Google Maps

### 4. **Al-Quran Digital**
- Redirect ke platform Al-Quran NU (https://quran.nu.or.id/)
- Informasi tentang fitur Al-Quran online
- Tips membaca Al-Quran
- Daftar surah yang direkomendasikan

## 🌍 Negara yang Didukung

1. **Jepang** - Tokyo
2. **Jerman** - Berlin
3. **Amerika** - New York
4. **Meksiko** - Mexico City
5. **Rusia** - Moscow

## 🛠️ Stack Teknologi

- **Backend**: Laravel 11
- **Frontend**: Blade Templates
- **Styling**: Tailwind CSS
- **Icons**: Font Awesome 6.4.0
- **Maps**: Google Maps Embed API
- **JavaScript**: Vanilla JavaScript untuk kompas kiblat

## 📋 Struktur Project

```
app/Http/Controllers/
├── HomeController.php           # Halaman utama
├── PrayerTimeController.php     # Controller jadwal solat
├── QiblahController.php         # Controller kompas kiblat
├── HalalFoodController.php      # Controller lokasi makanan halal
└── QuranController.php          # Controller Al-Quran

resources/views/
├── layouts/
│   └── app.blade.php            # Layout template utama
├── home.blade.php               # Halaman beranda
├── prayer-times.blade.php       # Halaman jadwal solat
├── qiblah.blade.php             # Halaman kompas kiblat
├── halal-food.blade.php         # Halaman makanan halal
└── quran.blade.php              # Halaman Al-Quran

routes/
└── web.php                       # Definisi routes
```

## 🚀 Instalasi & Setup

### Prasyarat
- PHP 8.2+
- Composer
- Node.js & npm
- Laravel 11

### Langkah Instalasi

1. **Clone atau buat project Laravel baru**
```bash
cd c:\laragon\www\jadwalsolattravel
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Migrate database (jika diperlukan)**
```bash
php artisan migrate
```

5. **Jalankan development server**
```bash
php artisan serve
```

6. **Kompilasi assets (di terminal lain)**
```bash
npm run dev
```

7. **Akses aplikasi**
```
http://localhost:8000
```

## 📱 Penggunaan

### Halaman Beranda
- Tampilan dashboard dengan overview semua fitur
- Daftar negara yang didukung
- Quick access ke semua fitur

### Jadwal Solat
1. Pilih negara dari dropdown
2. Lihat jadwal solat untuk kota utama di negara tersebut
3. Informasi lengkap zona waktu dan koordinat

### Kompas Kiblat
1. **Otomatis**: Klik "Dapatkan Lokasi Saya" untuk menggunakan GPS
2. **Manual**: Masukkan latitude & longitude secara manual
3. Kompas akan menampilkan arah Kaaba dengan derajat bearing

### Makanan Halal
1. Pilih negara dari dropdown
2. Lihat daftar 3 restoran halal terpercaya
3. Lihat lokasi di Google Maps (embed)
4. Navigasi langsung ke tempat menggunakan tombol "Navigasi"

### Al-Quran Digital
- Klik tombol untuk membuka platform Al-Quran NU
- Baca teks Arab dengan terjemahan Indonesia
- Dengarkan bacaan dari berbagai qori' terkenal

## 🎨 Desain & UX

- **Responsive Design**: Mobile-first approach yang responsive di semua ukuran layar
- **Color Scheme**: Warna biru dan hijau (warna Islam) sebagai tema utama
- **Navigation**: Menu navigasi yang intuitif di header dengan toggle mobile
- **Cards & Spacing**: Layout yang terorganisir dengan kartu-kartu informatif
- **Icons**: Menggunakan Font Awesome untuk visual yang menarik

## 🔧 API Endpoints

### Prayer Times
- `GET /jadwal-solat` - Halaman jadwal solat
- `GET /api/prayer-times/{country}` - Data JSON jadwal solat

### Qiblah
- `GET /kompas-kiblat` - Halaman kompas kiblat
- `POST /api/qiblah` - Calculate qiblah direction (latitude & longitude)

### Halal Food
- `GET /makanan-halal` - Halaman lokasi makanan halal
- `GET /api/halal-food/{country}` - Data JSON lokasi makanan halal

### Quran
- `GET /quran` - Halaman Al-Quran digital

## 📊 Data Sample

### Prayer Times
Setiap negara memiliki data:
- City
- Timezone
- Coordinates (latitude, longitude)
- Prayer times (Fajr, Dhuhr, Asr, Maghrib, Isha)

### Halal Food
Setiap lokasi memiliki:
- Name
- Location
- Latitude & Longitude
- Full Address
- Rating (1-5 stars)
- Google Maps Integration

## 🐛 Troubleshooting

### GPS tidak berfungsi
- Pastikan browser memiliki izin akses lokasi
- Gunakan input manual koordinat sebagai alternatif
- Cek koneksi internet

### Maps tidak muncul
- Verifikasi Google Maps API key di iframe
- Pastikan alamat dalam format URL yang benar
- Cek di browser console untuk error messages

### Styling tidak tampil
```bash
npm run build
php artisan serve
```

## 🔄 Update Data

Data dapat diupdate di dalam controller masing-masing:
- `app/Http/Controllers/PrayerTimeController.php` - untuk waktu solat
- `app/Http/Controllers/HalalFoodController.php` - untuk lokasi makanan halal

## 📧 Kontak & Support

- Email: info@jadwalsolattravel.com
- Website: jadwal-solat.travel (akan datang)

## 📄 Lisensi

Proyek ini dibuat untuk umat Muslim yang berperjalanan. Anda bebas menggunakannya dan memodifikasinya sesuai kebutuhan.

## 🙏 Doa

Semoga aplikasi ini bermanfaat bagi umat Muslim di seluruh dunia dalam menjalankan ibadah sholat dengan tepat waktu. Amiin Ya Rabb.

---

**Versi**: 1.0.0
**Last Updated**: 2 Mei 2026
**Status**: Active & Maintained
