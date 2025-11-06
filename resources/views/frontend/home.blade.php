@extends('frontend.layout')

@section('title', 'Beranda - Kantor Camat Tanjung')
@section('meta_description', 'Beranda Kantor Camat Tanjung - Portal resmi Kecamatan Tanjung untuk pelayanan publik dan informasi terkini')

@section('content')
<!-- 🌄 Hero Section -->
<section class="relative bg-gradient-to-r from-green-700 via-green-600 to-green-500 text-white overflow-hidden min-h-[90vh] flex items-center rounded-2xl shadow-lg mb-16">
    <div class="absolute inset-0">
        <img src="{{ asset('assets/img/hero.png') }}" alt="Kantor Camat Tanjung" class="w-full h-full object-cover opacity-20">
    </div>

    <div class="relative z-10 container mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <div data-aos="fade-right">
            <h1 class="text-4xl md:text-5xl font-extrabold leading-tight mb-6">
                Selamat Datang di <br>
                <span class="text-yellow-300">Kantor Camat Tanjung</span>
            </h1>
            <p class="text-lg md:text-xl mb-6 text-green-50">
                Kami hadir untuk memberikan pelayanan publik yang cepat, transparan, dan ramah kepada seluruh masyarakat Kecamatan Tanjung.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="#services" class="bg-white text-green-700 font-semibold px-6 py-3 rounded-xl hover:bg-green-100 shadow-lg transition duration-300 inline-flex items-center">
                    <i class="fas fa-handshake mr-2"></i> Lihat Layanan
                </a>
                <a href="{{ route('frontend.layanan.all') }}" class="border border-white hover:bg-white hover:text-green-700 font-semibold px-6 py-3 rounded-xl transition duration-300 inline-flex items-center">
                    <i class="fas fa-paper-plane mr-2"></i> Ajukan Layanan Sekarang
                </a>
            </div>
        </div>

        <div data-aos="fade-left" class="flex justify-center md:justify-end">
            <img src="{{ asset('assets/img/hero.png') }}" alt="Pelayanan Camat Tanjung" class="rounded-2xl shadow-2xl w-full max-w-md">
        </div>
    </div>
</section>

<!-- 💼 Services Section -->
<section id="services" class="bg-white rounded-2xl shadow-md p-10 mb-16">
    <h2 class="text-3xl font-extrabold text-green-800 mb-10 text-center">💼 Layanan Publik Kecamatan Tanjung</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($kategoriLayanans as $kategori)
        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center mb-4">
                <div class="bg-green-100 p-3 rounded-xl mr-4">
                    <i class="fas fa-folder text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800">{{ $kategori->nama_kategori }}</h3>
            </div>
            <p class="text-gray-600 text-sm mb-4">
                Layanan yang dikelola oleh <span class="font-medium">{{ strtolower($kategori->nama_kategori) }}</span>.
            </p>

            @php
                $services = \App\Models\FormLayanan::where('kategori_layanan_id', $kategori->id)->limit(3)->get();
            @endphp

            @if($services->count() > 0)
            <ul class="space-y-2 mb-4">
                @foreach($services as $service)
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 text-sm mt-1 mr-2"></i>
                    <span class="text-gray-700 text-sm">{{ $service->nama_layanan }}</span>
                </li>
                @endforeach
            </ul>
            @endif

            <a href="{{ route('frontend.layanan.by-category-slug', $kategori->slug) }}" 
               class="text-green-600 hover:text-green-800 font-semibold text-sm flex items-center">
                Lihat semua layanan <i class="fas fa-arrow-right ml-1 text-xs"></i>
            </a>
        </div>
        @endforeach
    </div>
</section>

<!-- 📰 Recent Blogs Section -->
<section class="bg-gradient-to-br from-white to-green-50 rounded-3xl shadow-xl p-8 md:p-10 mb-16 border border-green-100">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h2 class="text-2xl md:text-3xl font-extrabold text-green-800 flex items-center gap-2">
                <i class="fas fa-newspaper text-green-600"></i>
                Berita & Pengumuman Terbaru
            </h2>
            <p class="text-gray-600 mt-2">Temukan informasi terkini seputar Kecamatan Tanjung</p>
        </div>
        <a href="{{ route('frontend.blog.index') }}" class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold px-5 py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 flex items-center gap-2">
            <span>Lihat semua</span>
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    @if(isset($recentBlogs) && $recentBlogs->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($recentBlogs as $blog)
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100 flex flex-col h-full">
                    @if($blog->image)
                        <div class="overflow-hidden h-48">
                            <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                        </div>
                    @else
                        <div class="bg-gradient-to-r from-green-400 to-green-600 h-48 flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-5xl opacity-30"></i>
                        </div>
                    @endif
                    <div class="p-5 flex flex-col flex-grow">
                        <div class="flex justify-between items-start mb-3">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                {{ $blog->type == 'Berita' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                {{ $blog->type }}
                            </span>
                            <span class="text-xs text-gray-500 whitespace-nowrap">{{ $blog->formatted_published_at }}</span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2">{{ $blog->title }}</h3>
                        <p class="text-gray-600 text-sm mb-4 flex-grow line-clamp-3">{{ $blog->excerpt }}</p>
                        <a href="{{ route('frontend.blog.show', $blog->slug) }}" 
                           class="mt-auto text-green-600 hover:text-green-800 font-semibold text-sm flex items-center gap-1 w-fit group">
                            Baca selengkapnya 
                            <i class="fas fa-arrow-right ml-1 transition-transform duration-200 group-hover:translate-x-1"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12 bg-white rounded-2xl shadow-sm border border-gray-100">
            <i class="fas fa-newspaper text-5xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-medium text-gray-700 mb-2">Belum ada berita</h3>
            <p class="text-gray-500 max-w-md mx-auto">Belum ada berita atau pengumuman yang dipublikasikan.</p>
        </div>
    @endif
</section>

<!-- 📄 Recent Documents Section -->
<section class="bg-white rounded-2xl shadow-md p-8 md:p-10 mb-16">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h2 class="text-2xl md:text-3xl font-extrabold text-green-800 flex items-center gap-2">
                <i class="fas fa-file-pdf text-red-600"></i>
                Dokumen Terbaru
            </h2>
            <p class="text-gray-600 mt-2">Dokumen resmi dari Kantor Camat Tanjung</p>
        </div>
        <a href="{{ route('frontend.document.index') }}" class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold px-5 py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 flex items-center gap-2">
            <span>Lihat semua</span>
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    @if(isset($recentDocuments) && $recentDocuments->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($recentDocuments as $document)
                <div class="bg-gradient-to-br from-gray-50 to-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col h-full">
                    <div class="p-5 flex flex-col flex-grow">
                        <div class="flex justify-center items-center mb-4">
                            <div class="bg-red-100 p-3 rounded-full">
                                <i class="fas fa-file-pdf text-red-600 text-2xl"></i>
                            </div>
                        </div>
                        <h3 class="text-md font-bold text-gray-800 mb-2 line-clamp-2 text-center">{{ $document->title }}</h3>
                        <div class="mt-auto pt-2">
                            <a href="{{ route('frontend.document.download', $document) }}" 
                               class="w-full bg-red-600 hover:bg-red-700 text-white font-medium text-sm py-2 rounded-lg flex items-center justify-center gap-2 transition duration-300">
                                <i class="fas fa-download"></i>
                                <span>Unduh</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-8 bg-gray-50 rounded-xl border border-gray-100">
            <i class="fas fa-file-pdf text-5xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-medium text-gray-700 mb-2">Belum ada dokumen</h3>
            <p class="text-gray-500 max-w-md mx-auto">Belum ada dokumen yang diunggah.</p>
        </div>
    @endif
</section>

<!-- 🖼️ Recent Gallery Section -->
<section class="bg-white rounded-2xl shadow-md p-8 md:p-10 mb-16">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h2 class="text-2xl md:text-3xl font-extrabold text-green-800 flex items-center gap-2">
                <i class="fas fa-images text-blue-600"></i>
                Galeri Terbaru
            </h2>
            <p class="text-gray-600 mt-2">Kegiatan dan dokumentasi dari Kantor Camat Tanjung</p>
        </div>
        <a href="{{ route('frontend.gallery.index') }}" class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold px-5 py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 flex items-center gap-2">
            <span>Lihat semua</span>
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    @if(isset($recentGalleries) && $recentGalleries->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($recentGalleries as $gallery)
                <div class="bg-gradient-to-br from-gray-50 to-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col h-full">
                    @if($gallery->image)
                        <div class="overflow-hidden h-40">
                            <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                        </div>
                    @else
                        <div class="bg-gradient-to-r from-blue-400 to-blue-600 h-40 flex items-center justify-center">
                            <i class="fas fa-image text-white text-3xl opacity-30"></i>
                        </div>
                    @endif
                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="text-md font-bold text-gray-800 mb-2 line-clamp-2">{{ $gallery->title }}</h3>
                        <p class="text-xs text-gray-500 mt-auto">{{ $gallery->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-8 bg-gray-50 rounded-xl border border-gray-100">
            <i class="fas fa-images text-5xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-medium text-gray-700 mb-2">Belum ada galeri</h3>
            <p class="text-gray-500 max-w-md mx-auto">Belum ada gambar yang diunggah.</p>
        </div>
    @endif
</section>

<!-- 🤝 CTA Section -->
<section class="bg-gradient-to-r from-green-700 via-green-600 to-green-500 text-white rounded-2xl shadow-lg p-12 md:p-16 text-center">
    <h2 class="text-3xl font-bold mb-4">Butuh Bantuan atau Ingin Mengajukan Layanan?</h2>
    <p class="text-lg mb-8">Kami siap membantu setiap warga Kecamatan Tanjung. Klik tombol di bawah untuk memulai pengajuan layanan secara online.</p>
    <a href="{{ route('frontend.layanan.all') }}" 
       class="bg-white text-green-700 hover:bg-green-100 font-bold px-8 py-4 rounded-xl shadow-lg inline-flex items-center transition duration-300">
        <i class="fas fa-paper-plane mr-2"></i> Ajukan Layanan Sekarang
    </a>
</section>
@endsection