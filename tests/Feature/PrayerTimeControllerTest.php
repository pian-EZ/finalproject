<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrayerTimeControllerTest extends TestCase
{
    /**
     * Test prayer times page loads
     */
    public function test_prayer_times_page_loads()
    {
        $response = $this->get('/jadwal-solat');

        $response->assertStatus(200);
        $response->assertViewIs('prayer-times');
    }

    /**
     * Test prayer times with country query
     */
    public function test_prayer_times_with_country_query()
    {
        $response = $this->get('/jadwal-solat?country=japan');

        $response->assertStatus(200);
        $response->assertViewHas('country', 'japan');
        $response->assertViewHas('prayerInfo');
    }

    /**
     * Test prayer times API endpoint
     */
    public function test_prayer_times_api_endpoint()
    {
        $response = $this->get('/api/prayer-times/japan');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'city',
            'timezone',
            'coordinates',
            'times'
        ]);
    }

    /**
     * Test invalid country returns 404
     */
    public function test_invalid_country_returns_404()
    {
        $response = $this->get('/api/prayer-times/invalid');

        $response->assertStatus(404);
    }

    /**
     * Test all supported countries
     */
    public function test_all_supported_countries()
    {
        $countries = ['japan', 'germany', 'usa', 'mexico', 'russia'];

        foreach ($countries as $country) {
            $response = $this->get("/jadwal-solat?country={$country}");
            $response->assertStatus(200);
        }
    }
}
