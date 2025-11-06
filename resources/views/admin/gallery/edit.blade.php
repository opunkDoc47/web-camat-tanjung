@extends('admin.layout')

@section('title', 'Edit Gallery Item')

@section('header', 'Edit Gallery Item')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <form action="{{ route('admin.gallery.update', $gallery) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Title -->
        <div class="mb-4">
            <label for="title" class="block text-gray-700 font-medium mb-2">Title *</label>
            <input type="text" name="title" id="title" value="{{ old('title', $gallery->title) }}"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            @error('title')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Image -->
        <div class="mb-4">
            <label for="image" class="block text-gray-700 font-medium mb-2">Image</label>
            <input type="file" name="image" id="image" accept="image/*"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <p class="text-gray-500 text-sm mt-1">Supported formats: JPEG, PNG, JPG, GIF, SVG, WEBP. Max file size: 2MB</p>
            <p class="text-gray-500 text-sm mt-1">Leave blank to keep the current image.</p>
            @if($gallery->image)
            <div class="mt-2">
                <p class="text-gray-700 font-medium mb-1">Current Image:</p>
                <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-32 h-32 object-cover rounded">
            </div>
            @endif
            @error('image')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-2">
            <a href="{{ route('admin.gallery.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Cancel
            </a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Update Gallery Item
            </button>
        </div>
    </form>
</div>
@endsection