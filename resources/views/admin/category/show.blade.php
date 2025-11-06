@extends('admin.layout')

@section('title', 'View Category')

@section('header', 'View Category')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="mb-4">
        <h2 class="text-xl font-semibold text-gray-800">Category Details</h2>
    </div>
    
    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Name</label>
        <p class="text-gray-900">{{ $category->name }}</p>
    </div>
    
    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Slug</label>
        <p class="text-gray-900">{{ $category->slug }}</p>
    </div>
    
    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Blog Count</label>
        <p class="text-gray-900">{{ $category->blogs()->count() }}</p>
    </div>
    
    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Created At</label>
        <p class="text-gray-900">{{ $category->created_at->format('d M Y, H:i') }}</p>
    </div>
    
    <div class="mb-6">
        <label class="block text-gray-700 font-medium mb-2">Updated At</label>
        <p class="text-gray-900">{{ $category->updated_at->format('d M Y, H:i') }}</p>
    </div>
    
    <div class="flex justify-end space-x-2">
        <a href="{{ route('admin.category.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Back to List
        </a>
        <a href="{{ route('admin.category.edit', $category->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-edit mr-1"></i> Edit
        </a>
        <form action="{{ route('admin.category.destroy', $category->id) }}" method="POST" 
            onsubmit="return confirm('Are you sure you want to delete this category?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-trash mr-1"></i> Delete
            </button>
        </form>
    </div>
</div>
@endsection