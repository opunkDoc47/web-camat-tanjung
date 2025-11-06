<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Blog;
use App\Models\Category;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();
        
        if ($categories->isEmpty()) {
            $this->command->info('No categories found. Please run CategorySeeder first.');
            return;
        }
        
        $blogs = [
            [
                'title' => 'Pembangunan Infrastruktur di Kecamatan Tanjung',
                'category_id' => $categories->first()->id,
                'type' => 'Berita',
                'excerpt' => 'Kecamatan Tanjung terus berkomitmen untuk membangun infrastruktur yang mendukung kesejahteraan masyarakat.',
                'body' => 'Pemerintah Kecamatan Tanjung telah memulai serangkaian proyek pembangunan infrastruktur yang bertujuan untuk meningkatkan kualitas hidup masyarakat. Proyek-proyek ini mencakup perbaikan jalan, pembangunan jembatan, dan pengembangan fasilitas umum lainnya.',
                'status' => true,
            ],
            [
                'title' => 'Pengumuman Libur Hari Raya Idul Fitri',
                'category_id' => $categories->where('slug', 'pengumuman')->first()->id ?? $categories->first()->id,
                'type' => 'Pengumuman',
                'excerpt' => 'Diberitahukan kepada seluruh masyarakat bahwa kantor pemerintahan akan libur selama Hari Raya Idul Fitri.',
                'body' => 'Dengan hormat, kami sampaikan bahwa kantor pemerintahan Kecamatan Tanjung akan libur selama Hari Raya Idul Fitri 1445 H, terhitung mulai tanggal 10 April 2025 sampai dengan 17 April 2025. Pelayanan kembali dibuka pada hari Senin, 18 April 2025.',
                'status' => true,
            ],
        ];
        
        foreach ($blogs as $blogData) {
            Blog::firstOrCreate(
                ['title' => $blogData['title']],
                $blogData
            );
        }
    }
}
