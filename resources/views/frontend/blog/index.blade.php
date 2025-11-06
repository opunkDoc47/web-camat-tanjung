@extends('frontend.layout')

@section('title', 'Informasi')
@section('meta_description', 'Informasi terkini dari Kantor Camat Tanjung - Temukan berita dan pengumuman terkini seputar Kecamatan Tanjung')

@section('content')
<div class="bg-gradient-to-br from-white to-green-50 rounded-3xl shadow-xl p-6 mb-8 border border-green-100">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-green-800 mb-2 flex items-center gap-3">
            <i class="fas fa-newspaper text-green-600"></i>
            Informasi
            @if(request('type'))
                <span class="text-lg font-normal">/ {{ request('type') }}</span>
            @endif
        </h1>
        <p class="text-gray-600">Temukan berita dan pengumuman terkini seputar Kecamatan Tanjung</p>
    </div>
    
    <!-- Search Form -->
    <form method="GET" action="{{ route('frontend.blog.index') }}" class="mb-8 bg-white p-6 rounded-2xl shadow-md border border-gray-100">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-grow">
                <label class="block text-sm font-medium text-gray-700 mb-1">Kata Kunci</label>
                <input type="text" name="search" placeholder="Cari informasi..." value="{{ request('search') }}" 
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold py-2.5 px-4 rounded-lg shadow-md hover:shadow-lg transition flex items-center gap-2 flex-1 justify-center">
                    <i class="fas fa-search"></i>
                    <span>Cari</span>
                </button>
                <a href="{{ route('frontend.blog.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2.5 px-4 rounded-lg transition flex items-center justify-center">
                    <i class="fas fa-sync-alt"></i>
                </a>
            </div>
        </div>
        
        <!-- Hidden type filter to maintain context -->
        @if(request('type'))
            <input type="hidden" name="type" value="{{ request('type') }}">
        @endif
    </form>

    <!-- Blog Posts -->
    @if($blogs->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($blogs as $blog)
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100 flex flex-col h-full">
                    @if($blog->image)
                        <div class="overflow-hidden h-48">
                            <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                        </div>
                    @else
                        <div class="bg-gradient-to-r from-green-400 to-green-600 h-48 flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-5xl opacity-30"></i>
                        </div>
                    @endif
                    <div class="p-5 flex flex-col flex-grow">
                        <div class="flex justify-between items-start mb-3">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                {{ $blog->type == 'Berita' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                {{ $blog->type }}
                            </span>
                            <span class="text-xs text-gray-500 whitespace-nowrap">{{ $blog->formatted_published_at }}</span>
                        </div>
                        <h2 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2">
                            <a href="{{ route('frontend.blog.show', $blog->slug) }}" class="hover:text-green-600 transition">
                                {{ $blog->title }}
                            </a>
                        </h2>
                        <p class="text-gray-600 text-sm mb-4 flex-grow line-clamp-3">{{ $blog->excerpt }}</p>
                        <div class="flex justify-between items-center mt-auto pt-2">
                            <span class="text-xs text-gray-500 flex items-center gap-1">
                                <i class="fas fa-folder text-xs"></i>
                                {{ $blog->category->name }}
                            </span>
                            <a href="{{ route('frontend.blog.show', $blog->slug) }}" class="text-green-600 hover:text-green-800 text-sm font-semibold flex items-center gap-1 group">
                                Baca <i class="fas fa-arrow-right ml-1 transition-transform duration-200 group-hover:translate-x-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            {{ $blogs->links() }}
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm border border-gray-100">
            <i class="fas fa-newspaper text-5xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-medium text-gray-700 mb-2">Tidak ada informasi ditemukan</h3>
            @if(request('type'))
                <p class="text-gray-500 max-w-md mx-auto">Belum ada {{ strtolower(request('type')) }} yang dipublikasikan.</p>
            @else
                <p class="text-gray-500 max-w-md mx-auto">Silakan coba kata kunci pencarian yang berbeda.</p>
            @endif
        </div>
    @endif
</div>

@endsection