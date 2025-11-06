<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FormLayanan;
use App\Models\KategoriLayanan;

class FormLayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoriAdministrasi = KategoriLayanan::where('nama_kategori', 'Pelayanan Administrasi')->first();
        $kategoriKependudukan = KategoriLayanan::where('nama_kategori', 'Pelayanan Kependudukan')->first();
        $kategoriPerizinan = KategoriLayanan::where('nama_kategori', 'Pelayanan Perizinan')->first();
        $kategoriSosial = KategoriLayanan::where('nama_kategori', 'Pelayanan Sosial')->first();
        $kategoriEkonomi = KategoriLayanan::where('nama_kategori', 'Pelayanan Ekonomi')->first();
        $kategoriKesehatan = KategoriLayanan::where('nama_kategori', 'Pelayanan Kesehatan')->first();
        
        // Pelayanan Administrasi - 3+ services
        FormLayanan::create([
            'kategori_layanan_id' => $kategoriAdministrasi->id,
            'nama_layanan' => 'Surat Keterangan Domisili',
            'deskripsi' => 'Surat keterangan domisili diperlukan untuk membuktikan bahwa seseorang bertempat tinggal atau memiliki kedudukan tetap di suatu wilayah. Surat ini biasanya digunakan untuk keperluan administrasi, pendidikan, atau keperluan lainnya.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Lengkap', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Alamat Lengkap', 'type' => 'textarea'],
                ['nama' => 'Keperluan', 'type' => 'textarea']
            ])
        ]);

        FormLayanan::create([
            'kategori_layanan_id' => $kategoriAdministrasi->id,
            'nama_layanan' => 'Surat Keterangan Usaha',
            'deskripsi' => 'Surat keterangan usaha diperlukan untuk membuktikan bahwa seseorang memiliki usaha yang sah dan aktif. Surat ini digunakan untuk berbagai keperluan seperti pengajuan pinjaman, perizinan, atau keperluan administrasi lainnya.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Lengkap', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Nama Usaha', 'type' => 'text'],
                ['nama' => 'Alamat Usaha', 'type' => 'textarea'],
                ['nama' => 'Jenis Usaha', 'type' => 'text']
            ])
        ]);

        FormLayanan::create([
            'kategori_layanan_id' => $kategoriAdministrasi->id,
            'nama_layanan' => 'Surat Keterangan Tidak Mampu',
            'deskripsi' => 'Surat keterangan tidak mampu diperlukan untuk membuktikan kondisi ekonomi seseorang yang kurang mampu. Surat ini biasanya digunakan untuk pengajuan bantuan, beasiswa, atau keperluan sosial lainnya.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Lengkap', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Alamat Lengkap', 'type' => 'textarea'],
                ['nama' => 'Penghasilan Bulanan', 'type' => 'number'],
                ['nama' => 'Jumlah Tanggungan', 'type' => 'number']
            ])
        ]);

        // Pelayanan Kependudukan - 3+ services
        FormLayanan::create([
            'kategori_layanan_id' => $kategoriKependudukan->id,
            'nama_layanan' => 'Pembuatan Kartu Keluarga',
            'deskripsi' => 'Pembuatan kartu keluarga baru untuk keluarga yang belum memiliki atau keluarga baru hasil pernikahan. Kartu keluarga merupakan dokumen penting yang memuat data keluarga sebagai satu kesatuan.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Kepala Keluarga', 'type' => 'text'],
                ['nama' => 'NIK Kepala Keluarga', 'type' => 'number'],
                ['nama' => 'Alamat Lengkap', 'type' => 'textarea'],
                ['nama' => 'Kode Pos', 'type' => 'number'],
                ['nama' => 'Jumlah Anggota Keluarga', 'type' => 'number']
            ])
        ]);

        FormLayanan::create([
            'kategori_layanan_id' => $kategoriKependudukan->id,
            'nama_layanan' => 'Perubahan Data KK',
            'deskripsi' => 'Perubahan data pada kartu keluarga karena adanya perubahan status seperti pernikahan, perceraian, kematian, atau perubahan data pribadi anggota keluarga.',
            'listinputan' => json_encode([
                ['nama' => 'Nomor KK', 'type' => 'number'],
                ['nama' => 'Nama Lengkap', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Perubahan yang Dibutuhkan', 'type' => 'textarea']
            ])
        ]);

        FormLayanan::create([
            'kategori_layanan_id' => $kategoriKependudukan->id,
            'nama_layanan' => 'Pindah Kependudukan',
            'deskripsi' => 'Pelayanan pindah kependudukan untuk warga yang pindah domisili ke wilayah lain. Proses ini mencakup perubahan data kependudukan sesuai dengan alamat baru.',
            'listinputan' => json_encode([
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Nama Lengkap', 'type' => 'text'],
                ['nama' => 'Alamat Asal', 'type' => 'textarea'],
                ['nama' => 'Alamat Tujuan', 'type' => 'textarea'],
                ['nama' => 'Alasan Pindah', 'type' => 'textarea']
            ])
        ]);

        // Pelayanan Perizinan - 3+ services
        FormLayanan::create([
            'kategori_layanan_id' => $kategoriPerizinan->id,
            'nama_layanan' => 'Izin Usaha Mikro',
            'deskripsi' => 'Izin usaha mikro untuk usaha kecil dengan modal di bawah 500 juta rupiah. Izin ini diperlukan untuk legalitas usaha dan mendapatkan perlindungan hukum.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Pemohon', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Nama Usaha', 'type' => 'text'],
                ['nama' => 'Alamat Usaha', 'type' => 'textarea'],
                ['nama' => 'Modal Usaha', 'type' => 'number'],
                ['nama' => 'Jumlah Karyawan', 'type' => 'number']
            ])
        ]);

        FormLayanan::create([
            'kategori_layanan_id' => $kategoriPerizinan->id,
            'nama_layanan' => 'Izin Keramaian',
            'deskripsi' => 'Izin keramaian diperlukan untuk acara atau kegiatan yang melibatkan banyak orang dan berpotensi menimbulkan keramaian di area publik.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Pemohon', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Alamat Lengkap', 'type' => 'textarea'],
                ['nama' => 'Acara', 'type' => 'text'],
                ['nama' => 'Tanggal Acara', 'type' => 'date'],
                ['nama' => 'Lokasi Acara', 'type' => 'textarea']
            ])
        ]);

        FormLayanan::create([
            'kategori_layanan_id' => $kategoriPerizinan->id,
            'nama_layanan' => 'Izin Mendirikan Bangunan',
            'deskripsi' => 'Izin mendirikan bangunan (IMB) diperlukan sebelum membangun rumah, ruko, atau bangunan lainnya untuk memastikan sesuai dengan peraturan teknis dan tata ruang.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Pemohon', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Alamat Lengkap', 'type' => 'textarea'],
                ['nama' => 'Luas Bangunan', 'type' => 'number'],
                ['nama' => 'Jenis Bangunan', 'type' => 'text'],
                ['nama' => 'Lokasi Bangunan', 'type' => 'textarea']
            ])
        ]);

        // Pelayanan Sosial - 3+ services
        FormLayanan::create([
            'kategori_layanan_id' => $kategoriSosial->id,
            'nama_layanan' => 'Bantuan Sosial',
            'deskripsi' => 'Program bantuan sosial untuk warga kurang mampu yang membutuhkan bantuan dalam bentuk uang, sembako, atau kebutuhan pokok lainnya.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Lengkap', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Alamat Lengkap', 'type' => 'textarea'],
                ['nama' => 'Penghasilan Bulanan', 'type' => 'number'],
                ['nama' => 'Jumlah Tanggungan', 'type' => 'number'],
                ['nama' => 'Alasan Membutuhkan Bantuan', 'type' => 'textarea']
            ])
        ]);

        FormLayanan::create([
            'kategori_layanan_id' => $kategoriSosial->id,
            'nama_layanan' => 'Pengaduan Masyarakat',
            'deskripsi' => 'Sistem pengaduan masyarakat untuk menyampaikan keluhan, masukan, atau laporan terkait pelayanan publik atau masalah sosial di wilayah kecamatan.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Lengkap', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Alamat Lengkap', 'type' => 'textarea'],
                ['nama' => 'Nomor Telepon', 'type' => 'text'],
                ['nama' => 'Isi Pengaduan', 'type' => 'textarea']
            ])
        ]);

        FormLayanan::create([
            'kategori_layanan_id' => $kategoriSosial->id,
            'nama_layanan' => 'Rekomendasi Beasiswa',
            'deskripsi' => 'Rekomendasi beasiswa untuk siswa berprestasi yang kurang mampu untuk mendapatkan bantuan pendidikan dari pemerintah atau lembaga lainnya.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Lengkap', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Alamat Lengkap', 'type' => 'textarea'],
                ['nama' => 'Nama Sekolah', 'type' => 'text'],
                ['nama' => 'Kelas', 'type' => 'text'],
                ['nama' => 'Prestasi Akademik', 'type' => 'textarea']
            ])
        ]);

        // Pelayanan Ekonomi - 3+ services
        FormLayanan::create([
            'kategori_layanan_id' => $kategoriEkonomi->id,
            'nama_layanan' => 'Pendaftaran UMKM',
            'deskripsi' => 'Pendaftaran usaha mikro, kecil, dan menengah (UMKM) untuk mendapatkan legalitas usaha dan akses terhadap berbagai program pemerintah.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Pemilik', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Nama Usaha', 'type' => 'text'],
                ['nama' => 'Alamat Usaha', 'type' => 'textarea'],
                ['nama' => 'Sektor Usaha', 'type' => 'text'],
                ['nama' => 'Omzet Bulanan', 'type' => 'number']
            ])
        ]);

        FormLayanan::create([
            'kategori_layanan_id' => $kategoriEkonomi->id,
            'nama_layanan' => 'Pelatihan Kewirausahaan',
            'deskripsi' => 'Program pelatihan kewirausahaan untuk meningkatkan kemampuan dan keterampilan wirausaha masyarakat di wilayah kecamatan.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Lengkap', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Alamat Lengkap', 'type' => 'textarea'],
                ['nama' => 'Nomor Telepon', 'type' => 'text'],
                ['nama' => 'Jenis Pelatihan yang Diinginkan', 'type' => 'text']
            ])
        ]);

        FormLayanan::create([
            'kategori_layanan_id' => $kategoriEkonomi->id,
            'nama_layanan' => 'Bantuan Modal Usaha',
            'deskripsi' => 'Program bantuan modal usaha untuk pengembangan usaha mikro dan kecil yang memiliki potensi namun membutuhkan tambahan modal.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Lengkap', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Alamat Lengkap', 'type' => 'textarea'],
                ['nama' => 'Nama Usaha', 'type' => 'text'],
                ['nama' => 'Jenis Usaha', 'type' => 'text'],
                ['nama' => 'Besaran Modal yang Dibutuhkan', 'type' => 'number']
            ])
        ]);

        // Pelayanan Kesehatan - 3+ services
        FormLayanan::create([
            'kategori_layanan_id' => $kategoriKesehatan->id,
            'nama_layanan' => 'Pendaftaran BPJS',
            'deskripsi' => 'Pendaftaran peserta baru untuk program Jaminan Kesehatan Nasional (JKN) BPJS Kesehatan agar dapat menikmati fasilitas kesehatan.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Lengkap', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Alamat Lengkap', 'type' => 'textarea'],
                ['nama' => 'Tanggal Lahir', 'type' => 'date'],
                ['nama' => 'Jenis Kelamin', 'type' => 'select'],
                ['nama' => 'Nomor Telepon', 'type' => 'text']
            ])
        ]);

        FormLayanan::create([
            'kategori_layanan_id' => $kategoriKesehatan->id,
            'nama_layanan' => 'Surat Rujukan',
            'deskripsi' => 'Penerbitan surat rujukan untuk pasien yang perlu mendapatkan pelayanan kesehatan di fasilitas kesehatan tingkat lanjut.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Pasien', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Alamat Lengkap', 'type' => 'textarea'],
                ['nama' => 'Faskes Awal', 'type' => 'text'],
                ['nama' => 'Faskes Tujuan', 'type' => 'text'],
                ['nama' => 'Diagnosis Awal', 'type' => 'textarea']
            ])
        ]);

        FormLayanan::create([
            'kategori_layanan_id' => $kategoriKesehatan->id,
            'nama_layanan' => 'Vaksinasi',
            'deskripsi' => 'Program vaksinasi untuk pencegahan penyakit menular dengan memberikan imunisasi sesuai jadwal vaksinasi nasional.',
            'listinputan' => json_encode([
                ['nama' => 'Nama Lengkap', 'type' => 'text'],
                ['nama' => 'NIK', 'type' => 'number'],
                ['nama' => 'Alamat Lengkap', 'type' => 'textarea'],
                ['nama' => 'Tanggal Lahir', 'type' => 'date'],
                ['nama' => 'Jenis Vaksin', 'type' => 'select'],
                ['nama' => 'Tanggal Vaksinasi', 'type' => 'date']
            ])
        ]);
    }
}