<?php

namespace Tests\Feature;

use Tests\TestCase;

class HalalFoodControllerTest extends TestCase
{
    /**
     * Test halal food page loads
     */
    public function test_halal_food_page_loads()
    {
        $response = $this->get('/makanan-halal');

        $response->assertStatus(200);
        $response->assertViewIs('halal-food');
    }

    /**
     * Test halal food with country query
     */
    public function test_halal_food_with_country_query()
    {
        $response = $this->get('/makanan-halal?country=japan');

        $response->assertStatus(200);
        $response->assertViewHas('country', 'japan');
        $response->assertViewHas('places');
    }

    /**
     * Test halal food API endpoint
     */
    public function test_halal_food_api_endpoint()
    {
        $response = $this->get('/api/halal-food/japan');

        $response->assertStatus(200);
        $data = $response->json();
        
        $this->assertIsArray($data);
        $this->assertCount(3, $data);
    }

    /**
     * Test halal food place structure
     */
    public function test_halal_food_place_structure()
    {
        $response = $this->get('/api/halal-food/japan');

        $response->assertStatus(200);
        $data = $response->json();
        
        foreach ($data as $place) {
            $this->assertArrayHasKey('name', $place);
            $this->assertArrayHasKey('location', $place);
            $this->assertArrayHasKey('lat', $place);
            $this->assertArrayHasKey('lng', $place);
            $this->assertArrayHasKey('address', $place);
            $this->assertArrayHasKey('rating', $place);
        }
    }

    /**
     * Test all supported countries have places
     */
    public function test_all_supported_countries_have_places()
    {
        $countries = ['japan', 'germany', 'usa', 'mexico', 'russia'];

        foreach ($countries as $country) {
            $response = $this->get("/api/halal-food/{$country}");
            $response->assertStatus(200);
            
            $data = $response->json();
            $this->assertCount(3, $data, "Country {$country} should have 3 places");
        }
    }

    /**
     * Test invalid country returns 404
     */
    public function test_invalid_country_returns_404()
    {
        $response = $this->get('/api/halal-food/invalid');

        $response->assertStatus(404);
    }
}
