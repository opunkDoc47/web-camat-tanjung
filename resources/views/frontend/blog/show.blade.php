@extends('frontend.layouts.app')

@section('title', $blog->title)
@section('meta_description', $blog->excerpt)
@if($blog->image)
@section('meta_image', asset(url('storage/' . $blog->image)))
@endif

@section('content')
<section class="w-full py-20">
  <div class="container px-4">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Main Content -->
      <div class="lg:col-span-2">
        <div class="bg-card rounded-xl border border-border p-6">
          <!-- Blog Header -->
          <div class="border-b border-border pb-6 mb-6">
            <h1 class="text-3xl font-bold text-foreground mb-4">{{ $blog->title }}</h1>
            <div class="flex flex-wrap items-center gap-4 text-sm text-muted-foreground">
              <span class="flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                  <path d="M12 2v2m0 16v2"/>
                  <circle cx="12" cy="12" r="10"/>
                  <circle cx="12" cy="12" r="4"/>
                  <path d="M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"/>
                </svg>
                {{ $blog->formatted_published_at }}
              </span>
              <span class="flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                  <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2Z"/><path d="M12 12V2h4l3 5 3-5h4v10"/>
                </svg>
                {{ $blog->category->name }}
              </span>
              <span class="flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                  <path d="M12 2v2m0 16v2"/>
                  <circle cx="12" cy="12" r="10"/>
                  <circle cx="12" cy="12" r="4"/>
                  <path d="M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"/>
                </svg>
                {{ $blog->type }}
              </span>
            </div>
          </div>

          <!-- Featured Image -->
          @if($blog->image)
              <div class="mb-6 rounded-lg overflow-hidden">
                  <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full h-96 object-cover">
              </div>
          @endif

          <!-- Content -->
          <div class="prose max-w-none mb-8 blog-content text-foreground">
              {!! $blog->body !!}
          </div>

          <!-- Back to Blog List -->
          <div class="mt-8">
              <a href="{{ route('frontend.blog.index') }}" class="inline-flex h-9 items-center justify-center gap-2 rounded-md border border-input bg-background px-4 py-2 text-sm font-medium ring-offset-background transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                    <path d="m12 19-7-7 7-7"/>
                    <path d="M19 12H5"/>
                  </svg>
                  Kembali ke Blog
              </a>
          </div>
        </div>
        
        <!-- Comments Section -->
        <div class="mt-8 bg-card rounded-xl border border-border p-6">
          <h2 class="text-2xl font-bold text-foreground mb-6">Komentar</h2>
          
          <!-- Display Comments -->
          @if($blog->comments->count() > 0)
              <div class="space-y-6 mb-8">
                  @foreach($blog->comments as $comment)
                      <div class="bg-muted rounded-lg p-5">
                          <div class="flex justify-between items-start mb-2">
                              <h3 class="font-bold text-foreground">{{ $comment->name }}</h3>
                              <span class="text-xs text-muted-foreground">{{ $comment->created_at->format('d M Y') }}</span>
                          </div>
                          <p class="text-muted-foreground">{{ $comment->comment }}</p>
                      </div>
                  @endforeach
              </div>
          @else
              <div class="text-center py-8 bg-muted rounded-lg mb-8">
                  <p class="text-muted-foreground">Belum ada komentar untuk artikel ini. Jadilah yang pertama berkomentar!</p>
              </div>
          @endif
          
          <!-- Comment Form -->
          <div class="bg-muted rounded-lg p-6">
              <h3 class="text-lg font-bold text-foreground mb-4">Tinggalkan Komentar</h3>
              <form action="{{ route('frontend.blog.comment.store', $blog->slug) }}" method="POST" class="space-y-4">
                  @csrf
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <div>
                          <label for="name" class="block text-sm font-medium text-foreground mb-2">Nama *</label>
                          <input type="text" name="name" id="name" required 
                              class="w-full px-3 py-2 border border-input rounded-md focus:outline-none focus:ring-2 focus:ring-ring focus:border-input">
                          @error('name')
                              <p class="text-destructive text-sm mt-1">{{ $message }}</p>
                          @enderror
                      </div>
                      <div>
                          <label for="email" class="block text-sm font-medium text-foreground mb-2">Email *</label>
                          <input type="email" name="email" id="email" required 
                              class="w-full px-3 py-2 border border-input rounded-md focus:outline-none focus:ring-2 focus:ring-ring focus:border-input">
                          @error('email')
                              <p class="text-destructive text-sm mt-1">{{ $message }}</p>
                          @enderror
                      </div>
                  </div>
                  <div>
                      <label for="comment" class="block text-sm font-medium text-foreground mb-2">Komentar *</label>
                      <textarea name="comment" id="comment" rows="4" required 
                          class="w-full px-3 py-2 border border-input rounded-md focus:outline-none focus:ring-2 focus:ring-ring focus:border-input"></textarea>
                      @error('comment')
                          <p class="text-destructive text-sm mt-1">{{ $message }}</p>
                      @enderror
                  </div>
                  <div>
                      <button type="submit" 
                          class="inline-flex h-10 items-center justify-center gap-2 rounded-md bg-primary px-6 py-2 text-sm font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                          Kirim Komentar
                      </button>
                  </div>
              </form>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="lg:col-span-1">
        <!-- Categories -->
        <div class="bg-card rounded-xl border border-border p-6 mb-6">
          <h2 class="text-lg font-bold text-foreground mb-4">Kategori</h2>
          <ul class="space-y-2">
              @foreach($categories as $category)
                  <li>
                      <a href="{{ route('frontend.blog.category', $category->slug) }}" 
                         class="text-muted-foreground hover:text-primary transition flex justify-between">
                          <span>{{ $category->name }}</span>
                      </a>
                  </li>
              @endforeach
          </ul>
        </div>

        <!-- Recommended Articles -->
        <div class="bg-card rounded-xl border border-border p-6">
          <h2 class="text-lg font-bold text-foreground mb-4">Rekomendasi Berita</h2>
          @if(isset($relatedBlogs) && $relatedBlogs->count() > 0)
              <div class="space-y-4">
                  @foreach($relatedBlogs as $relatedBlog)
                      <div class="border-b border-border pb-4 last:border-0 last:pb-0">
                          @if($relatedBlog->image)
                              <a href="{{ route('frontend.blog.show', $relatedBlog->slug) }}" class="block mb-2">
                                  <img src="{{ asset('storage/' . $relatedBlog->image) }}" alt="{{ $relatedBlog->title }}" class="w-full h-32 object-cover rounded">
                              </a>
                          @endif
                          <div class="flex justify-between items-center mb-1">
                              <span class="px-2 py-1 text-xs rounded 
                                  {{ $relatedBlog->type == 'Berita' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                  {{ $relatedBlog->type }}
                              </span>
                              <span class="text-xs text-muted-foreground">{{ $relatedBlog->formatted_published_at }}</span>
                          </div>
                          <h3 class="font-bold text-foreground mb-1">
                              <a href="{{ route('frontend.blog.show', $relatedBlog->slug) }}" class="hover:text-primary transition">
                                  {{ Str::limit($relatedBlog->title, 60) }}
                              </a>
                          </h3>
                          <p class="text-muted-foreground text-sm">{{ Str::limit($relatedBlog->excerpt, 80) }}</p>
                      </div>
                  @endforeach
              </div>
          @else
              <div class="text-center py-4">
                  <p class="text-muted-foreground">Tidak ada berita rekomendasi saat ini.</p>
              </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
@endsection