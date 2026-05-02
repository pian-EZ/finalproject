<?php

namespace App\Helpers;

class LocationHelper
{
    /**
     * Get country flag emoji
     * 
     * @param string $countryCode
     * @return string
     */
    public static function getCountryFlag($countryCode)
    {
        $flags = [
            'japan' => '🇯🇵',
            'germany' => '🇩🇪',
            'usa' => '🇺🇸',
            'mexico' => '🇲🇽',
            'russia' => '🇷🇺',
        ];

        return $flags[$countryCode] ?? '🌍';
    }

    /**
     * Get country name in Indonesian
     * 
     * @param string $countryCode
     * @return string
     */
    public static function getCountryNameIndonesian($countryCode)
    {
        $names = [
            'japan' => 'Jepang',
            'germany' => 'Jerman',
            'usa' => 'Amerika Serikat',
            'mexico' => 'Meksiko',
            'russia' => 'Rusia',
        ];

        return $names[$countryCode] ?? 'Tidak Dikenal';
    }

    /**
     * Get prayer name in Indonesian
     * 
     * @param string $englishName
     * @return string
     */
    public static function getPrayerNameIndonesian($englishName)
    {
        $names = [
            'fajr' => 'Subuh',
            'dhuhr' => 'Dzuhur',
            'asr' => 'Ashar',
            'maghrib' => 'Maghrib',
            'isha' => 'Isya',
        ];

        return $names[$englishName] ?? $englishName;
    }

    /**
     * Get prayer icon
     * 
     * @param string $prayer
     * @return string
     */
    public static function getPrayerIcon($prayer)
    {
        $icons = [
            'fajr' => 'fas fa-sun',
            'dhuhr' => 'fas fa-sun',
            'asr' => 'fas fa-cloud-sun',
            'maghrib' => 'fas fa-moon',
            'isha' => 'fas fa-star',
        ];

        return $icons[$prayer] ?? 'fas fa-clock';
    }

    /**
     * Format coordinate for display
     * 
     * @param float $coordinate
     * @param string $type
     * @return string
     */
    public static function formatCoordinate($coordinate, $type = 'latitude')
    {
        $direction = $type === 'latitude' ? ($coordinate >= 0 ? 'N' : 'S') : ($coordinate >= 0 ? 'E' : 'W');
        $value = abs($coordinate);
        
        return sprintf('%.4f° %s', $value, $direction);
    }

    /**
     * Get direction in Indonesian
     * 
     * @param float $bearing
     * @return string
     */
    public static function getDirectionIndonesian($bearing)
    {
        $directions = [
            'Utara' => ['U', 'North'],
            'Timur Laut' => ['TL', 'Northeast'],
            'Timur' => ['T', 'East'],
            'Tenggara' => ['TG', 'Southeast'],
            'Selatan' => ['S', 'South'],
            'Barat Daya' => ['BD', 'Southwest'],
            'Barat' => ['B', 'West'],
            'Barat Laut' => ['BL', 'Northwest'],
        ];

        $index = round($bearing / 45) % 8;
        $dirArray = array_values($directions);
        
        return $dirArray[$index][0] ?? 'U';
    }

    /**
     * Get distance description
     * 
     * @param float $distance
     * @return string
     */
    public static function getDistanceDescription($distance)
    {
        if ($distance < 1) {
            return round($distance * 1000) . ' meter';
        } elseif ($distance < 1000) {
            return round($distance, 2) . ' km';
        } else {
            return round($distance / 1000, 2) . ' ribu km';
        }
    }

    /**
     * Validate coordinate
     * 
     * @param float $latitude
     * @param float $longitude
     * @return bool
     */
    public static function isValidCoordinate($latitude, $longitude)
    {
        return $latitude >= -90 && $latitude <= 90 && $longitude >= -180 && $longitude <= 180;
    }
}
