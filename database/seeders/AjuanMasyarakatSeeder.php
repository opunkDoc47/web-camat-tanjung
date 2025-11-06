<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AjuanMasyarakat;
use App\Models\FormLayanan;

class AjuanMasyarakatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some sample form layanans
        $formLayanans = FormLayanan::limit(5)->get();
        
        foreach ($formLayanans as $formLayanan) {
            AjuanMasyarakat::factory()->count(3)->create([
                'form_layanan_id' => $formLayanan->id,
            ]);
        }
        
        // Create some additional ajuan with different statuses for testing
        $formLayanan = FormLayanan::first();
        if ($formLayanan) {
            // Create ajuan with 'setujui' status
            AjuanMasyarakat::factory()->create([
                'form_layanan_id' => $formLayanan->id,
                'status' => 'setujui',
                'alasan' => null,
            ]);
            
            // Create ajuan with 'tolak' status
            AjuanMasyarakat::factory()->create([
                'form_layanan_id' => $formLayanan->id,
                'status' => 'tolak',
                'alasan' => 'Dokumen tidak lengkap',
            ]);
            
            // Create ajuan with 'proses' status
            AjuanMasyarakat::factory()->create([
                'form_layanan_id' => $formLayanan->id,
                'status' => 'proses',
                'alasan' => null,
            ]);
        }
    }
}