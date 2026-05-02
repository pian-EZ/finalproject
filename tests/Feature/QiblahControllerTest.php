<?php

namespace Tests\Feature;

use Tests\TestCase;

class QiblahControllerTest extends TestCase
{
    /**
     * Test qiblah page loads
     */
    public function test_qiblah_page_loads()
    {
        $response = $this->get('/kompas-kiblat');

        $response->assertStatus(200);
        $response->assertViewIs('qiblah');
    }

    /**
     * Test qiblah calculation with valid coordinates
     */
    public function test_qiblah_calculation_with_valid_coordinates()
    {
        $response = $this->post('/api/qiblah', [
            'latitude' => -6.2088,
            'longitude' => 106.8456
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'direction',
            'latitude',
            'longitude'
        ]);
    }

    /**
     * Test qiblah calculation fails without coordinates
     */
    public function test_qiblah_calculation_fails_without_coordinates()
    {
        $response = $this->post('/api/qiblah', []);

        $response->assertStatus(400);
    }

    /**
     * Test qiblah direction for Jakarta
     */
    public function test_qiblah_direction_for_jakarta()
    {
        $response = $this->post('/api/qiblah', [
            'latitude' => -6.2088,
            'longitude' => 106.8456
        ]);

        $response->assertStatus(200);
        $data = $response->json();
        
        // Direction to Mecca should be approximately 294-296 degrees
        $this->assertBetween($data['direction'], 290, 300);
    }

    /**
     * Test qiblah calculation for Sydney
     */
    public function test_qiblah_direction_for_sydney()
    {
        $response = $this->post('/api/qiblah', [
            'latitude' => -33.8688,
            'longitude' => 151.2093
        ]);

        $response->assertStatus(200);
        $data = $response->json();
        
        // Direction should be valid
        $this->assertGreaterThanOrEqual(0, $data['direction']);
        $this->assertLessThanOrEqual(360, $data['direction']);
    }
}
