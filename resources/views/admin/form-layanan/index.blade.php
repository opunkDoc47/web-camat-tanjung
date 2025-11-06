@extends('admin.layout')

@section('title', 'Layanan')

@section('header', 'Layanan')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-xl font-semibold">Daftar Layanan</h2>
            @if(isset($kategori))
                <p class="text-gray-600">Bidang/Seksi: {{ $kategori->nama_kategori }}</p>
            @endif
        </div>
        <a href="{{ route('admin.form-layanan.create', isset($kategori) ? ['kategori_id' => $kategori->id] : []) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-plus mr-2"></i>Tambah Layanan
        </a>
    </div>

    <!-- Filter and Search Form -->
    <div class="mb-6">
        <form method="GET" action="{{ route('admin.form-layanan.index') }}">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline w-full"
                           placeholder="Cari nama layanan...">
                </div>
                <div>
                    <select name="kategori_id" class="shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline w-full">
                        <option value="">Semua Bidang/Seksi</option>
                        @foreach($kategoriLayanans as $kategoriItem)
                            <option value="{{ $kategoriItem->id }}" {{ request('kategori_id') == $kategoriItem->id ? 'selected' : '' }}>
                                {{ $kategoriItem->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-filter mr-2"></i>Filter
                    </button>
                    <a href="{{ route('admin.form-layanan.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded ml-2">
                        <i class="fas fa-times mr-2"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-2 px-4 bg-gray-100 text-left">No</th>
                    <th class="py-2 px-4 bg-gray-100 text-left">Nama Layanan</th>
                    <th class="py-2 px-4 bg-gray-100 text-left">Bidang/Seksi</th>
                    <th class="py-2 px-4 bg-gray-100 text-left">Tanggal Dibuat</th>
                    <th class="py-2 px-4 bg-gray-100 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($formLayanans as $form)
                <tr class="border-b">
                    <td class="py-2 px-4">{{ $formLayanans->firstItem() + $loop->index }}</td>
                    <td class="py-2 px-4">{{ $form->nama_layanan }}</td>
                    <td class="py-2 px-4">{{ $form->kategoriLayanan->nama_kategori }}</td>
                    <td class="py-2 px-4">{{ $form->created_at->format('d M Y') }}</td>
                    <td class="py-2 px-4">
                        <a href="{{ route('admin.form-layanan.show', $form->id) }}" class="text-green-500 hover:text-green-700 mr-3">
                            <i class="fas fa-eye"></i> Lihat
                        </a>
                        <a href="{{ route('admin.form-layanan.edit', $form->id) }}" class="text-blue-500 hover:text-blue-700 mr-3">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.form-layanan.destroy', $form->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Apakah Anda yakin ingin menghapus layanan ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-4 px-4 text-center text-gray-500">
                        Tidak ada data layanan
                        @if(request('search') || request('kategori_id'))
                            dengan filter yang diterapkan
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($formLayanans->hasPages())
    <div class="mt-6">
        {{ $formLayanans->links() }}
    </div>
    @endif
    
    @if(isset($kategori))
        <div class="mt-4">
            <a href="{{ route('admin.form-layanan.index') }}" class="text-blue-500 hover:text-blue-700">
                <i class="fas fa-arrow-left mr-2"></i>Lihat Semua Layanan
            </a>
        </div>
    @endif
</div>
@endsection