<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\FormLayanan;
use App\Models\KategoriLayanan;

class FormLayananTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /** @test */
    public function create_form_layanan()
    {
        $kategori = KategoriLayanan::factory()->create();

        // Verify the category was created
        $this->assertDatabaseHas('kategori_layanans', [
            'id' => $kategori->id
        ]);

        $data = [
            'kategori_layanan_id' => $kategori->id,
            'nama_layanan' => 'Form Test'
        ];

        $response = $this->actingAs($this->user)
                         ->post(route('admin.form-layanan.store'), $data);

        // Check the response status
        $response->assertStatus(302);
        
        // Check if success message is in session
        $response->assertSessionHas('success');

        // Check if the form was created
        $this->assertDatabaseHas('form_layanans', [
            'kategori_layanan_id' => $kategori->id,
            'nama_layanan' => 'Form Test'
        ]);
    }

    /** @test */
    public function get_all_form_layanan()
    {
        $kategori = KategoriLayanan::factory()->create();
        FormLayanan::factory()->create([
            'kategori_layanan_id' => $kategori->id,
            'nama_layanan' => 'Form Test 1',
            'listinputan' => json_encode([
                ['nama' => 'Nama Lengkap', 'type' => 'text']
            ])
        ]);
        FormLayanan::factory()->create([
            'kategori_layanan_id' => $kategori->id,
            'nama_layanan' => 'Form Test 2',
            'listinputan' => json_encode([
                ['nama' => 'Email', 'type' => 'email']
            ])
        ]);

        $response = $this->actingAs($this->user)
                         ->get(route('admin.form-layanan.index'));

        $response->assertStatus(200);
        $response->assertViewHas('formLayanans');
    }
}