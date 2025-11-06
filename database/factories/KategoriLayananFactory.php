<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\KategoriLayanan>
 */
class KategoriLayananFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $kategoriNames = [
            'Pelayanan Administrasi',
            'Pelayanan Kependudukan',
            'Pelayanan Perizinan',
            'Pelayanan Sosial',
            'Pelayanan Umum'
        ];
        
        $namaKategori = $this->faker->randomElement($kategoriNames);
        
        return [
            'id' => Str::uuid()->toString(),
            'nama_kategori' => $namaKategori,
            'slug' => Str::slug($namaKategori),
        ];
    }
}