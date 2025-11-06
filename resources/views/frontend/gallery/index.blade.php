@extends('frontend.layout')

@section('title', 'Galeri')
@section('meta_description', 'Galeri kegiatan dan dokumentasi dari Kantor Camat Tanjung - Portal resmi Kecamatan Tanjung untuk pelayanan publik dan informasi terkini')

@section('content')
<div class="bg-gradient-to-br from-white to-green-50 rounded-3xl shadow-xl p-6 mb-8 border border-green-100">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-green-800 mb-2 flex items-center gap-3">
            <i class="fas fa-images text-blue-600"></i>
            Galeri
        </h1>
        <p class="text-gray-600">Kegiatan dan dokumentasi dari Kantor Camat Tanjung</p>
    </div>
    
    <!-- Search Form -->
    <form method="GET" action="{{ route('frontend.gallery.index') }}" class="mb-8 bg-white p-6 rounded-2xl shadow-md border border-gray-100">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-grow">
                <label class="block text-sm font-medium text-gray-700 mb-1">Cari Galeri</label>
                <input type="text" name="search" placeholder="Cari galeri..." value="{{ request('search') }}" 
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold py-2.5 px-4 rounded-lg shadow-md hover:shadow-lg transition flex items-center gap-2">
                    <i class="fas fa-search"></i>
                    <span>Cari</span>
                </button>
                <a href="{{ route('frontend.gallery.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2.5 px-4 rounded-lg transition flex items-center justify-center">
                    <i class="fas fa-sync-alt"></i>
                </a>
            </div>
        </div>
    </form>

    <!-- Gallery Grid -->
    @if($galleries->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($galleries as $gallery)
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100 flex flex-col h-full">
                    @if($gallery->image)
                        <div class="overflow-hidden h-48">
                            <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                        </div>
                    @else
                        <div class="bg-gradient-to-r from-blue-400 to-blue-600 h-48 flex items-center justify-center">
                            <i class="fas fa-image text-white text-5xl opacity-30"></i>
                        </div>
                    @endif
                    <div class="p-5 flex flex-col flex-grow">
                        <h2 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2">
                            {{ $gallery->title }}
                        </h2>
                        <p class="text-xs text-gray-500 mt-auto">
                            {{ $gallery->created_at->format('d M Y') }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            {{ $galleries->links() }}
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm border border-gray-100">
            <i class="fas fa-images text-5xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-medium text-gray-700 mb-2">Tidak ada galeri ditemukan</h3>
            @if(request('search'))
            <p class="text-gray-500 max-w-md mx-auto">Tidak ada galeri yang sesuai dengan kata kunci "{{ request('search') }}".</p>
            @else
            <p class="text-gray-500 max-w-md mx-auto">Belum ada gambar yang diunggah.</p>
            @endif
        </div>
    @endif
</div>
@endsection