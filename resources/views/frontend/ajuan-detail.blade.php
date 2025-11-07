@extends('frontend.layouts.app')

@section('title', 'Detail Ajuan - ' . $ajuanMasyarakat->code)

@section('content')
<section class="w-full bg-secondary/30 py-10">
  <div class="container px-4 mx-auto max-w-6xl">
    <div class="mb-8">
      <a href="{{ route('frontend.ajuan.check-status') }}" 
         class="text-primary hover:underline flex items-center mb-4 transition duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 mr-2">
          <path d="m12 19-7-7 7-7"/>
          <path d="M19 12H5"/>
        </svg>
        Kembali ke Cek Status
      </a>
      
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-foreground mb-2">Detail Ajuan</h1>
        <p class="text-muted-foreground max-w-2xl mx-auto">
          Berikut adalah detail ajuan layanan Anda dengan kode: <span class="font-bold">{{ $ajuanMasyarakat->code }}</span>
        </p>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
      <div class="bg-card rounded-xl border border-border p-6 shadow-sm">
        <h2 class="text-xl font-bold text-foreground mb-4">Informasi Ajuan</h2>
        <div class="space-y-4">
          <div class="flex">
            <span class="font-medium w-32 text-muted-foreground">Kode Ajuan:</span>
            <span class="font-mono bg-muted px-2 py-1 rounded">{{ $ajuanMasyarakat->code }}</span>
          </div>
          <div class="flex">
            <span class="font-medium w-32 text-muted-foreground">Tanggal Ajuan:</span>
            <span>{{ $ajuanMasyarakat->created_at->format('d M Y H:i') }}</span>
          </div>
          <div class="flex">
            <span class="font-medium w-32 text-muted-foreground">Status:</span>
            <span class="px-3 py-1 rounded-full text-sm font-medium {{ $ajuanMasyarakat->status_badge_class }}">
              {{ $ajuanMasyarakat->status_label }}
            </span>
          </div>
          @if($ajuanMasyarakat->alasan)
          <div class="flex">
            <span class="font-medium w-32 text-muted-foreground">Alasan:</span>
            <span>{{ $ajuanMasyarakat->alasan }}</span>
          </div>
          @endif
        </div>
      </div>
      
      <div class="bg-card rounded-xl border border-border p-6 shadow-sm">
        <h2 class="text-xl font-bold text-foreground mb-4">Informasi Layanan</h2>
        <div class="space-y-4">
          <div class="flex">
            <span class="font-medium w-32 text-muted-foreground">Layanan:</span>
            <span>{{ $ajuanMasyarakat->formLayanan->nama_layanan }}</span>
          </div>
          <div class="flex">
            <span class="font-medium w-32 text-muted-foreground">Bidang/Seksi:</span>
            <span>{{ $ajuanMasyarakat->formLayanan->kategoriLayanan->nama_kategori }}</span>
          </div>
          @if($ajuanMasyarakat->status === 'setujui' && $ajuanMasyarakat->file_path)
          <div class="flex items-center">
            <span class="font-medium w-32 text-muted-foreground">File:</span>
            <a href="{{ route('frontend.ajuan.download-file', $ajuanMasyarakat->code) }}" class="inline-flex items-center rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 mr-1">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>
              </svg>
              Download File
            </a>
          </div>
          @endif
        </div>
      </div>
    </div>

    <div class="bg-card rounded-xl border border-border p-6 mb-8 shadow-sm">
      <h2 class="text-xl font-bold text-foreground mb-4">Data yang Diajukan</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @if(is_array($ajuanMasyarakat->hasil_form_inputan))
            @foreach($ajuanMasyarakat->hasil_form_inputan as $key => $value)
            @php
                // Skip WhatsApp field
                if (in_array(strtolower($key), ['whatsapp', 'no_wa', 'nomor_wa', 'whatsapp_number', 'no_whatsapp'])) {
                    continue;
                }
            @endphp
            <div class="flex">
              <span class="font-medium w-40 text-muted-foreground">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span>
              <span>
                @if(is_string($value) && strpos($value, 'form_files/') === 0)
                    <!-- This is an uploaded file -->
                    <a href="{{ asset('storage/' . $value) }}" target="_blank" class="inline-flex items-center rounded-md bg-primary px-3 py-1 text-sm font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 mr-1">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                      </svg>
                      Lihat File
                    </a>
                @else
                    {{ is_array($value) ? implode(', ', $value) : $value }}
                @endif
              </span>
            </div>
            @endforeach
        @else
            <p class="text-muted-foreground">Data tidak tersedia</p>
        @endif
      </div>
    </div>

    <div class="bg-green-50 rounded-xl border border-green-200 p-6 shadow-sm">
      <h2 class="text-xl font-bold text-green-800 mb-4">Petunjuk Selanjutnya</h2>
      <ul class="space-y-3 text-green-700">
        <li class="flex items-start">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-600 mt-0.5 mr-3 flex-shrink-0">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="16" x2="12" y2="12"/>
            <line x1="12" y1="8" x2="12.01" y2="8"/>
          </svg>
          <span>Simpan kode ajuan Anda untuk pengecekan status selanjutnya</span>
        </li>
        @if($ajuanMasyarakat->status === 'baru')
        <li class="flex items-start">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-600 mt-0.5 mr-3 flex-shrink-0">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="16" x2="12" y2="12"/>
            <line x1="12" y1="8" x2="12.01" y2="8"/>
          </svg>
          <span>Ajuan Anda sedang dalam proses verifikasi oleh petugas</span>
        </li>
        @elseif($ajuanMasyarakat->status === 'proses')
        <li class="flex items-start">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-600 mt-0.5 mr-3 flex-shrink-0">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="16" x2="12" y2="12"/>
            <line x1="12" y1="8" x2="12.01" y2="8"/>
          </svg>
          <span>Ajuan Anda sedang dalam proses pengerjaan</span>
        </li>
        @elseif($ajuanMasyarakat->status === 'tolak')
        <li class="flex items-start">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-600 mt-0.5 mr-3 flex-shrink-0">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="16" x2="12" y2="12"/>
            <line x1="12" y1="8" x2="12.01" y2="8"/>
          </svg>
          <span>Ajuan Anda ditolak. Silakan periksa alasan penolakan di atas</span>
        </li>
        @elseif($ajuanMasyarakat->status === 'setujui')
        <li class="flex items-start">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-600 mt-0.5 mr-3 flex-shrink-0">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="16" x2="12" y2="12"/>
            <line x1="12" y1="8" x2="12.01" y2="8"/>
          </svg>
          <span>Ajuan Anda telah disetujui. @if($ajuanMasyarakat->file_path) Anda dapat mengunduh file hasilnya menggunakan tombol di atas. @endif</span>
        </li>
        @endif
        <li class="flex items-start">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-600 mt-0.5 mr-3 flex-shrink-0">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="16" x2="12" y2="12"/>
            <line x1="12" y1="8" x2="12.01" y2="8"/>
          </svg>
          <span>Perkiraan waktu penyelesaian: 1-3 hari kerja</span>
        </li>
      </ul>
    </div>
  </div>
</section>
@endsection