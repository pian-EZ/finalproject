<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HalalFoodController extends Controller
{
    private $halalPlaces = [
        'japan' => [
            [
                'name' => 'Wagyu (Halal) Ramen Noodle Shinjuku Kabuki Restaurant',
                'location' => 'Tokyo, Shinjuku',
                'lat' => 35.696538864858965,
                'lng' => 139.68505182431787,
                'address' => 'Jepang, 〒169-0073 Tokyo, Shinjuku City, Hyakunincho, 1 Chome−1−27 2F',
                'rating' => 4.7
            ],
            [
                'name' => 'Tokyo Chinese Muslim Restaurant',
                'location' => 'Tokyo',
                'lat' => 35.6960617168288,
                'lng' => 139.63355963896515,
                'address' => 'Jepang, 〒130-0022 Tokyo, Sumida City, Kotobashi, 2 Chome−18−6 地下 一階',
                'rating' => 3.9
            ],
            [
                'name' => 'Osaka Spice & Halal Food',
                'location' => 'Osaka',
                'lat' => 34.68344718641984,
                'lng' => 135.48199040234022,
                'address' => 'Jepang, 〒530-0012 Osaka, Kita Ward, Shibata, 2 Chome−2−8 幸福相互ビル 3F',
                'rating' => 4.3
            ]
            
        ],
        'germany' => [
            [
                'name' => 'Adhan Restaurant',
                'location' => 'Berlin, Neukölln',
                'lat' => 52.4811,
                'lng' => 13.4328,
                'address' => 'Sonnenallee 78, 12045 Berlin, Germany',
                'rating' => 4.6
            ],
            [
                'name' => 'Mediterranean Halal Kebab',
                'location' => 'Berlin, Kreuzberg',
                'lat' => 52.5034,
                'lng' => 13.3972,
                'address' => 'Mehringdamm 72, 10961 Berlin, Germany',
                'rating' => 4.4
            ],
            [
                'name' => 'Al Quds Supermarket',
                'location' => 'Berlin',
                'lat' => 52.5200,
                'lng' => 13.4050,
                'address' => 'Kurfürstendamm 32, 10719 Berlin, Germany',
                'rating' => 4.2
            ]
        ],
        'usa' => [
            [
                'name' => 'Haandi Restaurant',
                'location' => 'New York, Manhattan',
                'lat' => 40.7614,
                'lng' => -73.9776,
                'address' => '113 E. 34th St, New York, NY 10016, USA',
                'rating' => 4.5
            ],
            [
                'name' => 'Hawa',
                'location' => 'New York, Queens',
                'lat' => 40.7282,
                'lng' => -73.7949,
                'address' => '67-41 Austin St, Forest Hills, NY 11375, USA',
                'rating' => 4.6
            ],
            [
                'name' => 'Ayada Thai',
                'location' => 'New York, Queens',
                'lat' => 40.7505,
                'lng' => -73.8736,
                'address' => '77-91 Myrtle Ave, Glendale, NY 11385, USA',
                'rating' => 4.7
            ]
        ],
        'mexico' => [
            [
                'name' => 'El Kebab de Estambul',
                'location' => 'Mexico City, Centro',
                'lat' => 19.4326,
                'lng' => -99.1332,
                'address' => 'Calle de Soto 34, Centro, 06500 Mexico City, Mexico',
                'rating' => 4.5
            ],
            [
                'name' => 'Halal Grill México',
                'location' => 'Mexico City, Polanco',
                'lat' => 19.4365,
                'lng' => -99.1948,
                'address' => 'Av. Presidente Masaryk 201, Polanco, 11550 Mexico City, Mexico',
                'rating' => 4.6
            ],
            [
                'name' => 'Istanbul Kebab House',
                'location' => 'Mexico City, Condesa',
                'lat' => 19.4387,
                'lng' => -99.1688,
                'address' => 'Calle Tamaulipas 98, Condesa, 06140 Mexico City, Mexico',
                'rating' => 4.4
            ]
        ],
        'russia' => [
            [
                'name' => 'Halal House Moscow',
                'location' => 'Moscow, Central',
                'lat' => 55.7558,
                'lng' => 37.6173,
                'address' => 'Bolshaya Dmitrovka, 14, Moscow, 101000, Russia',
                'rating' => 4.5
            ],
            [
                'name' => 'Ararat Restaurant',
                'location' => 'Moscow, Arbat',
                'lat' => 55.7525,
                'lng' => 37.5966,
                'address' => 'Old Arbat Street, 37, Moscow, 119002, Russia',
                'rating' => 4.6
            ],
            [
                'name' => 'Caucasus Halal Grill',
                'location' => 'Moscow, South',
                'lat' => 55.6740,
                'lng' => 37.6392,
                'address' => 'Leninsky Prospekt, 60, Moscow, 119991, Russia',
                'rating' => 4.3
            ]
        ]
    ];

    public function index(Request $request)
    {
        $country = $request->query('country', 'japan');
        
        if (!isset($this->halalPlaces[$country])) {
            $country = 'japan';
        }

        $places = $this->halalPlaces[$country];
        $countries = array_keys($this->halalPlaces);

        return view('halal-food', [
            'country' => $country,
            'places' => $places,
            'countries' => $countries
        ]);
    }

    public function getPlaces($country)
    {
        if (!isset($this->halalPlaces[$country])) {
            return response()->json(['error' => 'Country not found'], 404);
        }

        return response()->json($this->halalPlaces[$country]);
    }
}
