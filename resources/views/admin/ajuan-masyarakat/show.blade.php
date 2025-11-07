@extends('admin.layout')

@section('title', 'Detail Permohonan - ' . $ajuanMasyarakat->code)

@section('header', 'Detail Permohonan')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold">Detail Permohonan: {{ $ajuanMasyarakat->code }}</h2>
        <a href="{{ route('admin.ajuan-masyarakat.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-bold text-gray-800 mb-3">Informasi Permohonan</h3>
            <div class="space-y-2">
                <div class="flex">
                    <span class="font-medium w-32">Kode Permohonan:</span>
                    <span>{{ $ajuanMasyarakat->code }}</span>
                </div>
                <div class="flex">
                    <span class="font-medium w-32">Tanggal Permohonan:</span>
                    <span>{{ $ajuanMasyarakat->created_at->format('d M Y H:i') }}</span>
                </div>
                <div class="flex">
                    <span class="font-medium w-32">Terakhir Diubah:</span>
                    <span>{{ $ajuanMasyarakat->updated_at->format('d M Y H:i') }}</span>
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
            <h3 class="text-lg font-bold text-gray-800 mb-3">Informasi Layanan</h3>
            <div class="space-y-2">
                <div class="flex">
                    <span class="font-medium w-32">Layanan:</span>
                    <span>{{ $ajuanMasyarakat->formLayanan->nama_layanan }}</span>
                </div>
                <div class="flex">
                    <span class="font-medium w-32">Bidang/Seksi:</span>
                    <span>{{ $ajuanMasyarakat->formLayanan->kategoriLayanan->nama_kategori }}</span>
                </div>
                @if($ajuanMasyarakat->file_path)
                <div class="flex items-center">
                    <span class="font-medium w-32">File Admin:</span>
                    <a href="{{ route('admin.ajuan-masyarakat.download-file', $ajuanMasyarakat->id) }}" class="text-blue-500 hover:text-blue-700">
                        <i class="fas fa-download mr-1"></i>Download File
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-gray-50 rounded-lg p-6 mb-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Data yang Diajukan</h3>
        <div class="grid grid-cols-1 gap-4">
            @if(is_array($ajuanMasyarakat->hasil_form_inputan))
                @php
                    // Get the form fields definition
                    $formFields = [];
                    if ($ajuanMasyarakat->formLayanan && $ajuanMasyarakat->formLayanan->listinputan) {
                        $formFields = json_decode($ajuanMasyarakat->formLayanan->listinputan, true);
                    }
                @endphp
                
                @foreach($ajuanMasyarakat->hasil_form_inputan as $key => $value)
                    @php
                        // Find the field definition for this input
                        $fieldDefinition = null;
                        foreach ($formFields as $field) {
                            if (isset($field['nama']) && $field['nama'] == $key) {
                                $fieldDefinition = $field;
                                break;
                            }
                        }
                        
                        // Get the label for this field
                        $label = $fieldDefinition && isset($fieldDefinition['label']) ? $fieldDefinition['label'] : ucfirst(str_replace('_', ' ', $key));
                        
                        // Check if this is a file field
                        $isFileField = $fieldDefinition && isset($fieldDefinition['type']) && $fieldDefinition['type'] === 'file';
                    @endphp
                    
                    <div class="flex flex-col md:flex-row">
                        <span class="font-medium md:w-48 mb-1 md:mb-0">{{ $label }}:</span>
                        <span>
                            @if($isFileField && is_string($value) && strpos($value, 'form_files/') === 0)
                                <!-- This is an uploaded file -->
                                <a href="{{ asset('storage/' . $value) }}" target="_blank" class="text-blue-500 hover:text-blue-700">
                                    <i class="fas fa-file mr-1"></i>Lihat File
                                </a>
                            @else
                                {{ is_array($value) ? implode(', ', $value) : $value }}
                            @endif
                        </span>
                    </div>
                @endforeach
                
                @if(count($formFields) == 0)
                    @foreach($ajuanMasyarakat->hasil_form_inputan as $key => $value)
                        <div class="flex flex-col md:flex-row">
                            <span class="font-medium md:w-48 mb-1 md:mb-0">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span>
                            <span>
                                @if(is_string($value) && strpos($value, 'form_files/') === 0)
                                    <!-- This is an uploaded file -->
                                    <a href="{{ asset('storage/' . $value) }}" target="_blank" class="text-blue-500 hover:text-blue-700">
                                        <i class="fas fa-file mr-1"></i>Lihat File
                                    </a>
                                @else
                                    {{ is_array($value) ? implode(', ', $value) : $value }}
                                @endif
                            </span>
                        </div>
                    @endforeach
                @endif
            @else
                <p>Data tidak tersedia</p>
            @endif
        </div>
    </div>

    <div class="flex justify-end">
        <a href="{{ route('admin.ajuan-masyarakat.edit', $ajuanMasyarakat->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-edit mr-2"></i>Ubah Status
        </a>
    </div>
</div>
@endsection