<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrayerTimeController extends Controller
{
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
        'germany' => [
            'city' => 'Berlin',
            'timezone' => 'Europe/Berlin',
            'coordinates' => ['lat' => 52.5200, 'lng' => 13.4050],
            'times' => [
                'fajr' => '04:30',
                'dhuhr' => '12:45',
                'asr' => '15:50',
                'maghrib' => '19:15',
                'isha' => '21:00'
            ]
        ],
        'usa' => [
            'city' => 'New York',
            'timezone' => 'America/New_York',
            'coordinates' => ['lat' => 40.7128, 'lng' => -74.0060],
            'times' => [
                'fajr' => '05:45',
                'dhuhr' => '12:45',
                'asr' => '15:50',
                'maghrib' => '19:15',
                'isha' => '20:45'
            ]
        ],
        'mexico' => [
            'city' => 'Mexico City',
            'timezone' => 'America/Mexico_City',
            'coordinates' => ['lat' => 19.4326, 'lng' => -99.1332],
            'times' => [
                'fajr' => '06:30',
                'dhuhr' => '13:00',
                'asr' => '16:10',
                'maghrib' => '19:30',
                'isha' => '21:00'
            ]
        ],
        'russia' => [
            'city' => 'Moscow',
            'timezone' => 'Europe/Moscow',
            'coordinates' => ['lat' => 55.7558, 'lng' => 37.6173],
            'times' => [
                'fajr' => '04:15',
                'dhuhr' => '13:00',
                'asr' => '16:20',
                'maghrib' => '19:45',
                'isha' => '21:45'
            ]
        ]
    ];

    public function index(Request $request)
    {
        $country = $request->query('country', 'japan');
        
        if (!isset($this->prayerData[$country])) {
            $country = 'japan';
        }

        $prayerInfo = $this->prayerData[$country];
        $countries = array_keys($this->prayerData);

        return view('prayer-times', [
            'country' => $country,
            'prayerInfo' => $prayerInfo,
            'countries' => $countries
        ]);
    }

    public function getPrayerTimes($country)
    {
        if (!isset($this->prayerData[$country])) {
            return response()->json(['error' => 'Country not found'], 404);
        }

        return response()->json($this->prayerData[$country]);
    }
}
