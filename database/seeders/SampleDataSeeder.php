<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KategoriLayanan;
use App\Models\FormLayanan;
use App\Models\AjuanMasyarakat;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample categories
        $categories = KategoriLayanan::factory()->count(5)->create();
        
        // Create sample services for each category
        foreach ($categories as $category) {
            FormLayanan::factory()->count(3)->create([
                'kategori_layanan_id' => $category->id,
            ]);
        }
        
        // Create sample applications
        $formLayanans = FormLayanan::all();
        foreach ($formLayanans as $formLayanan) {
            AjuanMasyarakat::factory()->count(2)->create([
                'form_layanan_id' => $formLayanan->id,
            ]);
        }
        
        // Create some applications with specific statuses for testing
        $firstFormLayanan = FormLayanan::first();
        if ($firstFormLayanan) {
            // Create applications with different statuses
            AjuanMasyarakat::factory()->create([
                'form_layanan_id' => $firstFormLayanan->id,
                'status' => 'setujui',
            ]);
            
            AjuanMasyarakat::factory()->create([
                'form_layanan_id' => $firstFormLayanan->id,
                'status' => 'tolak',
                'alasan' => 'Dokumen tidak lengkap',
            ]);
            
            AjuanMasyarakat::factory()->create([
                'form_layanan_id' => $firstFormLayanan->id,
                'status' => 'proses',
            ]);
        }
    }
}