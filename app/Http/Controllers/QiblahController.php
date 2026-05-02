<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QiblahController extends Controller
{
    // Kaaba coordinates in Mecca
    const KAABA_LAT = 21.4225;
    const KAABA_LNG = 39.8262;

    public function index()
    {
        return view('qiblah');
    }

    public function calculateQiblah(Request $request)
    {
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        if (!$latitude || !$longitude) {
            return response()->json(['error' => 'Latitude and longitude required'], 400);
        }

        $qiblahDirection = $this->getQiblahDirection($latitude, $longitude);

        return response()->json([
            'direction' => $qiblahDirection,
            'latitude' => $latitude,
            'longitude' => $longitude
        ]);
    }

    private function getQiblahDirection($userLat, $userLng)
    {
        // Convert to radians
        $lat1 = deg2rad($userLat);
        $lat2 = deg2rad(self::KAABA_LAT);
        $dLng = deg2rad(self::KAABA_LNG - $userLng);

        // Calculate bearing using Haversine formula
        $y = sin($dLng) * cos($lat2);
        $x = cos($lat1) * sin($lat2) - sin($lat1) * cos($lat2) * cos($dLng);
        
        $bearing = atan2($y, $x);
        $bearing = rad2deg($bearing);
        $bearing = fmod($bearing + 360, 360);

        return round($bearing, 2);
    }
}
