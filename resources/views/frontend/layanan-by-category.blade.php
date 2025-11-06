@extends('frontend.layout')

@section('title', $kategori->nama_kategori . ' - Kantor Camat Tanjung')
@section('meta_description', 'Layanan di bidang ' . $kategori->nama_kategori . ' dari Kantor Camat Tanjung - Portal resmi Kecamatan Tanjung untuk pelayanan publik')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-green-800 mb-2">{{ $kategori->nama_kategori }}</h1>
        <p class="text-gray-600">
            Berikut adalah daftar layanan yang tersedia di bidang/kasi {{ strtolower($kategori->nama_kategori) }}
        </p>
    </div>

    @if($formLayanans->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($formLayanans as $form)
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                <div class="flex items-start mb-4">
                    <i class="fas fa-file-alt text-green-600 text-2xl mr-3"></i>
                    <h2 class="text-lg font-bold text-gray-800">{{ $form->nama_layanan }}</h2>
                </div>
                
                @if($form->deskripsi)
                <p class="text-gray-600 text-sm mb-4">
                    {{ Str::limit($form->deskripsi, 100) }}
                </p>
                @endif
                
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">
                        Diperbarui {{ $form->updated_at->format('d M Y') }}
                    </span>
                    <a href="{{ route('frontend.layanan.detail-by-slug', $form->slug) }}" 
                       class="bg-green-600 hover:bg-green-700 text-white text-sm font-bold py-2 px-4 rounded transition duration-300">
                        Ajukan Permohonan
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($formLayanans->hasPages())
        <div class="mt-8">
            {{ $formLayanans->links() }}
        </div>
        @endif
    @else
        <div class="text-center py-12">
            <i class="fas fa-file-alt text-gray-300 text-5xl mb-4"></i>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Tidak Ada Layanan Tersedia</h3>
            <p class="text-gray-600">
                Belum ada layanan yang tersedia untuk bidang/kasi {{ strtolower($kategori->nama_kategori) }}
            </p>
        </div>
    @endif
</div>

<div class="bg-green-50 rounded-lg p-6">
    <h2 class="text-xl font-bold text-green-800 mb-4">Petunjuk Penggunaan Layanan</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="flex items-start">
            <div class="bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 flex-shrink-0">
                1
            </div>
            <p class="text-gray-700">
                Pilih layanan yang ingin Anda akses dari daftar di atas
            </p>
        </div>
        <div class="flex items-start">
            <div class="bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 flex-shrink-0">
                2
            </div>
            <p class="text-gray-700">
                Klik tombol "Ajukan Permohonan" untuk melihat informasi lengkap layanan
            </p>
        </div>
        <div class="flex items-start">
            <div class="bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 flex-shrink-0">
                3
            </div>
            <p class="text-gray-700">
                Ikuti petunjuk pengisian formulir dan persyaratan yang diperlukan
            </p>
        </div>
    </div>
</div>
@endsection