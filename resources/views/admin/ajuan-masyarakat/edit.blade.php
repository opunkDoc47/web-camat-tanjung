@extends('admin.layout')

@section('title', 'Ubah Status Permohonan - ' . $ajuanMasyarakat->code)

@section('header', 'Ubah Status Permohonan')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold">Ubah Status Permohonan: {{ $ajuanMasyarakat->code }}</h2>
        <a href="{{ route('admin.ajuan-masyarakat.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <form action="{{ route('admin.ajuan-masyarakat.update', $ajuanMasyarakat->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
                            <span class="font-medium w-32">Status Saat Ini:</span>
                            <span class="px-2 py-1 rounded text-sm {{ $ajuanMasyarakat->status_badge_class }}">
                                {{ $ajuanMasyarakat->status_label }}
                            </span>
                        </div>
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
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Data yang Diajukan</h3>
                <div class="grid grid-cols-1 gap-3">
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
        </div>

        <div class="mb-6">
            <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Status</label>
            <select name="status" id="status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                <option value="baru" {{ old('status', $ajuanMasyarakat->status) == 'baru' ? 'selected' : '' }}>Baru</option>
                <option value="proses" {{ old('status', $ajuanMasyarakat->status) == 'proses' ? 'selected' : '' }}>Dalam Proses</option>
                <option value="tolak" {{ old('status', $ajuanMasyarakat->status) == 'tolak' ? 'selected' : '' }}>Tolak</option>
                <option value="setujui" {{ old('status', $ajuanMasyarakat->status) == 'setujui' ? 'selected' : '' }}>Setujui</option>
            </select>
            @error('status')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6" id="alasan-field" @if(old('status', $ajuanMasyarakat->status) != 'tolak') style="display: none;" @endif>
            <label for="alasan" class="block text-gray-700 text-sm font-bold mb-2">Alasan Penolakan</label>
            <textarea name="alasan" id="alasan" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('alasan', $ajuanMasyarakat->alasan) }}</textarea>
            <p class="text-gray-600 text-xs mt-1">Wajib diisi jika status diubah menjadi "Tolak"</p>
            @error('alasan')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6" id="file-field" @if(old('status', $ajuanMasyarakat->status) != 'setujui') style="display: none;" @endif>
            <label for="file" class="block text-gray-700 text-sm font-bold mb-2">File Persetujuan</label>
            <input type="file" name="file" id="file" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            <p class="text-gray-600 text-xs mt-1">Wajib diisi jika status diubah menjadi "Setujui" (Max: 2MB)</p>
            @error('file')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
            @enderror
            
            @if($ajuanMasyarakat->file_path)
            <div class="mt-2">
                <p class="text-gray-600 text-sm">File saat ini:</p>
                <a href="{{ route('admin.ajuan-masyarakat.download-file', $ajuanMasyarakat->id) }}" class="text-blue-500 hover:text-blue-700">
                    <i class="fas fa-download mr-1"></i>{{ basename($ajuanMasyarakat->file_path) }}
                </a>
            </div>
            @endif
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.ajuan-masyarakat.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                <i class="fas fa-save mr-2"></i>Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('status');
        const alasanField = document.getElementById('alasan-field');
        const fileField = document.getElementById('file-field');
        
        statusSelect.addEventListener('change', function() {
            if (this.value === 'tolak') {
                alasanField.style.display = 'block';
            } else {
                alasanField.style.display = 'none';
            }
            
            if (this.value === 'setujui') {
                fileField.style.display = 'block';
            } else {
                fileField.style.display = 'none';
            }
        });
    });
</script>
@endsection