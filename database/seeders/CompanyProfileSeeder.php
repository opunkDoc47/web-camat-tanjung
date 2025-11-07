<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CompanyProfile;

class CompanyProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CompanyProfile::create([
            'nama_company' => 'Kantor Camat Tanjung',
            'deskripsi' => 'Melayani masyarakat dengan sepenuh hati untuk Lombok Utara yang lebih baik.',
            'kabupaten_provinsi' => 'Lombok Utara, NTB',
            'alamat' => 'Jl. Raya Tanjung, Kec. Tanjung, Lombok Utara, NTB 83352',
            'no_telpon' => '(0370) 123456',
            'no_wa' => '6281234567890',
            'email' => 'camat.tanjung@lombokutara.go.id',
            'logo' => null,
            'jam_layanan' => json_encode([
                ['hari' => 'Senin - Kamis', 'jam' => '08:00 - 16:00 WITA'],
                ['hari' => 'Jumat', 'jam' => '08:00 - 16:30 WITA'],
                ['hari' => 'Sabtu - Minggu', 'jam' => 'Libur']
            ]),
            'instagram_url' => null,
            'facebook_url' => null,
            'youtube_url' => null,
        ]);
    }
}