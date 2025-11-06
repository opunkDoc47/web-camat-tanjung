<nav class="sticky top-0 z-50 w-full border-b bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/80">
    <div class="container flex h-16 items-center justify-between px-4">
        
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-primary-foreground">
                    <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/>
                    <path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/>
                    <path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/>
                    <path d="M10 6h4"/>
                    <path d="M10 10h4"/>
                    <path d="M10 14h4"/>
                    <path d="M10 18h4"/>
                </svg>
            </div>
            <div class="flex flex-col">
                <span class="text-sm font-bold text-foreground">Kantor Camat Tanjung</span>
                <span class="text-xs text-muted-foreground">Lombok Utara</span>
            </div>
        </div>

        <div class="hidden items-center gap-6 md:flex">
            <a href="{{ route('frontend.home') }}" class="text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('frontend.home') ? 'text-primary' : 'text-foreground' }}">
                Beranda
            </a>
            
            <a href="{{ route('frontend.layanan.all') }}" class="text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('frontend.blog.*') ? 'text-primary' : 'text-foreground' }}">
                Layanan
            </a>
            
            <div class="relative group">
                <button class="flex items-center gap-1 text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('frontend.blog.*') ? 'text-primary' : 'text-foreground' }}">
                    Informasi
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 text-muted-foreground"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="absolute left-0 mt-2 w-48 rounded-md border bg-background p-1 shadow-lg hidden group-hover:block z-50">
                    <a href="{{ route('frontend.blog.index', ['type' => 'Berita']) }}" class="block w-full rounded-sm px-3 py-1.5 text-sm text-foreground hover:bg-muted">
                        Berita
                    </a>
                    <a href="{{ route('frontend.blog.index', ['type' => 'Pengumuman']) }}" class="block w-full rounded-sm px-3 py-1.5 text-sm text-foreground hover:bg-muted">
                        Pengumuman
                    </a>
                </div>
            </div>
            
            <a href="{{ route('frontend.document.index') }}" class="text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('frontend.document.*') ? 'text-primary' : 'text-foreground' }}">
                Unduh Peraturan
            </a>
            
            <a href="{{ route('frontend.gallery.index') }}" class="text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('frontend.gallery.*') ? 'text-primary' : 'text-foreground' }}">
                Galeri
            </a>
            
            <div class="relative group">
                <button class="flex items-center gap-1 text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('frontend.profile.*') ? 'text-primary' : 'text-foreground' }}">
                    Profile
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 text-muted-foreground"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="absolute left-0 mt-2 w-64 rounded-md border bg-background p-1 shadow-lg hidden group-hover:block z-50">
                    @php
                        // Logika blade Anda untuk mengambil profile dipertahankan
                        $profiles = \App\Models\Profile::all();
                    @endphp
                    @if($profiles->count() > 0)
                        @foreach($profiles as $profile)
                            <a href="{{ route('frontend.profile.show', $profile->slug) }}" class="block w-full rounded-sm px-3 py-1.5 text-sm text-foreground hover:bg-muted">
                                {{ $profile->title }}
                            </a>
                        @endforeach
                    @else
                        <span class="block px-3 py-1.5 text-sm text-muted-foreground">Tidak ada profil</span>
                    @endif
                </div>
            </div>

            <a href="{{ route('frontend.ajuan.check-status') }}" class="text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('frontend.ajuan.check-status') || request()->routeIs('frontend.ajuan.show-by-code') ? 'text-primary' : 'text-foreground' }}">
                Cek Status Ajuan
            </a>
        </div>

        <button class="md:hidden" id="mobile-menu-button" aria-label="Toggle mobile menu">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
                <line x1="4" y1="12" x2="20" y2="12"/>
                <line x1="4" y1="6" x2="20" y2="6"/>
                <line x1="4" y1="18" x2="20" y2="18"/>
            </svg>
        </button>
    </div>

    <div id="mobile-menu" class="hidden w-full border-t bg-background p-4 md:hidden">
        <div class="flex flex-col gap-2">
            <a href="{{ route('frontend.home') }}" class="block w-full rounded-md px-3 py-2 text-base font-medium transition-colors hover:bg-muted {{ request()->routeIs('frontend.home') ? 'bg-muted text-primary' : 'text-foreground' }}">
                Beranda
            </a>
            <a href="{{ route('frontend.layanan.all') }}" class="block w-full rounded-md px-3 py-2 text-base font-medium transition-colors hover:bg-muted {{ request()->routeIs('frontend.blog.*') ? 'bg-muted text-primary' : 'text-foreground' }}">
                Layanan
            </a>

            <span class="block w-full px-3 pt-3 pb-1 text-sm font-semibold text-muted-foreground">Informasi</span>
            <a href="{{ route('frontend.blog.index', ['type' => 'Berita']) }}" class="block w-full rounded-md px-3 py-2 pl-6 text-base font-medium text-foreground transition-colors hover:bg-muted">
                Berita
            </a>
            <a href="{{ route('frontend.blog.index', ['type' => 'Pengumuman']) }}" class="block w-full rounded-md px-3 py-2 pl-6 text-base font-medium text-foreground transition-colors hover:bg-muted">
                Pengumuman
            </a>

            <a href="{{ route('frontend.document.index') }}" class="block w-full rounded-md px-3 py-2 text-base font-medium transition-colors hover:bg-muted {{ request()->routeIs('frontend.document.*') ? 'bg-muted text-primary' : 'text-foreground' }}">
                Unduh Peraturan
            </a>
            <a href="{{ route('frontend.gallery.index') }}" class="block w-full rounded-md px-3 py-2 text-base font-medium transition-colors hover:bg-muted {{ request()->routeIs('frontend.gallery.*') ? 'bg-muted text-primary' : 'text-foreground' }}">
                Galeri
            </a>
            
            <span class="block w-full px-3 pt-3 pb-1 text-sm font-semibold text-muted-foreground">Profile</span>
            @if($profiles->count() > 0)
                @foreach($profiles as $profile)
                    <a href="{{ route('frontend.profile.show', $profile->slug) }}" class="block w-full rounded-md px-3 py-2 pl-6 text-base font-medium text-foreground transition-colors hover:bg-muted">
                        {{ $profile->title }}
                    </a>
                @endforeach
            @else
                <span class="block px-3 py-2 pl-6 text-sm text-muted-foreground">Tidak ada profil</span>
            @endif

            <a href="{{ route('frontend.ajuan.check-status') }}" class="block w-full rounded-md px-3 py-2 text-base font-medium transition-colors hover:bg-muted {{ request()->routeIs('frontend.ajuan.check-status') || request()->routeIs('frontend.ajuan.show-by-code') ? 'bg-muted text-primary' : 'text-foreground' }}">
                Cek Status Ajuan
            </a>
        </div>
    </div>
</nav>