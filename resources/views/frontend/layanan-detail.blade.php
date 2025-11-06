@extends('frontend.layouts.app')

@section('title', $formLayanan->nama_layanan . ' - Kantor Camat Tanjung')
@section('meta_description', 'Detail layanan ' . $formLayanan->nama_layanan . ' dari Kantor Camat Tanjung - Portal resmi Kecamatan Tanjung untuk pelayanan publik')

@section('content')
<section class="w-full  py-10">
  <div class="container px-4 mx-auto max-w-6xl">
    <div class="mb-8">
      {{-- <a href="{{ route('frontend.layanan.by-category-slug', $formLayanan->kategoriLayanan->slug) }}" 
         class="text-primary hover:underline flex items-center mb-4 transition duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 mr-2">
          <path d="m12 19-7-7 7-7"/>
          <path d="M19 12H5"/>
        </svg>
        Kembali ke {{ $formLayanan->kategoriLayanan->nama_kategori }}
      </a> --}}
      
      <!-- Success Message -->
      @if(session('success'))
      <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800">
        <div class="flex">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mr-2 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
          </svg>
          <div>
            <strong class="font-medium">Berhasil!</strong>
            <p class="mt-1">{{ session('success') }}</p>
          </div>
        </div>
      </div>
      @endif
      
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-foreground mb-2">{{ $formLayanan->nama_layanan }}</h1>
        <p class="text-muted-foreground max-w-2xl mx-auto">
          Layanan yang dikelola oleh bidang/kasi {{ $formLayanan->kategoriLayanan->nama_kategori }}
        </p>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <div class="lg:col-span-2">
        @if($formLayanan->deskripsi)
        <div class="border-b border-border pb-6 mb-6">
          <h2 class="text-2xl font-bold text-foreground mb-4">Deskripsi Layanan</h2>
          <p class="text-muted-foreground">
            {{ $formLayanan->deskripsi }}
          </p>
        </div>
        @endif

        @if($formLayanan->listinputan && count(json_decode($formLayanan->listinputan, true)) > 0)
        <div class="border-b  border-border pb-6 mb-6">
          <h2 class="text-2xl font-bold text-foreground mb-4">Formulir Layanan</h2>
          <p class="text-muted-foreground mb-6">
            Silakan lengkapi formulir di bawah ini untuk mengajukan layanan:
          </p>
          
          <form action="{{ route('frontend.ajuan.store', $formLayanan->slug) }}" method="POST" class="bg-card border bg-secondary/30 border-border rounded-xl p-6 shadow-sm" enctype="multipart/form-data">
            @csrf
            @foreach(json_decode($formLayanan->listinputan, true) as $index => $input)
            <div class="mb-5">
              <label class="block text-sm font-medium text-foreground mb-2">
                {{ $input['nama'] ?? '' }}
                @if(in_array($input['type'] ?? '', ['text', 'number', 'email']))
                <span class="text-destructive">*</span>
                @endif
              </label>
              
              @if(($input['type'] ?? '') === 'textarea')
              <textarea name="hasil_form_inputan[{{ $input['nama'] ?? $index }}]" 
                        class="w-full px-4 py-3 border border-input rounded-lg focus:outline-none focus:ring-2 focus:ring-ring focus:border-input transition" 
                        rows="4" required></textarea>
              @elseif(($input['type'] ?? '') === 'select')
              <select name="hasil_form_inputan[{{ $input['nama'] ?? $index }}]" 
                      class="w-full px-4 py-3 border border-input rounded-lg focus:outline-none focus:ring-2 focus:ring-ring focus:border-input transition" required>
                <option value="">Pilih {{ $input['nama'] ?? '' }}</option>
                <option value="option1">Opsi 1</option>
                <option value="option2">Opsi 2</option>
              </select>
              @elseif(($input['type'] ?? '') === 'date')
              <input type="date" name="hasil_form_inputan[{{ $input['nama'] ?? $index }}]" 
                     class="w-full px-4 py-3 border border-input rounded-lg focus:outline-none focus:ring-2 focus:ring-ring focus:border-input transition" required>
              @elseif(($input['type'] ?? '') === 'file')
              <input type="file" name="hasil_form_inputan[{{ $input['nama'] ?? $index }}]" 
                     class="w-full px-4 py-3 border border-input rounded-lg focus:outline-none focus:ring-2 focus:ring-ring focus:border-input transition">
              @elseif(($input['type'] ?? '') === 'number')
              <input type="number" name="hasil_form_inputan[{{ $input['nama'] ?? $index }}]" 
                     class="w-full px-4 py-3 border border-input rounded-lg focus:outline-none focus:ring-2 focus:ring-ring focus:border-input transition" required>
              @elseif(($input['type'] ?? '') === 'email')
              <input type="email" name="hasil_form_inputan[{{ $input['nama'] ?? $index }}]" 
                     class="w-full px-4 py-3 border border-input rounded-lg focus:outline-none focus:ring-2 focus:ring-ring focus:border-input transition" required>
              @else
              <input type="{{ $input['type'] ?? 'text' }}" 
                     name="hasil_form_inputan[{{ $input['nama'] ?? $index }}]" 
                     class="w-full px-4 py-3 border border-input rounded-lg focus:outline-none focus:ring-2 focus:ring-ring focus:border-input transition" required>
              @endif
            </div>
            @endforeach
            
            <div class="pt-4">
              <button type="submit" 
                      class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-primary px-6 py-3 text-base font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 shadow-md hover:shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                  <path d="M22 2L11 13"/>
                  <path d="M22 2l-7 20-4-9-9-4 20-7z"/>
                </svg>
                Ajukan Permohonan
              </button>
            </div>
          </form>
        </div>
        @endif

        <div>
          <h2 class="text-2xl font-bold text-foreground mb-4">Informasi Tambahan</h2>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-muted p-6 rounded-lg shadow-sm">
              <h3 class="font-bold text-foreground mb-2">Waktu Pelayanan</h3>
              <p class="text-muted-foreground">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 inline mr-2 text-primary">
                  <circle cx="12" cy="12" r="10"/>
                  <polyline points="12 6 12 12 16 14"/>
                </svg>
                {{ $formLayanan->waktu_pelayanan ?? '1-3 hari kerja' }}
              </p>
            </div>
            <div class="bg-muted p-6 rounded-lg shadow-sm">
              <h3 class="font-bold text-foreground mb-2">Biaya</h3>
              <p class="text-muted-foreground">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 inline mr-2 text-primary">
                  <line x1="12" y1="1" x2="12" y2="23"/>
                  <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                </svg>
                Gratis
              </p>
            </div>
          </div>
        </div>
      </div>

      <div>
        <div class="bg-green-50 rounded-xl p-6 mb-6 shadow-sm">
          <h2 class="text-xl font-bold text-green-800 mb-4">Persyaratan</h2>
          @if($formLayanan->persyaratan && count(json_decode($formLayanan->persyaratan, true)) > 0)
            <ul class="space-y-4">
              @foreach(json_decode($formLayanan->persyaratan, true) as $syarat)
                <li class="flex items-start">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-green-600 mt-0.5 mr-3 flex-shrink-0">
                    <polyline points="20 6 9 17 4 12"/>
                  </svg>
                  <span class="text-gray-700">{{ $syarat }}</span>
                </li>
              @endforeach
            </ul>
          @else
            <ul class="space-y-4">
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-green-600 mt-0.5 mr-3 flex-shrink-0">
                  <polyline points="20 6 9 17 4 12"/>
                </svg>
                <span class="text-gray-700">Kartu Tanda Penduduk (KTP)</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-green-600 mt-0.5 mr-3 flex-shrink-0">
                  <polyline points="20 6 9 17 4 12"/>
                </svg>
                <span class="text-gray-700">Kartu Keluarga (KK)</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-green-600 mt-0.5 mr-3 flex-shrink-0">
                  <polyline points="20 6 9 17 4 12"/>
                </svg>
                <span class="text-gray-700">Dokumen pendukung lainnya</span>
              </li>
            </ul>
          @endif
        </div>

        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 shadow-sm">
          <h2 class="text-xl font-bold text-yellow-800 mb-4">Catatan Penting</h2>
          <ul class="space-y-4 text-yellow-700">
            <li class="flex items-start">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-yellow-600 mt-0.5 mr-3 flex-shrink-0">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
              </svg>
              <span>Pastikan semua data yang diisi adalah benar</span>
            </li>
            <li class="flex items-start">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-yellow-600 mt-0.5 mr-3 flex-shrink-0">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
              </svg>
              <span>Bawa dokumen asli saat pengambilan layanan</span>
            </li>
            <li class="flex items-start">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-yellow-600 mt-0.5 mr-3 flex-shrink-0">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
              </svg>
              <span>Simpan nomor tiket untuk pengecekan status</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection