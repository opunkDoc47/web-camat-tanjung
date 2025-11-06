@extends('frontend.layout')

@section('title', 'Detail Ajuan - ' . $ajuanMasyarakat->code)

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-green-800 mb-2">Detail Ajuan</h1>
        <p class="text-gray-600">
            Berikut adalah detail ajuan layanan Anda dengan kode: <span class="font-bold">{{ $ajuanMasyarakat->code }}</span>
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-gray-50 p-4 rounded-lg">
            <h2 class="text-lg font-bold text-gray-800 mb-3">Informasi Ajuan</h2>
            <div class="space-y-2">
                <div class="flex">
                    <span class="font-medium w-32">Kode Ajuan:</span>
                    <span>{{ $ajuanMasyarakat->code }}</span>
                </div>
                <div class="flex">
                    <span class="font-medium w-32">Tanggal Ajuan:</span>
                    <span>{{ $ajuanMasyarakat->created_at->format('d M Y H:i') }}</span>
                </div>
                <div class="flex">
                    <span class="font-medium w-32">Status:</span>
                    <span class="px-2 py-1 rounded text-sm {{ $ajuanMasyarakat->status_badge_class }}">
                        {{ $ajuanMasyarakat->status_label }}
                    </span>
                </div>
                @if($ajuanMasyarakat->alasan)
                <div class="flex">
                    <span class="font-medium w-32">Alasan:</span>
                    <span>{{ $ajuanMasyarakat->alasan }}</span>
                </div>
                @endif
            </div>
        </div>
        
        <div class="bg-gray-50 p-4 rounded-lg">
            <h2 class="text-lg font-bold text-gray-800 mb-3">Informasi Layanan</h2>
            <div class="space-y-2">
                <div class="flex">
                    <span class="font-medium w-32">Layanan:</span>
                    <span>{{ $ajuanMasyarakat->formLayanan->nama_layanan }}</span>
                </div>
                <div class="flex">
                    <span class="font-medium w-32">Bidang/Seksi:</span>
                    <span>{{ $ajuanMasyarakat->formLayanan->kategoriLayanan->nama_kategori }}</span>
                </div>
                @if($ajuanMasyarakat->status === 'setujui' && $ajuanMasyarakat->file_path)
                <div class="flex items-center">
                    <span class="font-medium w-32">File:</span>
                    <a href="{{ route('frontend.ajuan.download-file', $ajuanMasyarakat->code) }}" class="text-green-500 hover:text-green-700">
                        <i class="fas fa-download mr-1"></i>Download File
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-gray-50 rounded-lg p-6 mb-8">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Data yang Diajukan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @if(is_array($ajuanMasyarakat->hasil_form_inputan))
                @foreach($ajuanMasyarakat->hasil_form_inputan as $key => $value)
                <div class="flex">
                    <span class="font-medium w-40">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span>
                    <span>{{ is_array($value) ? implode(', ', $value) : $value }}</span>
                </div>
                @endforeach
            @else
                <p>Data tidak tersedia</p>
            @endif
        </div>
    </div>

    <div class="bg-green-50 rounded-lg p-6">
        <h2 class="text-lg font-bold text-green-800 mb-4">Petunjuk Selanjutnya</h2>
        <ul class="list-disc pl-5 space-y-2 text-gray-700">
            <li>Simpan kode ajuan Anda untuk pengecekan status selanjutnya</li>
            @if($ajuanMasyarakat->status === 'baru')
                <li>Ajuan Anda sedang dalam proses verifikasi oleh petugas</li>
            @elseif($ajuanMasyarakat->status === 'proses')
                <li>Ajuan Anda sedang dalam proses pengerjaan</li>
            @elseif($ajuanMasyarakat->status === 'tolak')
                <li>Ajuan Anda ditolak. Silakan periksa alasan penolakan di atas</li>
            @elseif($ajuanMasyarakat->status === 'setujui')
                <li>Ajuan Anda telah disetujui. @if($ajuanMasyarakat->file_path) Anda dapat mengunduh file hasilnya menggunakan tombol di atas. @endif</li>
            @endif
            <li>Perkiraan waktu penyelesaian: 1-3 hari kerja</li>
        </ul>
    </div>
</div>
@endsection