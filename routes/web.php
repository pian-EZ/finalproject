<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PrayerTimeController;
use App\Http\Controllers\QiblahController;
use App\Http\Controllers\HalalFoodController;
use App\Http\Controllers\QuranController;

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Prayer Times
Route::get('/jadwal-solat', [PrayerTimeController::class, 'index'])->name('prayer-times');
Route::get('/api/prayer-times/{country}', [PrayerTimeController::class, 'getPrayerTimes']);

// Qiblah Compass
Route::get('/kompas-kiblat', [QiblahController::class, 'index'])->name('qiblah');
Route::post('/api/qiblah', [QiblahController::class, 'calculateQiblah']);

// Halal Food
Route::get('/makanan-halal', [HalalFoodController::class, 'index'])->name('halal-food');
Route::get('/api/halal-food/{country}', [HalalFoodController::class, 'getPlaces']);

// Quran
Route::get('/quran', [QuranController::class, 'index'])->name('quran');
Route::get('/quran-redirect', [QuranController::class, 'redirect'])->name('quran-redirect');
