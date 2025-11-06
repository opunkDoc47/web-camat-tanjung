@extends('frontend.layouts.app')

@section('title', $kategori->nama_kategori . ' - Kantor Camat Tanjung')
@section('meta_description', 'Layanan di bidang ' . $kategori->nama_kategori . ' dari Kantor Camat Tanjung - Portal resmi Kecamatan Tanjung untuk pelayanan publik')

@section('content')
<section class="w-full bg-secondary/30 py-20">
  <div class="container px-4">
    <div class="mb-12 text-center">
      <h1 class="mb-4 text-3xl font-bold md:text-4xl">{{ $kategori->nama_kategori }}</h1>
      <p class="mx-auto max-w-2xl text-muted-foreground">
        Berikut adalah daftar layanan yang tersedia di bidang/kasi {{ strtolower($kategori->nama_kategori) }}
      </p>
    </div>

    @if($formLayanans->count() > 0)
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($formLayanans as $form)
            <div class="group cursor-pointer rounded-xl border border-border/50 bg-card p-6 text-card-foreground shadow-sm transition-all hover:border-primary hover:shadow-lg">
                <!-- Icon -->
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary transition-all group-hover:scale-110 group-hover:bg-primary group-hover:text-primary-foreground">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
                        <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <path d="M16 13H8"/>
                        <path d="M16 17H8"/>
                        <path d="M10 9H8"/>
                    </svg>
                </div>
                
                <div class="flex items-start mb-4">
                    <div>
                        <h2 class="text-lg font-semibold mb-2">{{ $form->nama_layanan }}</h2>
                    </div>
                </div>
                
                @if($form->deskripsi)
                <p class="text-muted-foreground text-sm mb-4">
                    {{ Str::limit($form->deskripsi, 100) }}
                </p>
                @endif
                
                <div class="flex justify-between items-center">
                    <span class="text-xs text-muted-foreground">
                        Diperbarui {{ $form->updated_at->format('d M Y') }}
                    </span>
                    <a href="{{ route('frontend.layanan.detail-by-slug', $form->slug) }}" 
                       class="text-primary font-semibold text-sm flex items-center group-hover:underline">
                        Ajukan Permohonan
                        <i class="fas fa-arrow-right ml-1 text-xs"></i>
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
</section>

<section class="w-full bg-background py-20">
  <div class="container px-4">
    <div class="bg-green-50 rounded-lg p-6 md:p-8">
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
  </div>
</section>
@endsection