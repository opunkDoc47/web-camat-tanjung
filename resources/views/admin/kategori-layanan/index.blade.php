@extends('admin.layout')

@section('title', 'Bidang/Seksi')

@section('header', 'Bidang/Seksi')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold">Daftar Bidang/Seksi</h2>
        <a href="{{ route('admin.kategori-layanan.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-plus mr-2"></i>Tambah Bidang/Seksi
        </a>
    </div>

    <!-- Search Form -->
    <div class="mb-6">
        <form method="GET" action="{{ route('admin.kategori-layanan.index') }}" class="flex flex-col sm:flex-row gap-2">
            <div class="flex-grow">
                <input type="text" name="search" value="{{ request('search') }}" 
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                       placeholder="Cari bidang/seksi...">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-search mr-2"></i>Cari
                </button>
                @if(request('search'))
                <a href="{{ route('admin.kategori-layanan.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-times mr-2"></i>Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-2 px-4 bg-gray-100 text-left">No</th>
                    <th class="py-2 px-4 bg-gray-100 text-left">Nama Bidang/Seksi</th>
                    <th class="py-2 px-4 bg-gray-100 text-left">Tanggal Dibuat</th>
                    <th class="py-2 px-4 bg-gray-100 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoriLayanans as $kategori)
                <tr class="border-b">
                    <td class="py-2 px-4">{{ $kategoriLayanans->firstItem() + $loop->index }}</td>
                    <td class="py-2 px-4">{{ $kategori->nama_kategori }}</td>
                    <td class="py-2 px-4">{{ $kategori->created_at->format('d M Y') }}</td>
                    <td class="py-2 px-4">
                        <a href="{{ route('admin.form-layanan.by-category', $kategori->id) }}" class="text-green-500 hover:text-green-700 mr-3">
                            <i class="fas fa-file-alt"></i> Layanan
                        </a>
                        <a href="{{ route('admin.kategori-layanan.edit', $kategori->id) }}" class="text-blue-500 hover:text-blue-700 mr-3">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.kategori-layanan.destroy', $kategori->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Apakah Anda yakin ingin menghapus bidang/seksi ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-4 px-4 text-center text-gray-500">
                        Tidak ada data bidang/seksi
                        @if(request('search'))
                            untuk kata kunci "{{ request('search') }}"
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($kategoriLayanans->hasPages())
    <div class="mt-6">
        {{ $kategoriLayanans->links() }}
    </div>
    @endif
</div>
@endsection