<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\KategoriLayanan;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FormLayanan>
 */
class FormLayananFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $namaLayanan = $this->faker->sentence(3);
        
        return [
            'id' => Str::uuid()->toString(),
            'kategori_layanan_id' => KategoriLayanan::factory(),
            'nama_layanan' => $namaLayanan,
            'slug' => Str::slug($namaLayanan),
            'deskripsi' => $this->faker->paragraph,
            'listinputan' => json_encode([
                [
                    'nama' => 'whatsapp',
                    'type' => 'number'
                ],
                [
                    'nama' => 'nama_lengkap',
                    'type' => 'text'
                ],
                [
                    'nama' => 'email',
                    'type' => 'email'
                ],
                [
                    'nama' => 'alamat',
                    'type' => 'textarea'
                ]
            ]),
        ];
    }
}