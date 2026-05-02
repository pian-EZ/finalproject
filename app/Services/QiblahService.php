<?php

namespace App\Services;

class QiblahService
{
    const KAABA_LATITUDE = 21.4225;
    const KAABA_LONGITUDE = 39.8262;

    /**
     * Calculate qiblah direction from user's location
     * 
     * @param float $userLatitude
     * @param float $userLongitude
     * @return float Bearing in degrees (0-360)
     */
    public static function calculateDirection($userLatitude, $userLongitude)
    {
        // Convert to radians
        $lat1 = deg2rad($userLatitude);
        $lat2 = deg2rad(self::KAABA_LATITUDE);
        $dLng = deg2rad(self::KAABA_LONGITUDE - $userLongitude);

        // Calculate bearing using Haversine formula
        $y = sin($dLng) * cos($lat2);
        $x = cos($lat1) * sin($lat2) - sin($lat1) * cos($lat2) * cos($dLng);

        $bearing = atan2($y, $x);
        $bearing = rad2deg($bearing);
        
        // Normalize to 0-360 range
        $bearing = fmod($bearing + 360, 360);

        return round($bearing, 2);
    }

    /**
     * Get direction name from bearing
     * 
     * @param float $bearing
     * @return string
     */
    public static function getBearingDirection($bearing)
    {
        $directions = ['Utara', 'Timur Laut', 'Timur', 'Tenggara', 'Selatan', 'Barat Daya', 'Barat', 'Barat Laut'];
        $index = round($bearing / 45) % 8;
        return $directions[$index];
    }

    /**
     * Calculate distance to Kaaba
     * 
     * @param float $userLatitude
     * @param float $userLongitude
     * @return float Distance in kilometers
     */
    public static function calculateDistance($userLatitude, $userLongitude)
    {
        $lat1 = deg2rad($userLatitude);
        $lat2 = deg2rad(self::KAABA_LATITUDE);
        $deltaLat = deg2rad(self::KAABA_LATITUDE - $userLatitude);
        $deltaLng = deg2rad(self::KAABA_LONGITUDE - $userLongitude);

        $a = sin($deltaLat / 2) * sin($deltaLat / 2) +
             cos($lat1) * cos($lat2) * sin($deltaLng / 2) * sin($deltaLng / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        // Earth's radius in kilometers
        $R = 6371;
        
        return round($R * $c, 2);
    }
}
