@extends('admin.layout')

@section('title', 'Edit Profile')

@section('header', 'Edit Profile')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <form action="{{ route('admin.profile.update', $profile) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Title -->
        <div class="mb-4">
            <label for="title" class="block text-gray-700 font-medium mb-2">Title *</label>
            <input type="text" name="title" id="title" value="{{ old('title', $profile->title) }}"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            @error('title')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Slug -->
        <div class="mb-4">
            <label for="slug" class="block text-gray-700 font-medium mb-2">Slug</label>
            <input type="text" name="slug" id="slug" value="{{ old('slug', $profile->slug) }}"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <p class="text-gray-500 text-sm mt-1">Leave blank to auto-generate from title</p>
            @error('slug')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Short Description -->
        <div class="mb-4">
            <label for="short_description" class="block text-gray-700 font-medium mb-2">Short Description *</label>
            <textarea name="short_description" id="short_description" rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('short_description', $profile->short_description) }}</textarea>
            @error('short_description')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Content -->
        <div class="mb-4">
            <label for="content" class="block text-gray-700 font-medium mb-2">Content *</label>
            <textarea name="content" id="myeditorinstance">{{ old('content', $profile->content) }}</textarea>
            @error('content')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Thumbnail -->
        <div class="mb-4">
            <label for="thumbnail" class="block text-gray-700 font-medium mb-2">Thumbnail</label>
            <input type="file" name="thumbnail" id="thumbnail"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <p class="text-gray-500 text-sm mt-1">Supported formats: JPEG, PNG, JPG, GIF, SVG. Max file size: 2MB</p>
            <p class="text-gray-500 text-sm mt-1">Leave blank to keep the current thumbnail.</p>
            @if($profile->thumbnail)
            <div class="mt-2">
                <p class="text-gray-700 font-medium mb-1">Current Thumbnail:</p>
                <img src="{{ asset('storage/' . $profile->thumbnail) }}" alt="{{ $profile->title }}" class="w-32 h-32 object-cover rounded">
            </div>
            @endif
            @error('thumbnail')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-2">
            <a href="{{ route('admin.profile.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Cancel
            </a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Update Profile
            </button>
        </div>
    </form>
</div>

<script src="https://cdn.tiny.cloud/1/pci9p2fwcwazwwv9klanhbtlmsuoob6xwuarsxqg5zbiiess/tinymce/8/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({
        selector: '#myeditorinstance',
        plugins: [
            'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'lists', 'searchreplace', 'table', 'visualblocks', 'wordcount',
            'checklist', 'mediaembed', 'casechange', 'formatpainter', 'pageembed', 'a11ychecker', 'tinymcespellchecker', 'permanentpen', 'powerpaste', 'advtable', 'advcode', 'advtemplate', 'ai',
            'uploadcare', // Plugin Uploadcare yang menangani image/media
            'mentions', 'tinycomments', 'tableofcontents', 'footnotes', 'mergetags', 'autocorrect', 'typography', 'inlinecss', 'markdown', 'importword', 'exportword', 'exportpdf'
        ],

        // Tombol 'uploadcare' di toolbar akan memanggil fungsi upload
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | uploadcare table | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',

        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        mergetags_list: [{
                value: 'First.Name',
                title: 'First Name'
            },
            {
                value: 'Email',
                title: 'Email'
            },
        ],
        ai_request: (request, respondWith) => respondWith.string(() => Promise.reject('See docs to implement AI Assistant')),
        uploadcare_public_key: '8c2c74d1cf0b8edc300e',
        height: 500,
        menubar: true,
        branding: false,
    });
</script>
@endsection