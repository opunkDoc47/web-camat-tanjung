@extends('admin.layout')

@section('title', 'View Gallery Item')

@section('header', 'View Gallery Item')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Title</label>
        <p class="text-gray-900">{{ $gallery->title }}</p>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Image</label>
        @if($gallery->image)
        <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-64 object-cover rounded">
        @else
        <p class="text-gray-900">No image uploaded</p>
        @endif
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Created At</label>
        <p class="text-gray-900">{{ $gallery->created_at->format('d M Y, H:i') }}</p>
    </div>

    <div class="mb-6">
        <label class="block text-gray-700 font-medium mb-2">Updated At</label>
        <p class="text-gray-900">{{ $gallery->updated_at->format('d M Y, H:i') }}</p>
    </div>

    <div class="flex justify-end space-x-2">
        <a href="{{ route('admin.gallery.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Back to List
        </a>
        <a href="{{ route('admin.gallery.edit', $gallery) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-edit mr-1"></i> Edit
        </a>
        <form action="{{ route('admin.gallery.destroy', $gallery) }}" method="POST" 
            onsubmit="return confirm('Are you sure you want to delete this gallery item?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-trash mr-1"></i> Delete
            </button>
        </form>
    </div>
</div>
@endsection