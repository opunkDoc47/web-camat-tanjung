<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\KategoriLayanan;

class KategoriLayananTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test creating a new kategori layanan.
     */
    public function test_create_kategori_layanan()
    {
        $response = $this->postJson('/api/kategori-layanan', [
            'nama_kategori' => 'Test Kategori'
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('kategori_layanans', [
            'nama_kategori' => 'Test Kategori'
        ]);
    }

    /**
     * Test retrieving all kategori layanan.
     */
    public function test_get_all_kategori_layanan()
    {
        KategoriLayanan::factory()->count(3)->create();

        $response = $this->getJson('/api/kategori-layanan');

        $response->assertStatus(200);
        $response->assertJsonCount(3);
    }
}