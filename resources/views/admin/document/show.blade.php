@extends('admin.layout')

@section('title', 'View Document')

@section('header', 'View Document')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Title</label>
        <p class="text-gray-900">{{ $document->title }}</p>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">File</label>
        @if($document->file)
        <a href="{{ route('admin.document.download', $document) }}" 
           class="text-blue-500 hover:text-blue-700" 
           target="_blank">
            <i class="fas fa-file-download mr-1"></i> {{ basename($document->file) }}
        </a>
        @else
        <p class="text-gray-900">No file uploaded</p>
        @endif
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Created At</label>
        <p class="text-gray-900">{{ $document->created_at->format('d M Y, H:i') }}</p>
    </div>

    <div class="mb-6">
        <label class="block text-gray-700 font-medium mb-2">Updated At</label>
        <p class="text-gray-900">{{ $document->updated_at->format('d M Y, H:i') }}</p>
    </div>

    <div class="flex justify-end space-x-2">
        <a href="{{ route('admin.document.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Back to List
        </a>
        <a href="{{ route('admin.document.edit', $document) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-edit mr-1"></i> Edit
        </a>
        <form action="{{ route('admin.document.destroy', $document) }}" method="POST" 
            onsubmit="return confirm('Are you sure you want to delete this document?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-trash mr-1"></i> Delete
            </button>
        </form>
    </div>
</div>
@endsection