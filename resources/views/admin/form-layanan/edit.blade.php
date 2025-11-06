@extends('admin.layout')

@section('title', 'Edit Layanan')

@section('header', 'Edit Layanan')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <form action="{{ route('admin.form-layanan.update', $formLayanan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="kategori_layanan_id" class="block text-gray-700 text-sm font-bold mb-2">Bidang/Seksi</label>
            <select name="kategori_layanan_id" id="kategori_layanan_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                <option value="">Pilih Bidang/Seksi</option>
                @foreach($kategoriLayanans as $kategori)
                    <option value="{{ $kategori->id }}" {{ (old('kategori_layanan_id', $formLayanan->kategori_layanan_id) == $kategori->id) ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('kategori_layanan_id')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="nama_layanan" class="block text-gray-700 text-sm font-bold mb-2">Nama Layanan</label>
            <input type="text" name="nama_layanan" id="nama_layanan" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="{{ old('nama_layanan', $formLayanan->nama_layanan) }}" required>
            @error('nama_layanan')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="slug" class="block text-gray-700 text-sm font-bold mb-2">Slug</label>
            <input type="text" name="slug" id="slug" 
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                   value="{{ old('slug', $formLayanan->slug) }}">
            <p class="text-gray-600 text-xs mt-1">Jika tidak diisi, slug akan dibuat secara otomatis dari nama layanan.</p>
            @error('slug')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="deskripsi" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="4"
                      class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('deskripsi', $formLayanan->deskripsi) }}</textarea>
            @error('deskripsi')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="waktu_pelayanan" class="block text-gray-700 text-sm font-bold mb-2">Waktu Pelayanan</label>
            <input type="text" name="waktu_pelayanan" id="waktu_pelayanan" 
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                   value="{{ old('waktu_pelayanan', $formLayanan->waktu_pelayanan) }}" placeholder="Contoh: 1-3 hari kerja">
            @error('waktu_pelayanan')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Dynamic Input Fields -->
        <div class="mb-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">List Inputan</h3>
                <button type="button" id="add-input" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-3 rounded">
                    <i class="fas fa-plus mr-1"></i>Tambah Input
                </button>
            </div>
            
            <div id="inputs-container">
                <!-- Existing inputs (except WhatsApp) will be populated here -->
                @if($formLayanan->listinputan)
                    @foreach(json_decode($formLayanan->listinputan, true) as $index => $input)
                        @if(!isset($input['nama']) || strtolower($input['nama']) !== 'whatsapp')
                        <div class="flex items-center mb-2 gap-2">
                            <input type="text" name="listinputan[{{ $index }}][nama]" placeholder="Nama Input" 
                                   value="{{ $input['nama'] ?? '' }}"
                                   class="shadow appearance-none border rounded w-1/2 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <select name="listinputan[{{ $index }}][type]" 
                                    class="shadow appearance-none border rounded w-1/2 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                <option value="">Pilih Tipe</option>
                                <option value="text" {{ (isset($input['type']) && $input['type'] == 'text') ? 'selected' : '' }}>Text</option>
                                <option value="number" {{ (isset($input['type']) && $input['type'] == 'number') ? 'selected' : '' }}>Number</option>
                                <option value="email" {{ (isset($input['type']) && $input['type'] == 'email') ? 'selected' : '' }}>Email</option>
                                <option value="textarea" {{ (isset($input['type']) && $input['type'] == 'textarea') ? 'selected' : '' }}>Textarea</option>
                                <option value="select" {{ (isset($input['type']) && $input['type'] == 'select') ? 'selected' : '' }}>Select</option>
                                <option value="date" {{ (isset($input['type']) && $input['type'] == 'date') ? 'selected' : '' }}>Date</option>
                                <option value="file" {{ (isset($input['type']) && $input['type'] == 'file') ? 'selected' : '' }}>File</option>
                            </select>
                            <button type="button" class="remove-input bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        @endif
                    @endforeach
                @endif
            </div>
            
            <p class="text-gray-600 text-xs mt-2">
                Catatan: Field WhatsApp dengan tipe Number akan selalu ditambahkan secara otomatis sebagai field pertama.
            </p>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.form-layanan.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                <i class="fas fa-save mr-2"></i>Update
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addInputBtn = document.getElementById('add-input');
        const inputsContainer = document.getElementById('inputs-container');
        // Get the initial input index from the existing inputs
        let inputIndex = <?php echo $formLayanan->listinputan ? count(json_decode($formLayanan->listinputan, true)) : 0; ?>;

        addInputBtn.addEventListener('click', function() {
            const inputGroup = document.createElement('div');
            inputGroup.className = 'flex items-center mb-2 gap-2';
            inputGroup.innerHTML = `
                <input type="text" name="listinputan[${inputIndex}][nama]" placeholder="Nama Input" 
                       class="shadow appearance-none border rounded w-1/2 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <select name="listinputan[${inputIndex}][type]" 
                        class="shadow appearance-none border rounded w-1/2 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="">Pilih Tipe</option>
                    <option value="text">Text</option>
                    <option value="number">Number</option>
                    <option value="email">Email</option>
                    <option value="textarea">Textarea</option>
                    <option value="select">Select</option>
                    <option value="date">Date</option>
                    <option value="file">File</option>
                </select>
                <button type="button" class="remove-input bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded">
                    <i class="fas fa-times"></i>
                </button>
            `;
            inputsContainer.appendChild(inputGroup);
            inputIndex++;

            // Add event listener to remove button
            inputGroup.querySelector('.remove-input').addEventListener('click', function() {
                inputGroup.remove();
            });
        });

        // Add event listeners to existing remove buttons
        document.querySelectorAll('.remove-input').forEach(button => {
            button.addEventListener('click', function() {
                this.closest('.flex').remove();
            });
        });
    });
</script>
@endsection