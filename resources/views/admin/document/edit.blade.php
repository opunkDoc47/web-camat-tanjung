@extends('admin.layout')

@section('title', 'Edit Document')

@section('header', 'Edit Document')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <form action="{{ route('admin.document.update', $document) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Title -->
        <div class="mb-4">
            <label for="title" class="block text-gray-700 font-medium mb-2">Title *</label>
            <input type="text" name="title" id="title" value="{{ old('title', $document->title) }}"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            @error('title')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- File -->
        <div class="mb-4">
            <label for="file" class="block text-gray-700 font-medium mb-2">File</label>
            <input type="file" name="file" id="file" accept=".pdf,application/pdf"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <p class="text-gray-500 text-sm mt-1">Supported format: PDF only. Max file size: 10MB</p>
            <p class="text-gray-500 text-sm mt-1">Leave blank to keep the current file.</p>
            @if($document->file)
            <div class="mt-2">
                <p class="text-gray-700 font-medium mb-1">Current File:</p>
                <a href="{{ route('admin.document.download', $document) }}" 
                   class="text-blue-500 hover:text-blue-700" 
                   target="_blank">
                    <i class="fas fa-file-download mr-1"></i> {{ basename($document->file) }}
                </a>
            </div>
            @endif
            @error('file')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-2">
            <a href="{{ route('admin.document.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Cancel
            </a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Update Document
            </button>
        </div>
    </form>
</div>
@endsection