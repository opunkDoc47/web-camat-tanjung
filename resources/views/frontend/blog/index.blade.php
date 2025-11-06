@extends('frontend.layouts.app')

@section('title', 'Informasi')
@section('meta_description', 'Informasi terkini dari Kantor Camat Tanjung - Temukan berita dan pengumuman terkini seputar Kecamatan Tanjung')

@section('content')
<section class="w-full py-20">
  <div class="container px-4">
    <div class="mb-12 text-center">
      <h1 class="mb-4 text-3xl font-bold md:text-4xl">Informasi</h1>
      <p class="mx-auto max-w-2xl text-muted-foreground">
        Temukan berita dan pengumuman terkini seputar Kecamatan Tanjung
      </p>
    </div>
    
    <!-- Type Filter Buttons -->
    <div class="mb-8 flex flex-wrap justify-center gap-2">
      <a href="{{ route('frontend.blog.index') }}" 
         class="inline-flex items-center rounded-full px-4 py-2 text-sm font-medium transition-colors {{ !request('type') ? 'bg-primary text-primary-foreground' : 'bg-muted text-muted-foreground hover:bg-muted/80' }}">
        Semua
      </a>
      <a href="{{ route('frontend.blog.index', ['type' => 'Berita']) }}" 
         class="inline-flex items-center rounded-full px-4 py-2 text-sm font-medium transition-colors {{ request('type') === 'Berita' ? 'bg-blue-500 text-white' : 'bg-muted text-muted-foreground hover:bg-muted/80' }}">
        Berita
      </a>
      <a href="{{ route('frontend.blog.index', ['type' => 'Pengumuman']) }}" 
         class="inline-flex items-center rounded-full px-4 py-2 text-sm font-medium transition-colors {{ request('type') === 'Pengumuman' ? 'bg-purple-500 text-white' : 'bg-muted text-muted-foreground hover:bg-muted/80' }}">
        Pengumuman
      </a>
    </div>
    
    <!-- Search Form -->
    <div class="mb-12 max-w-2xl mx-auto">
      <form method="GET" action="{{ route('frontend.blog.index') }}" class="flex flex-col sm:flex-row gap-2">
        <div class="flex-grow">
          <input type="text" name="search" placeholder="Cari informasi..." value="{{ request('search') }}" 
              class="w-full px-4 py-2 border border-input rounded-lg focus:outline-none focus:ring-2 focus:ring-ring focus:border-input">
        </div>
        <div class="flex gap-2">
          <button type="submit" class="inline-flex h-10 items-center justify-center rounded-md bg-primary px-6 py-2 text-sm font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
            Cari
          </button>
          <a href="{{ route('frontend.blog.index') }}" class="inline-flex h-10 items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-800 ring-offset-background transition-colors hover:bg-gray-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
            Reset
          </a>
        </div>
        
        <!-- Hidden type filter to maintain context -->
        @if(request('type'))
            <input type="hidden" name="type" value="{{ request('type') }}">
        @endif
      </form>
    </div>

    <!-- Blog Posts -->
    @if($blogs->count() > 0)
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($blogs as $blog)
                <a href="{{ route('frontend.blog.show', $blog->slug) }}" 
                   class="group block rounded-xl border border-border bg-card shadow-sm transition-all hover:shadow-lg hover:shadow-primary/10 overflow-hidden">
                    
                    @if($blog->image)
                        <div class="h-48 w-full overflow-hidden">
                            <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" 
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </div>
                    @else
                        <div class="h-48 w-full flex items-center justify-center bg-muted">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted-foreground/50">
                                <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2Z"/><path d="M12 12V2h4l3 5 3-5h4v10"/>
                            </svg>
                        </div>
                    @endif

                    <div class="p-6">
                        <div class="mb-3 flex flex-wrap items-center gap-x-2 gap-y-1">
                            @if($blog->category)
                                <span class="inline-flex items-center rounded-full bg-secondary px-2.5 py-0.5 text-xs font-medium text-secondary-foreground">
                                    {{ $blog->category->name }}
                                </span>
                            @endif

                            @if($blog->type == 'Berita')
                                <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800">
                                    {{ $blog->type }}
                                </span>
                            @elseif($blog->type == 'Pengumuman')
                                <span class="inline-flex items-center rounded-full bg-purple-100 px-2.5 py-0.5 text-xs font-medium text-purple-800">
                                    {{ $blog->type }}
                                </span>
                            @endif

                            <div class="flex items-center gap-1 text-xs text-muted-foreground">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3 w-3">
                                    <path d="M8 2v4"/>
                                    <path d="M16 2v4"/>
                                    <rect width="18" height="18" x="3" y="4" rx="2"/>
                                    <path d="M3 10h18"/>
                                </svg>
                                {{ $blog->formatted_published_at }}
                            </div>
                        </div>
                        <h2 class="text-lg font-semibold mb-2 line-clamp-2 transition-colors group-hover:text-primary">
                            {{ $blog->title }}
                        </h2>
                        
                        <p class="text-muted-foreground line-clamp-3 text-sm">
                            {{ $blog->excerpt }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($blogs->hasPages())
        <div class="mt-12">
            {{ $blogs->links() }}
        </div>
        @endif
    @else
        <div class="rounded-xl border border-border bg-card p-12 text-center text-card-foreground shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mx-auto h-12 w-12 text-muted-foreground/50 mb-4">
                <path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>
            </svg>
            <h3 class="text-xl font-medium text-foreground mb-2">Tidak ada informasi ditemukan</h3>
            @if(request('type'))
                <p class="text-muted-foreground max-w-md mx-auto">Belum ada {{ strtolower(request('type')) }} yang dipublikasikan.</p>
            @else
                <p class="text-muted-foreground max-w-md mx-auto">Silakan coba kata kunci pencarian yang berbeda.</p>
            @endif
        </div>
    @endif
  </div>
</section>
@endsection