@extends('admin.layout')

@section('title', 'View Profile')

@section('header', 'View Profile')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Title</label>
        <p class="text-gray-900">{{ $profile->title }}</p>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Slug</label>
        <p class="text-gray-900">{{ $profile->slug }}</p>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Short Description</label>
        <p class="text-gray-900">{{ $profile->short_description }}</p>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Content</label>
        <div class="prose max-w-none">
            {!! $profile->content !!}
        </div>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Thumbnail</label>
        @if($profile->thumbnail)
        <img src="{{ asset('storage/' . $profile->thumbnail) }}" alt="{{ $profile->title }}" class="w-64 h-64 object-cover rounded">
        @else
        <p class="text-gray-900">No thumbnail uploaded</p>
        @endif
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Created At</label>
        <p class="text-gray-900">{{ $profile->created_at->format('d M Y, H:i') }}</p>
    </div>

    <div class="mb-6">
        <label class="block text-gray-700 font-medium mb-2">Updated At</label>
        <p class="text-gray-900">{{ $profile->updated_at->format('d M Y, H:i') }}</p>
    </div>

    <div class="flex justify-end space-x-2">
        <a href="{{ route('admin.profile.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Back to List
        </a>
        <a href="{{ route('admin.profile.edit', $profile) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-edit mr-1"></i> Edit
        </a>
        <form action="{{ route('admin.profile.destroy', $profile) }}" method="POST" 
            onsubmit="return confirm('Are you sure you want to delete this profile?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-trash mr-1"></i> Delete
            </button>
        </form>
    </div>
</div>
@endsection