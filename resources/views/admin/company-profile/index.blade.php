@extends('admin.layout')

@section('title', 'Company Profile')

@section('header', 'Company Profile')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <form action="{{ route('admin.company-profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nama Company -->
            <div class="mb-4">
                <label for="nama_company" class="block text-gray-700 font-medium mb-2">Nama Company *</label>
                <input type="text" name="nama_company" id="nama_company" value="{{ old('nama_company', $companyProfile->nama_company ?? '') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                @error('nama_company')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Kabupaten/Provinsi -->
            <div class="mb-4">
                <label for="kabupaten_provinsi" class="block text-gray-700 font-medium mb-2">Kabupaten/Provinsi *</label>
                <input type="text" name="kabupaten_provinsi" id="kabupaten_provinsi" value="{{ old('kabupaten_provinsi', $companyProfile->kabupaten_provinsi ?? '') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                @error('kabupaten_provinsi')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- No Telepon -->
            <div class="mb-4">
                <label for="no_telpon" class="block text-gray-700 font-medium mb-2">No Telepon *</label>
                <input type="text" name="no_telpon" id="no_telpon" value="{{ old('no_telpon', $companyProfile->no_telpon ?? '') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                @error('no_telpon')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- No WA -->
            <div class="mb-4">
                <label for="no_wa" class="block text-gray-700 font-medium mb-2">No WhatsApp *</label>
                <input type="text" name="no_wa" id="no_wa" value="{{ old('no_wa', $companyProfile->no_wa ?? '') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                @error('no_wa')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-medium mb-2">Email *</label>
                <input type="email" name="email" id="email" value="{{ old('email', $companyProfile->email ?? '') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Instagram URL -->
            <div class="mb-4">
                <label for="instagram_url" class="block text-gray-700 font-medium mb-2">Instagram URL</label>
                <input type="url" name="instagram_url" id="instagram_url" value="{{ old('instagram_url', $companyProfile->instagram_url ?? '') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="https://instagram.com/...">
                @error('instagram_url')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Facebook URL -->
            <div class="mb-4">
                <label for="facebook_url" class="block text-gray-700 font-medium mb-2">Facebook URL</label>
                <input type="url" name="facebook_url" id="facebook_url" value="{{ old('facebook_url', $companyProfile->facebook_url ?? '') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="https://facebook.com/...">
                @error('facebook_url')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- YouTube URL -->
            <div class="mb-4">
                <label for="youtube_url" class="block text-gray-700 font-medium mb-2">YouTube URL</label>
                <input type="url" name="youtube_url" id="youtube_url" value="{{ old('youtube_url', $companyProfile->youtube_url ?? '') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="https://youtube.com/...">
                @error('youtube_url')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <!-- Alamat -->
        <div class="mb-4">
            <label for="alamat" class="block text-gray-700 font-medium mb-2">Alamat *</label>
            <textarea name="alamat" id="alamat" rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('alamat', $companyProfile->alamat ?? '') }}</textarea>
            @error('alamat')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Deskripsi -->
        <div class="mb-4">
            <label for="deskripsi" class="block text-gray-700 font-medium mb-2">Deskripsi *</label>
            <textarea name="deskripsi" id="deskripsi" rows="4"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('deskripsi', $companyProfile->deskripsi ?? '') }}</textarea>
            @error('deskripsi')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Jam Layanan -->
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Jam Layanan</label>
            <div id="jam-layanan-container">
                @if($companyProfile && $companyProfile->jam_layanan)
                    @php
                        $jamLayanan = json_decode($companyProfile->jam_layanan, true);
                    @endphp
                    @if(is_array($jamLayanan))
                        @foreach($jamLayanan as $index => $item)
                            <div class="jam-layanan-item flex gap-2 mb-2">
                                <input type="text" name="jam_layanan[{{ $index }}][hari]" placeholder="Hari" value="{{ $item['hari'] ?? '' }}"
                                    class="w-1/2 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <input type="text" name="jam_layanan[{{ $index }}][jam]" placeholder="Jam" value="{{ $item['jam'] ?? '' }}"
                                    class="w-1/2 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <button type="button" class="remove-jam-layanan bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                    Hapus
                                </button>
                            </div>
                        @endforeach
                    @endif
                @endif
            </div>
            <button type="button" id="add-jam-layanan" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Tambah Jam Layanan
            </button>
        </div>
        
        <!-- Logo -->
        <div class="mb-4">
            <label for="logo" class="block text-gray-700 font-medium mb-2">Logo</label>
            <input type="file" name="logo" id="logo"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('logo')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
            
            @if($companyProfile && $companyProfile->logo)
            <div class="mt-2">
                <img src="{{ asset('storage/' . $companyProfile->logo) }}" alt="Current Logo" class="w-32 h-32 object-contain">
            </div>
            @endif
        </div>
        
        <div class="flex justify-end">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let jamLayananIndex = {{ (is_array(json_decode($companyProfile->jam_layanan ?? '[]', true)) ? count(json_decode($companyProfile->jam_layanan ?? '[]', true)) : 0) }};
        
        document.getElementById('add-jam-layanan').addEventListener('click', function() {
            const container = document.getElementById('jam-layanan-container');
            const newItem = document.createElement('div');
            newItem.className = 'jam-layanan-item flex gap-2 mb-2';
            newItem.innerHTML = `
                <input type="text" name="jam_layanan[${jamLayananIndex}][hari]" placeholder="Hari" class="w-1/2 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <input type="text" name="jam_layanan[${jamLayananIndex}][jam]" placeholder="Jam" class="w-1/2 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="button" class="remove-jam-layanan bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                    Hapus
                </button>
            `;
            container.appendChild(newItem);
            jamLayananIndex++;
            
            // Add event listener to the remove button
            newItem.querySelector('.remove-jam-layanan').addEventListener('click', function() {
                container.removeChild(newItem);
            });
        });
        
        // Add event listeners to existing remove buttons
        document.querySelectorAll('.remove-jam-layanan').forEach(button => {
            button.addEventListener('click', function() {
                this.closest('.jam-layanan-item').remove();
            });
        });
    });
</script>
@endsection