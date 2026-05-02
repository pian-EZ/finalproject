<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    /**
     * Test home page loads
     */
    public function test_home_page_loads()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('home');
    }

    /**
     * Test home page has correct title
     */
    public function test_home_page_contains_features()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSeeText('Jadwal Solat Travel');
    }

    /**
     * Test home page has navigation links
     */
    public function test_home_page_has_navigation_links()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSeeText('Jadwal Solat');
        $response->assertSeeText('Kompas Kiblat');
        $response->assertSeeText('Makanan Halal');
        $response->assertSeeText('Al-Quran Digital');
    }
}
