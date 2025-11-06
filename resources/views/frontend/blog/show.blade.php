@extends('frontend.layout')

@section('title', $blog->title)
@section('meta_description', $blog->excerpt)
@if($blog->image)
@section('meta_image', asset('storage/' . $blog->image))
@endif

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Content -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <!-- Blog Header -->
            <div class="border-b pb-4 mb-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $blog->title }}</h1>
                <div class="flex flex-wrap items-center text-sm text-gray-600">
                    <span class="mr-4 flex items-center">
                        <i class="fas fa-folder mr-1"></i>
                        {{ $blog->category->name }}
                    </span>
                    <span class="mr-4 flex items-center">
                        <i class="fas fa-tag mr-1"></i>
                        {{ $blog->type }}
                    </span>
                    <span class="mr-4 flex items-center">
                        <i class="fas fa-calendar mr-1"></i>
                        {{ $blog->formatted_published_at }}
                    </span>
                </div>
            </div>

            <!-- Featured Image -->
            @if($blog->image)
                <div class="mb-6">
                    <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full h-96 object-cover rounded-lg">
                </div>
            @endif

            <!-- Excerpt -->
            <div class="mb-6">
                <p class="text-lg text-gray-700 italic">{{ $blog->excerpt }}</p>
            </div>

            <!-- Content -->
            <div class="prose max-w-none mb-6 blog-content">
                {!! $blog->body !!}
            </div>

            <!-- Back to Blog List -->
            <div class="mt-8">
                <a href="{{ route('frontend.blog.index') }}" class="inline-flex items-center text-green-600 hover:text-green-800">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Blog
                </a>
            </div>
            
            <!-- Comments Section -->
            <div class="mt-12 border-t border-gray-200 pt-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">Komentar</h3>
                
                <!-- Display Comments -->
                @if($blog->comments->count() > 0)
                    <div class="space-y-6 mb-8">
                        @foreach($blog->comments as $comment)
                            <div class="bg-gray-50 rounded-lg p-5 border border-gray-100">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-bold text-gray-800">{{ $comment->name }}</h4>
                                    <span class="text-xs text-gray-500">{{ $comment->created_at->format('d M Y') }}</span>
                                </div>
                                <p class="text-gray-700">{{ $comment->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-6 bg-gray-50 rounded-lg mb-8">
                        <p class="text-gray-500">Belum ada komentar untuk artikel ini. Jadilah yang pertama berkomentar!</p>
                    </div>
                @endif
                
                <!-- Comment Form -->
                <div class="bg-white rounded-lg shadow-md p-6 border border-gray-100">
                    <h4 class="text-lg font-bold text-gray-800 mb-4">Tinggalkan Komentar</h4>
                    <form action="{{ route('frontend.blog.comment.store', $blog->slug) }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama *</label>
                                <input type="text" name="name" id="name" required 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                                <input type="email" name="email" id="email" required 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div>
                            <label for="comment" class="block text-sm font-medium text-gray-700 mb-1">Komentar *</label>
                            <textarea name="comment" id="comment" rows="4" required 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"></textarea>
                            @error('comment')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <button type="submit" 
                                class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2.5 px-6 rounded-lg shadow-md hover:shadow-lg transition duration-300">
                                Kirim Komentar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1">
        <!-- Categories -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Kategori</h2>
            <ul class="space-y-2">
                @foreach($categories as $category)
                    <li>
                        <a href="{{ route('frontend.blog.category', $category->slug) }}" 
                           class="text-gray-600 hover:text-green-600 transition flex justify-between">
                            <span>{{ $category->name }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Recommended Articles -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Rekomendasi Berita</h2>
            @if(isset($relatedBlogs) && $relatedBlogs->count() > 0)
                <div class="space-y-4">
                    @foreach($relatedBlogs as $relatedBlog)
                        <div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                            @if($relatedBlog->image)
                                <a href="{{ route('frontend.blog.show', $relatedBlog->slug) }}" class="block mb-2">
                                    <img src="{{ asset('storage/' . $relatedBlog->image) }}" alt="{{ $relatedBlog->title }}" class="w-full h-32 object-cover rounded">
                                </a>
                            @endif
                            <div class="flex justify-between items-center mb-1">
                                <span class="px-2 py-1 text-xs rounded 
                                    {{ $relatedBlog->type == 'Berita' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                    {{ $relatedBlog->type }}
                                </span>
                                <span class="text-xs text-gray-500">{{ $relatedBlog->formatted_published_at }}</span>
                            </div>
                            <h3 class="font-bold text-gray-800 mb-1">
                                <a href="{{ route('frontend.blog.show', $relatedBlog->slug) }}" class="hover:text-green-600 transition">
                                    {{ Str::limit($relatedBlog->title, 60) }}
                                </a>
                            </h3>
                            <p class="text-gray-600 text-sm">{{ Str::limit($relatedBlog->excerpt, 80) }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-4">
                    <p class="text-gray-500">Tidak ada berita rekomendasi saat ini.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection