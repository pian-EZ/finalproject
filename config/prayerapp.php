<?php

return [
    // Prayer times configuration
    'prayer_times' => [
        'fajr_adjustment' => 0,      // Menit penyesuaian waktu Fajr
        'dhuhr_adjustment' => 0,     // Menit penyesuaian waktu Dhuhr
        'asr_adjustment' => 0,       // Menit penyesuaian waktu Asr
        'maghrib_adjustment' => 0,   // Menit penyesuaian waktu Maghrib
        'isha_adjustment' => 0,      // Menit penyesuaian waktu Isha
    ],

    // Qiblah configuration
    'qiblah' => [
        'kaaba_latitude' => 21.4225,
        'kaaba_longitude' => 39.8262,
    ],

    // Countries configuration
    'supported_countries' => [
        'japan',
        'germany',
        'usa',
        'mexico',
        'russia'
    ],

    // Maps configuration
    'google_maps' => [
        'api_key' => env('GOOGLE_MAPS_API_KEY', ''),
        'embed_enabled' => true,
    ],

    // Quran configuration
    'quran' => [
        'external_url' => 'https://quran.nu.or.id/',
    ]
];
