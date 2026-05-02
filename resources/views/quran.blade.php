@extends('layouts.app')

@section('title', 'Al-Quran Digital - Jadwal Solat Travel')

@section('content')
<div class="min-h-screen">
    <div class="mb-8">
        <h1 class="text-4xl font-bold mb-2 text-gray-800">
            <i class="fas fa-book text-blue-600 mr-3"></i>Al-Quran Digital
        </h1>
        <p class="text-gray-600">Baca Al-Quran dengan terjemahan dan bacaan MP3</p>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="islamic-gradient text-white p-12 text-center">
            <div class="mb-6">
                <i class="fas fa-quran text-6xl mb-4"></i>
            </div>
            <h2 class="text-4xl font-bold mb-4">Al-Quran Online</h2>
            <p class="text-lg text-gray-100 mb-8">
                Akses lengkap ke Al-Quran dengan terjemahan, tafsir, dan bacaan MP3 berkualitas tinggi
            </p>
            <a href="https://quran.nu.or.id/" target="_blank" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg font-bold text-lg hover:bg-gray-100 transition">
                <i class="fas fa-external-link-alt mr-2"></i>Buka Al-Quran NU
            </a>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-blue-50 rounded-lg p-6 border-l-4 border-blue-600">
                    <div class="text-3xl text-blue-600 mb-3">📖</div>
                    <h3 class="font-bold text-lg mb-2">114 Surah</h3>
                    <p class="text-gray-600 text-sm">Semua surah dari Al-Fatihah hingga An-Nas</p>
                </div>

                <div class="bg-green-50 rounded-lg p-6 border-l-4 border-green-600">
                    <div class="text-3xl text-green-600 mb-3">🎙️</div>
                    <h3 class="font-bold text-lg mb-2">Bacaan MP3</h3>
                    <p class="text-gray-600 text-sm">Bacaan dari qori' terkenal dunia</p>
                </div>

                <div class="bg-orange-50 rounded-lg p-6 border-l-4 border-orange-600">
                    <div class="text-3xl text-orange-600 mb-3">🌍</div>
                    <h3 class="font-bold text-lg mb-2">Terjemahan</h3>
                    <p class="text-gray-600 text-sm">Terjemahan dalam berbagai bahasa</p>
                </div>
            </div>

            <!-- Features Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-xl font-bold mb-4">
                        <i class="fas fa-star text-yellow-500 mr-2"></i>Fitur Unggulan
                    </h3>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                            <span>Antarmuka yang user-friendly dan mudah digunakan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                            <span>Pencarian cepat berdasarkan nama surah atau ayat</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                            <span>Penyimpanan ayat favorit dan catatan pribadi</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                            <span>Mode gelap untuk kenyamanan membaca malam hari</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                            <span>Kompatibel dengan semua perangkat (desktop, tablet, mobile)</span>
                        </li>
                    </ul>
                </div>

                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-xl font-bold mb-4">
                        <i class="fas fa-book text-blue-600 mr-2"></i>Cara Menggunakan
                    </h3>
                    <ol class="space-y-3 text-gray-700">
                        <li class="flex items-start">
                            <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-3 flex-shrink-0">1</span>
                            <span>Klik tombol "Buka Al-Quran NU" di atas</span>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-3 flex-shrink-0">2</span>
                            <span>Pilih surah yang ingin dibaca dari daftar</span>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-3 flex-shrink-0">3</span>
                            <span>Baca teks Arab dengan terjemahan Indonesia</span>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-3 flex-shrink-0">4</span>
                            <span>Dengarkan bacaan MP3 dari qori' pilihan Anda</span>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-3 flex-shrink-0">5</span>
                            <span>Simpan ayat favorit untuk dibaca kembali nanti</span>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Resources -->
    <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold mb-4">
                <i class="fas fa-question-circle text-green-600 mr-2"></i>Daftar Surah Al-Quran
            </h3>
            <div class="grid grid-cols-2 gap-3 max-h-96 overflow-y-auto">
                <div class="text-sm text-gray-700 p-2 bg-gray-50 rounded">1. Al-Fatihah</div>
                <div class="text-sm text-gray-700 p-2 bg-gray-50 rounded">2. Al-Baqarah</div>
                <div class="text-sm text-gray-700 p-2 bg-gray-50 rounded">3. Ali 'Imran</div>
                <div class="text-sm text-gray-700 p-2 bg-gray-50 rounded">4. An-Nisa</div>
                <div class="text-sm text-gray-700 p-2 bg-gray-50 rounded">5. Al-Ma'idah</div>
                <div class="text-sm text-gray-700 p-2 bg-gray-50 rounded">6. Al-An'am</div>
                <div class="text-sm text-gray-700 p-2 bg-gray-50 rounded">7. Al-A'raf</div>
                <div class="text-sm text-gray-700 p-2 bg-gray-50 rounded">8. Al-Anfal</div>
                <div class="text-sm text-gray-700 p-2 bg-gray-50 rounded">9. At-Taubah</div>
                <div class="text-sm text-gray-700 p-2 bg-gray-50 rounded">10. Yunus</div>
                <div class="text-sm text-gray-700 p-2 bg-gray-50 rounded">... dan 104 surah lainnya</div>
            </div>
            <div class="mt-4">
                <p class="text-xs text-gray-600">
                    <i class="fas fa-info-circle mr-2"></i>
                    Total: 114 Surah, 6,236 Ayat
                </p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold mb-4">
                <i class="fas fa-lightbulb text-blue-600 mr-2"></i>Tips Membaca Al-Quran
            </h3>
            <ul class="space-y-3 text-gray-700">
                <li class="flex items-start">
                    <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                    <span><strong>Baca dengan khusyuk:</strong> Tenangkan diri dan fokus pada makna ayat</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                    <span><strong>Ulang bacaan:</strong> Membaca berkali-kali membantu pemahaman lebih dalam</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                    <span><strong>Pelajari tafsir:</strong> Pahami makna dan konteks setiap ayat</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                    <span><strong>Amalkan ilmunya:</strong> Terapkan pelajaran Al-Quran dalam kehidupan sehari-hari</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check text-green-600 mr-3 mt-1"></i>
                    <span><strong>Jadilah konsisten:</strong> Baca Al-Quran setiap hari untuk kebiasaan baik</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Recommended Reading -->
    <div class="mt-12 bg-blue-50 rounded-lg shadow-md p-8 border-l-4 border-blue-600">
        <h3 class="text-2xl font-bold mb-6">
            <i class="fas fa-bookmark text-blue-600 mr-2"></i>Surah yang Direkomendasikan untuk Pemula
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-lg">
                <p class="font-bold text-blue-600">Al-Fatihah (Surah 1)</p>
                <p class="text-sm text-gray-600">Pembukaan Al-Quran, dibaca di setiap rakaat</p>
            </div>
            <div class="bg-white p-4 rounded-lg">
                <p class="font-bold text-blue-600">Al-Ikhlas (Surah 112)</p>
                <p class="text-sm text-gray-600">Surah pendek yang menyatakan keesaan Allah</p>
            </div>
            <div class="bg-white p-4 rounded-lg">
                <p class="font-bold text-blue-600">Al-Falaq (Surah 113)</p>
                <p class="text-sm text-gray-600">Surah perlindungan dari kejahatan</p>
            </div>
            <div class="bg-white p-4 rounded-lg">
                <p class="font-bold text-blue-600">An-Nas (Surah 114)</p>
                <p class="text-sm text-gray-600">Surah terakhir, tentang perlindungan dari bisikan jahat</p>
            </div>
            <div class="bg-white p-4 rounded-lg">
                <p class="font-bold text-blue-600">Ayat Al-Kursi (2:255)</p>
                <p class="text-sm text-gray-600">Ayat termulia dalam Al-Quran</p>
            </div>
            <div class="bg-white p-4 rounded-lg">
                <p class="font-bold text-blue-600">Yasin (Surah 36)</p>
                <p class="text-sm text-gray-600">Jantung Al-Quran, sangat bermanfaat</p>
            </div>
        </div>
    </div>
</div>
@endsection
