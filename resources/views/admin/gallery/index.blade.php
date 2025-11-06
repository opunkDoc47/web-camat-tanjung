@extends('admin.layout')

@section('title', 'Gallery')

@section('header', 'Gallery')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Gallery</h1>
        <a href="{{ route('admin.gallery.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-plus mr-1"></i> Add Gallery Item
        </a>
    </div>

    <!-- Search Form -->
    <form method="GET" action="{{ route('admin.gallery.index') }}" class="mb-6">
        <div class="flex items-center">
            <input type="text" name="search" placeholder="Search gallery items..." value="{{ request('search') }}" 
                class="w-full px-3 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-r-md">
                <i class="fas fa-search"></i>
            </button>
            @if(request('search'))
            <a href="{{ route('admin.gallery.index') }}" class="ml-2 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Clear
            </a>
            @endif
        </div>
    </form>

    <!-- Gallery Grid -->
    @if($galleries->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($galleries as $gallery)
        <div class="bg-gray-50 border border-gray-200 rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            @if($gallery->image)
            <div class="h-48 overflow-hidden">
                <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover">
            </div>
            @endif
            <div class="p-4">
                <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $gallery->title }}</h3>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">{{ $gallery->created_at->format('d M Y') }}</span>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.gallery.show', $gallery) }}" class="text-blue-500 hover:text-blue-700">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.gallery.edit', $gallery) }}" class="text-yellow-500 hover:text-yellow-700">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.gallery.destroy', $gallery) }}" method="POST" 
                            onsubmit="return confirm('Are you sure you want to delete this gallery item?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $galleries->links() }}
    </div>
    @else
    <div class="text-center py-12">
        <i class="fas fa-images text-5xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-medium text-gray-700 mb-2">No gallery items found</h3>
        @if(request('search'))
        <p class="text-gray-500">No gallery items match your search "{{ request('search') }}".</p>
        @else
        <p class="text-gray-500">Get started by adding a new gallery item.</p>
        <a href="{{ route('admin.gallery.create') }}" class="mt-4 inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-plus mr-1"></i> Add Gallery Item
        </a>
        @endif
    </div>
    @endif
</div>
@endsection