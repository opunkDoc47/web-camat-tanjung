@extends('frontend.layout')

@section('title', $formLayanan->nama_layanan . ' - Kantor Camat Tanjung')
@section('meta_description', 'Detail layanan ' . $formLayanan->nama_layanan . ' dari Kantor Camat Tanjung - Portal resmi Kecamatan Tanjung untuk pelayanan publik')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <div class="mb-6">
        <a href="{{ route('frontend.layanan.by-category-slug', $formLayanan->kategoriLayanan->slug) }}" 
           class="text-green-600 hover:text-green-800 flex items-center mb-4 transition duration-300">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke {{ $formLayanan->kategoriLayanan->nama_kategori }}
        </a>
        
        <h1 class="text-2xl font-bold text-green-800 mb-2">{{ $formLayanan->nama_layanan }}</h1>
        <p class="text-gray-600">
            Layanan yang dikelola oleh bidang/kasi {{ $formLayanan->kategoriLayanan->nama_kategori }}
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="md:col-span-2">
            @if($formLayanan->deskripsi)
            <div class="border-b border-gray-200 pb-4 mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Deskripsi Layanan</h2>
                <p class="text-gray-700">
                    {{ $formLayanan->deskripsi }}
                </p>
            </div>
            @endif

            @if($formLayanan->listinputan && count(json_decode($formLayanan->listinputan, true)) > 0)
            <div class="border-b border-gray-200 pb-4 mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Formulir Layanan</h2>
                <p class="text-gray-600 mb-4">
                    Silakan lengkapi formulir di bawah ini untuk mengajukan layanan:
                </p>
                
                <form action="{{ route('frontend.ajuan.store', $formLayanan->slug) }}" method="POST">
                    @csrf
                    @foreach(json_decode($formLayanan->listinputan, true) as $index => $input)
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">
                            {{ $input['nama'] ?? '' }}
                            @if(in_array($input['type'] ?? '', ['text', 'number', 'email']))
                            <span class="text-red-500">*</span>
                            @endif
                        </label>
                        
                        @if(($input['type'] ?? '') === 'textarea')
                        <textarea name="hasil_form_inputan[{{ $input['nama'] ?? $index }}]" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" 
                                  rows="4" required></textarea>
                        @elseif(($input['type'] ?? '') === 'select')
                        <select name="hasil_form_inputan[{{ $input['nama'] ?? $index }}]" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                            <option value="">Pilih {{ $input['nama'] ?? '' }}</option>
                            <option value="option1">Opsi 1</option>
                            <option value="option2">Opsi 2</option>
                        </select>
                        @elseif(($input['type'] ?? '') === 'date')
                        <input type="date" name="hasil_form_inputan[{{ $input['nama'] ?? $index }}]" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                        @elseif(($input['type'] ?? '') === 'file')
                        <input type="file" name="hasil_form_inputan[{{ $input['nama'] ?? $index }}]" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                        @elseif(($input['type'] ?? '') === 'number')
                        <input type="number" name="hasil_form_inputan[{{ $input['nama'] ?? $index }}]" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                        @elseif(($input['type'] ?? '') === 'email')
                        <input type="email" name="hasil_form_inputan[{{ $input['nama'] ?? $index }}]" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                        @else
                        <input type="{{ $input['type'] ?? 'text' }}" 
                               name="hasil_form_inputan[{{ $input['nama'] ?? $index }}]" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                        @endif
                    </div>
                    @endforeach
                    
                    <div class="pt-4">
                        <button type="submit" 
                                class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Ajukan Permohonan
                        </button>
                    </div>
                </form>
            </div>
            @endif

            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Tambahan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-bold text-gray-800 mb-2">Waktu Pelayanan</h3>
                        <p class="text-gray-700">
                            <i class="fas fa-clock mr-2 text-green-600"></i>
                            {{ $formLayanan->waktu_pelayanan ?? '1-3 hari kerja' }}
                        </p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-bold text-gray-800 mb-2">Biaya</h3>
                        <p class="text-gray-700">
                            <i class="fas fa-money-bill-wave mr-2 text-green-600"></i>
                            Gratis
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="bg-green-50 rounded-lg p-6 mb-6">
                <h2 class="text-lg font-bold text-green-800 mb-4">Persyaratan</h2>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                        <span class="text-gray-700">Kartu Tanda Penduduk (KTP)</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                        <span class="text-gray-700">Kartu Keluarga (KK)</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                        <span class="text-gray-700">Dokumen pendukung lainnya</span>
                    </li>
                </ul>
            </div>

            <div class="bg-yellow-50 rounded-lg p-6">
                <h2 class="text-lg font-bold text-yellow-800 mb-4">Catatan Penting</h2>
                <ul class="space-y-3 text-yellow-700">
                    <li class="flex items-start">
                        <i class="fas fa-exclamation-circle mt-1 mr-2"></i>
                        <span>Pastikan semua data yang diisi adalah benar</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-exclamation-circle mt-1 mr-2"></i>
                        <span>Bawa dokumen asli saat pengambilan layanan</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-exclamation-circle mt-1 mr-2"></i>
                        <span>Simpan nomor tiket untuk pengecekan status</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection