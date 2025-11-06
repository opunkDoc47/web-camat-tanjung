@extends('admin.layout')

@section('title', 'Edit Blog')

@section('header', 'Edit Blog')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <form action="{{ route('admin.blog.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="col-span-1">
                <!-- Title -->
                <div class="mb-4">
                    <label for="title" class="block text-gray-700 font-medium mb-2">Title *</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $blog->title) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div class="mb-4">
                    <label for="category_id" class="block text-gray-700 font-medium mb-2">Category *</label>
                    <select name="category_id" id="category_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $blog->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Type -->
                <div class="mb-4">
                    <label for="type" class="block text-gray-700 font-medium mb-2">Type *</label>
                    <select name="type" id="type"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="Berita" {{ old('type', $blog->type) == 'Berita' ? 'selected' : '' }}>Berita</option>
                        <option value="Pengumuman" {{ old('type', $blog->type) == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                    </select>
                    @error('type')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Slug -->
                <div class="mb-4">
                    <label for="slug" class="block text-gray-700 font-medium mb-2">Slug</label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug', $blog->slug) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-gray-500 text-sm mt-1">Leave blank to auto-generate from title</p>
                    @error('slug')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <div class="flex items-center">
                        <input type="checkbox" name="status" id="status" {{ old('status', $blog->status) ? 'checked' : '' }}
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="status" class="ml-2 block text-gray-700 font-medium">
                            Publish
                        </label>
                    </div>
                    <p class="text-gray-500 text-sm mt-1">Check to publish immediately</p>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-span-1">
                <!-- Image -->
                <div class="mb-4">
                    <label for="image" class="block text-gray-700 font-medium mb-2">Featured Image</label>
                    <input type="file" name="image" id="image"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-gray-500 text-sm mt-1">Max file size: 2MB. Supported formats: jpeg, png, jpg, gif, svg</p>
                    @if($blog->image)
                    <div class="mt-2">
                        <p class="text-gray-700 font-medium mb-1">Current Image:</p>
                        <img src="{{ asset('storage/' . $blog->image) }}" alt="Current Image" class="w-32 h-32 object-cover rounded">
                    </div>
                    @endif
                    @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Excerpt -->
                <div class="mb-4">
                    <label for="excerpt" class="block text-gray-700 font-medium mb-2">Excerpt *</label>
                    <textarea name="excerpt" id="excerpt" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('excerpt', $blog->excerpt) }}</textarea>
                    @error('excerpt')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Body -->
        <div class="mb-4">
            <label for="body" class="block text-gray-700 font-medium mb-2">Content *</label>
            <textarea name="body" id="myeditorinstance">{{ old('body', $blog->body) }}</textarea>
            @error('body')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-2">
            <a href="{{ route('admin.blog.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Cancel
            </a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Update Blog
            </button>
        </div>
    </form>
    
    <!-- Comments Section -->
    <div class="mt-8 bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Comments ({{ $blog->comments->count() }})</h3>
        
        @if($blog->comments->count() > 0)
            <div class="space-y-4">
                @foreach($blog->comments as $comment)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-bold text-gray-800">{{ $comment->name }}</h4>
                                <p class="text-gray-600 text-sm">{{ $comment->email }}</p>
                                <p class="text-gray-500 text-xs mt-1">{{ $comment->created_at->format('d M Y, H:i') }}</p>
                            </div>
                            <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this comment?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                        <div class="mt-3">
                            <p class="text-gray-700">{{ $comment->comment }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-4 text-gray-500">
                <p>No comments yet.</p>
            </div>
        @endif
    </div>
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
        // Image upload configuration
        images_upload_url: '/admin/blog/upload-image',
        automatic_uploads: true,
        file_picker_types: 'image',
        images_reuse_filename: true,
    });
</script>
@endsection