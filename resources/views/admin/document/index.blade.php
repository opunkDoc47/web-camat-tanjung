@extends('admin.layout')

@section('title', 'Documents')

@section('header', 'Documents')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Documents</h1>
        <a href="{{ route('admin.document.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-plus mr-1"></i> Add Document
        </a>
    </div>

    <!-- Search Form -->
    <form method="GET" action="{{ route('admin.document.index') }}" class="mb-6">
        <div class="flex items-center">
            <input type="text" name="search" placeholder="Search documents..." value="{{ request('search') }}" 
                class="w-full px-3 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-r-md">
                <i class="fas fa-search"></i>
            </button>
            @if(request('search'))
            <a href="{{ route('admin.document.index') }}" class="ml-2 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Clear
            </a>
            @endif
        </div>
    </form>

    <!-- Documents Table -->
    @if($documents->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-2 px-4 border-b text-left">Title</th>
                    <th class="py-2 px-4 border-b text-left">File</th>
                    <th class="py-2 px-4 border-b text-left">Created At</th>
                    <th class="py-2 px-4 border-b text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($documents as $document)
                <tr>
                    <td class="py-2 px-4 border-b">{{ $document->title }}</td>
                    <td class="py-2 px-4 border-b">
                        <a href="{{ route('admin.document.download', $document) }}" 
                           class="text-blue-500 hover:text-blue-700" 
                           target="_blank">
                            <i class="fas fa-file-download mr-1"></i> Download
                        </a>
                    </td>
                    <td class="py-2 px-4 border-b">{{ $document->created_at->format('d M Y') }}</td>
                    <td class="py-2 px-4 border-b">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.document.show', $document) }}" class="text-blue-500 hover:text-blue-700">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.document.edit', $document) }}" class="text-yellow-500 hover:text-yellow-700">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.document.destroy', $document) }}" method="POST" 
                                onsubmit="return confirm('Are you sure you want to delete this document?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $documents->links() }}
    </div>
    @else
    <div class="text-center py-8">
        <i class="fas fa-file-alt text-5xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-medium text-gray-700 mb-2">No documents found</h3>
        @if(request('search'))
        <p class="text-gray-500">No documents match your search "{{ request('search') }}".</p>
        @else
        <p class="text-gray-500">Get started by adding a new document.</p>
        <a href="{{ route('admin.document.create') }}" class="mt-4 inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-plus mr-1"></i> Add Document
        </a>
        @endif
    </div>
    @endif
</div>
@endsection