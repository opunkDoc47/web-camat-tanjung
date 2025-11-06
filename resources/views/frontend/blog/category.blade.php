@extends('frontend.layout')

@section('title', 'Blog - ' . $category->name)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
    <div class="lg:col-span-3">
        <div class="bg-gradient-to-br from-white to-green-50 rounded-3xl shadow-xl p-6 mb-6 border border-green-100">
            <div class="mb-6">
                <h1 class="text-3xl font-extrabold text-green-800 mb-2 flex items-center gap-3">
                    <i class="fas fa-folder text-green-600"></i>
                    {{ $category->name }}
                </h1>
                <p class="text-gray-600">Berita dan pengumuman dalam kategori {{ $category->name }}</p>
            </div>
            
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
                    <h3 class="text-xl font-medium text-gray-700 mb-2">Tidak ada berita dalam kategori ini</h3>
                    <p class="text-gray-500 max-w-md mx-auto">Belum ada berita atau pengumuman yang dipublikasikan dalam kategori {{ $category->name }}.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Categories Sidebar -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-md p-6 sticky top-6 border border-gray-100">
            <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-tags text-green-600"></i>
                Kategori
            </h2>
            <ul class="space-y-2">
                @foreach($categories as $cat)
                    <li>
                        <a href="{{ route('frontend.blog.category', $cat->slug) }}" 
                           class="block px-4 py-3 rounded-lg transition {{ $cat->id == $category->id ? 'bg-green-100 text-green-800 font-medium' : 'hover:bg-gray-100 text-gray-600' }}">
                            <div class="flex justify-between items-center">
                                <span>{{ $cat->name }}</span>
                                <i class="fas fa-chevron-right text-xs opacity-50"></i>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection