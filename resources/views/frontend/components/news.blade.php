<section id="berita" class="w-full py-20 ">
    <div class="container px-4">
        <div class="mb-12 text-center">
            <h2 class="mb-4 text-3xl font-bold md:text-4xl">Berita & Pengumuman</h2>
            <p class="mx-auto max-w-2xl text-muted-foreground">
                Informasi terkini dan pengumuman penting dari Kecamatan Tanjung
            </p>
        </div>

        @if(isset($recentBlogs) && $recentBlogs->count() > 0)
            
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                
                @foreach($recentBlogs as $blog)
                    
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
                            
                            <div class="mb-3 flex flex-wrap items-center gap-x-2 gap-y-1"> {{-- Menggunakan flex-wrap dan gap --}}
                                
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
                            <h3 class="text-xl font-semibold mb-2 line-clamp-2 transition-colors group-hover:text-primary">
                                {{ $blog->title }}
                            </h3>
                            
                            <p class="text-muted-foreground line-clamp-3">
                                {{ $blog->excerpt }}
                            </p>
                        </div>
                    </a>
                @endforeach

            </div>
        @else
            <div class="rounded-xl border border-border bg-card p-12 text-center text-card-foreground shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mx-auto h-12 w-12 text-muted-foreground/50 mb-4">
                    <path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>
                </svg>
                <h3 class="text-xl font-medium text-foreground mb-2">Belum ada berita</h3>
                <p class="text-muted-foreground max-w-md mx-auto">
                    Belum ada berita atau pengumuman yang dipublikasikan saat ini.
                </p>
            </div>
        @endif
        
    </div>
</section>