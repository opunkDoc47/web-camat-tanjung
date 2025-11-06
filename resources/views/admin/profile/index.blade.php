@extends('admin.layout')

@section('title', 'Profiles')

@section('header', 'Profiles')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Profiles</h1>
        <a href="{{ route('admin.profile.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-plus mr-1"></i> Add Profile
        </a>
    </div>

    <!-- Search Form -->
    <form method="GET" action="{{ route('admin.profile.index') }}" class="mb-6">
        <div class="flex items-center">
            <input type="text" name="search" placeholder="Search profiles..." value="{{ request('search') }}" 
                class="w-full px-3 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-r-md">
                <i class="fas fa-search"></i>
            </button>
            @if(request('search'))
            <a href="{{ route('admin.profile.index') }}" class="ml-2 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Clear
            </a>
            @endif
        </div>
    </form>

    <!-- Profiles Table -->
    @if($profiles->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-2 px-4 border-b text-left">Title</th>
                    <th class="py-2 px-4 border-b text-left">Slug</th>
                    <th class="py-2 px-4 border-b text-left">Short Description</th>
                    <th class="py-2 px-4 border-b text-left">Thumbnail</th>
                    <th class="py-2 px-4 border-b text-left">Created At</th>
                    <th class="py-2 px-4 border-b text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($profiles as $profile)
                <tr>
                    <td class="py-2 px-4 border-b">{{ $profile->title }}</td>
                    <td class="py-2 px-4 border-b">{{ $profile->slug }}</td>
                    <td class="py-2 px-4 border-b">{{ Str::limit($profile->short_description, 50) }}</td>
                    <td class="py-2 px-4 border-b">
                        @if($profile->thumbnail)
                        <img src="{{ asset('storage/' . $profile->thumbnail) }}" alt="{{ $profile->title }}" class="w-16 h-16 object-cover rounded">
                        @else
                        <span class="text-gray-500">No thumbnail</span>
                        @endif
                    </td>
                    <td class="py-2 px-4 border-b">{{ $profile->created_at->format('d M Y') }}</td>
                    <td class="py-2 px-4 border-b">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.profile.show', $profile) }}" class="text-blue-500 hover:text-blue-700">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.profile.edit', $profile) }}" class="text-yellow-500 hover:text-yellow-700">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.profile.destroy', $profile) }}" method="POST" 
                                onsubmit="return confirm('Are you sure you want to delete this profile?')">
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
        {{ $profiles->links() }}
    </div>
    @else
    <div class="text-center py-8">
        <i class="fas fa-user-circle text-5xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-medium text-gray-700 mb-2">No profiles found</h3>
        @if(request('search'))
        <p class="text-gray-500">No profiles match your search "{{ request('search') }}".</p>
        @else
        <p class="text-gray-500">Get started by adding a new profile.</p>
        <a href="{{ route('admin.profile.create') }}" class="mt-4 inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            <i class="fas fa-plus mr-1"></i> Add Profile
        </a>
        @endif
    </div>
    @endif
</div>
@endsection