<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->withoutVite();

        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_all_public_pages_are_available(): void
    {
        $this->withoutVite();

        foreach ([
            '/' => 'Ruang nyaman',
            '/kamar' => 'Rp 250.000',
            '/fasilitas-aturan' => 'Fasilitas',
            '/galeri' => 'FOTO ILUSTRASI',
            '/lokasi' => 'Gedog',
            '/kontak' => 'WhatsApp',
        ] as $uri => $content) {
            $this->get($uri)->assertOk()->assertSee($content);
        }
    }

    public function test_gallery_uses_only_available_local_photos(): void
    {
        $this->withoutVite();

        $this->get('/galeri')
            ->assertOk()
            ->assertSee('images/luar.jpg')
            ->assertSee('images/kamar.jpg')
            ->assertDontSee('unsplash.com')
            ->assertDontSee('FOTO ILUSTRASI');

        $this->get('/')
            ->assertOk()
            ->assertSee('images/luar.jpg')
            ->assertSee('images/parkiran.jpg')
            ->assertDontSee('unsplash.com');
    }
}
