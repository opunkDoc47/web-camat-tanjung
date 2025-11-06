@extends('admin.layout')

@section('title', 'View Blog')

@section('header', 'View Blog')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <!-- Blog Header -->
    <div class="border-b pb-4 mb-4">
        <h1 class="text-2xl font-bold text-gray-800">{{ $blog->title }}</h1>
        <div class="flex flex-wrap items-center mt-2 text-sm text-gray-600">
            <span class="mr-4">
                <i class="fas fa-folder mr-1"></i>
                {{ $blog->category->name }}
            </span>
            <span class="mr-4">
                <i class="fas fa-tag mr-1"></i>
                {{ $blog->type }}
            </span>
            <span class="mr-4">
                <i class="fas fa-calendar mr-1"></i>
                {{ $blog->formatted_published_at ?? 'Not published' }}
            </span>
            <span class="mr-4">
                @if($blog->status)
                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">Published</span>
                @else
                    <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">Draft</span>
                @endif
            </span>
        </div>
    </div>

    <!-- Featured Image -->
    @if($blog->image)
        <div class="mb-6 flex justify-center">
            <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full max-w-3xl h-96 object-cover rounded-lg shadow-md">
        </div>
    @endif

    <!-- Excerpt -->
    <div class="mb-6">
        <p class="text-lg text-gray-700 italic">{{ $blog->excerpt }}</p>
    </div>

    <!-- Content -->
    <div class="prose max-w-none mb-6">
        {!! $blog->body !!}
    </div>

    <!-- Actions -->
    <div class="flex justify-end space-x-2">
        <a href="{{ route('admin.blog.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Back to List
        </a>
        <a href="{{ route('admin.blog.edit', $blog->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-edit mr-1"></i> Edit
        </a>
        <form action="{{ route('admin.blog.destroy', $blog->id) }}" method="POST" 
            onsubmit="return confirm('Are you sure you want to delete this blog?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-trash mr-1"></i> Delete
            </button>
        </form>
    </div>
</div>
@endsection