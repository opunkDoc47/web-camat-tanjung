@extends('admin.layout')

@section('title', 'Blog Management')

@section('header', 'Blog Management')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold">All Blogs</h2>
        <a href="{{ route('admin.blog.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-plus mr-2"></i>Create New Blog
        </a>
    </div>

    <!-- Search and Filter Form -->
    <form method="GET" action="{{ route('admin.blog.index') }}" class="mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <input type="text" name="search" placeholder="Search by title..." value="{{ request('search') }}" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Types</option>
                    <option value="Berita" {{ request('type') == 'Berita' ? 'selected' : '' }}>Berita</option>
                    <option value="Pengumuman" {{ request('type') == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                </select>
            </div>
            <div>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
                <a href="{{ route('admin.blog.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded ml-2">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <!-- Blogs Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-2 px-4 border-b text-left">Title</th>
                    <th class="py-2 px-4 border-b text-left">Category</th>
                    <th class="py-2 px-4 border-b text-left">Type</th>
                    <th class="py-2 px-4 border-b text-left">Status</th>
                    <th class="py-2 px-4 border-b text-left">Published At</th>
                    <th class="py-2 px-4 border-b text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($blogs as $blog)
                <tr class="hover:bg-gray-50">
                    <td class="py-2 px-4 border-b">
                        <div class="font-medium">{{ $blog->title }}</div>
                        <div class="text-sm text-gray-500">{{ Str::limit($blog->excerpt, 50) }}</div>
                    </td>
                    <td class="py-2 px-4 border-b">{{ $blog->category->name }}</td>
                    <td class="py-2 px-4 border-b">
                        <span class="px-2 py-1 text-xs rounded 
                            {{ $blog->type == 'Berita' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                            {{ $blog->type }}
                        </span>
                    </td>
                    <td class="py-2 px-4 border-b">
                        @if($blog->status)
                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">Published</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">Draft</span>
                        @endif
                    </td>
                    <td class="py-2 px-4 border-b">{{ $blog->formatted_published_at ?? '-' }}</td>
                    <td class="py-2 px-4 border-b">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.blog.show', $blog->id) }}" class="text-blue-500 hover:text-blue-700">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.blog.edit', $blog->id) }}" class="text-yellow-500 hover:text-yellow-700">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.blog.destroy', $blog->id) }}" method="POST" 
                                onsubmit="return confirm('Are you sure you want to delete this blog?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-4 px-4 border-b text-center text-gray-500">
                        No blogs found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $blogs->links() }}
    </div>
</div>
@endsection