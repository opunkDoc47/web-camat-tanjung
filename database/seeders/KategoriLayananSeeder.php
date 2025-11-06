<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KategoriLayanan;

class KategoriLayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 5+ categories for layanan kantor camat tanjung
        KategoriLayanan::create([
            'nama_kategori' => 'Pelayanan Administrasi'
        ]);

        KategoriLayanan::create([
            'nama_kategori' => 'Pelayanan Kependudukan'
        ]);

        KategoriLayanan::create([
            'nama_kategori' => 'Pelayanan Perizinan'
        ]);

        KategoriLayanan::create([
            'nama_kategori' => 'Pelayanan Sosial'
        ]);

        KategoriLayanan::create([
            'nama_kategori' => 'Pelayanan Ekonomi'
        ]);

        KategoriLayanan::create([
            'nama_kategori' => 'Pelayanan Kesehatan'
        ]);
    }
}