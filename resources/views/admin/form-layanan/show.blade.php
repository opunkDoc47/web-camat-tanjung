@extends('admin.layout')

@section('title', 'Detail Layanan')

@section('header', 'Detail Layanan')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Layanan</label>
            <p class="text-gray-900">{{ $formLayanan->nama_layanan }}</p>
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Bidang/Seksi</label>
            <p class="text-gray-900">{{ $formLayanan->kategoriLayanan->nama_kategori }}</p>
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Dibuat</label>
            <p class="text-gray-900">{{ $formLayanan->created_at->format('d M Y H:i') }}</p>
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Terakhir Diubah</label>
            <p class="text-gray-900">{{ $formLayanan->updated_at->format('d M Y H:i') }}</p>
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Waktu Pelayanan</label>
            <p class="text-gray-900">{{ $formLayanan->waktu_pelayanan ?? 'Tidak ditentukan' }}</p>
        </div>
    </div>
    
    <div class="mt-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
        <p class="text-gray-900">{{ $formLayanan->deskripsi ?? 'Tidak ada deskripsi' }}</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-lg font-semibold mb-4">List Inputan</h3>
    @if($formLayanan->listinputan && count(json_decode($formLayanan->listinputan, true)) > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead>
                    <tr>
                        <th class="py-2 px-4 bg-gray-100 text-left">No</th>
                        <th class="py-2 px-4 bg-gray-100 text-left">Nama Input</th>
                        <th class="py-2 px-4 bg-gray-100 text-left">Tipe Input</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(json_decode($formLayanan->listinputan, true) as $index => $input)
                    <tr class="border-b">
                        <td class="py-2 px-4">{{ $index + 1 }}</td>
                        <td class="py-2 px-4">{{ $input['nama'] ?? '' }}</td>
                        <td class="py-2 px-4">{{ $input['type'] ?? '' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-gray-500">Belum ada inputan yang ditambahkan.</p>
    @endif
</div>

<div class="mt-6">
    <a href="{{ route('admin.form-layanan.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
    <a href="{{ route('admin.form-layanan.edit', $formLayanan->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
        <i class="fas fa-edit mr-2"></i>Edit
    </a>
</div>
@endsection