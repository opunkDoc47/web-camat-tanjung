<nav class="sticky top-0 z-50 w-full border-b bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/80">
    <div class="container flex h-16 items-center justify-between px-4">
        
        <div class="flex items-center gap-3">
            @if($companyProfile && $companyProfile->nama_company)
            <a href="{{ route('frontend.home') }}">
                <img src="{{ asset('storage/' . $companyProfile->logo) }}" alt="{{ $companyProfile->nama_company }}" class="h-9 w-10 " />
            </a>
            @else
             <a href="{{ route('frontend.home') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-primary-foreground">
                    <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/>
                    <path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/>
                    <path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/>
                    <path d="M10 6h4"/>
                    <path d="M10 10h4"/>
                    <path d="M10 14h4"/>
                    <path d="M10 18h4"/>
                </svg>
             </a>
            @endif
            {{-- <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary"> --}}
            {{-- </div> --}}
            <div class="flex flex-col">
                @if($companyProfile && $companyProfile->nama_company)
                    <span class="text-sm font-bold text-foreground">{{ $companyProfile->nama_company }}</span>
                    @if($companyProfile->kabupaten_provinsi)
                        <span class="text-xs text-muted-foreground">{{ $companyProfile->kabupaten_provinsi }}</span>
                    @endif
                @else
                    <span class="text-sm font-bold text-foreground">Kantor Camat Tanjung</span>
                    <span class="text-xs text-muted-foreground">Lombok Utara</span>
                @endif
            </div>
        </div>

        <div class="hidden items-center gap-6 md:flex ml-auto">
            <a href="{{ route('frontend.home') }}" class="text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('frontend.home') ? 'text-primary' : 'text-foreground' }}">
                Beranda
            </a>
            
            <a href="{{ route('frontend.layanan.all') }}" class="text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('frontend.layanan.*') ? 'text-primary' : 'text-foreground' }}">
                Layanan
            </a>
            
            <div class="relative group dropdown-container">
                <button class="flex items-center gap-1 text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('frontend.blog.*') ? 'text-primary' : 'text-foreground' }} dropdown-toggle">
                    Informasi
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 text-muted-foreground"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="absolute left-0 mt-2 w-48 rounded-md border bg-background p-1 shadow-lg hidden group-hover:block z-50 dropdown-menu">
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
            
            <div class="relative group dropdown-container">
                <button class="flex items-center gap-1 text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('frontend.profile.*') ? 'text-primary' : 'text-foreground' }} dropdown-toggle">
                    Profile
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 text-muted-foreground"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div class="absolute left-0 mt-2 w-64 rounded-md border bg-background p-1 shadow-lg hidden group-hover:block z-50 dropdown-menu">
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
            
            <!-- Dark mode toggle button -->
            <button id="dark-mode-toggle" class="p-2 rounded-full bg-muted text-foreground hover:bg-muted/80 transition-colors" aria-label="Toggle dark mode">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="hidden dark-mode-icon dark:block">
                    <circle cx="12" cy="12" r="5"/>
                    <line x1="12" y1="1" x2="12" y2="3"/>
                    <line x1="12" y1="21" x2="12" y2="23"/>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                    <line x1="1" y1="12" x2="3" y2="12"/>
                    <line x1="21" y1="12" x2="23" y2="12"/>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dark-mode-icon light:block dark:hidden">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                </svg>
            </button>
        </div>

        <div class="flex items-center gap-2">
            <!-- Dark mode toggle for mobile -->
            <button id="dark-mode-toggle-mobile" class="p-2 rounded-full bg-muted text-foreground hover:bg-muted/80 transition-colors md:hidden" aria-label="Toggle dark mode">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="hidden dark-mode-icon dark:block">
                    <circle cx="12" cy="12" r="5"/>
                    <line x1="12" y1="1" x2="12" y2="3"/>
                    <line x1="12" y1="21" x2="12" y2="23"/>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                    <line x1="1" y1="12" x2="3" y2="12"/>
                    <line x1="21" y1="12" x2="23" y2="12"/>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dark-mode-icon light:block dark:hidden">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                </svg>
            </button>
            
            <button class="md:hidden" id="mobile-menu-button" aria-label="Toggle mobile menu">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
                    <line x1="4" y1="12" x2="20" y2="12"/>
                    <line x1="4" y1="6" x2="20" y2="6"/>
                    <line x1="4" y1="18" x2="20" y2="18"/>
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden w-full border-t bg-background p-4 md:hidden">
        <div class="flex flex-col gap-2">
            <a href="{{ route('frontend.home') }}" class="block w-full rounded-md px-3 py-2 text-base font-medium transition-colors hover:bg-muted {{ request()->routeIs('frontend.home') ? 'bg-muted text-primary' : 'text-foreground' }}">
                Beranda
            </a>
            <a href="{{ route('frontend.layanan.all') }}" class="block w-full rounded-md px-3 py-2 text-base font-medium transition-colors hover:bg-muted {{ request()->routeIs('frontend.layanan.*') ? 'bg-muted text-primary' : 'text-foreground' }}">
                Layanan
            </a>

            <!-- Informasi section with plus button for mobile -->
            <div class="w-full">
                <button class="mobile-dropdown-toggle flex w-full items-center justify-between rounded-md px-3 py-2 text-base font-medium transition-colors hover:bg-muted">
                    <span>Informasi</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mobile-dropdown-icon h-5 w-5 transition-transform duration-200">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                </button>
                <div class="mobile-dropdown-menu hidden pl-4 pt-1">
                    <a href="{{ route('frontend.blog.index', ['type' => 'Berita']) }}" class="block w-full rounded-md px-3 py-2 text-base font-medium text-foreground transition-colors hover:bg-muted {{ request()->input('type') === 'Berita' ? 'bg-muted text-primary' : '' }}">
                        Berita
                    </a>
                    <a href="{{ route('frontend.blog.index', ['type' => 'Pengumuman']) }}" class="block w-full rounded-md px-3 py-2 text-base font-medium text-foreground transition-colors hover:bg-muted {{ request()->input('type') === 'Pengumuman' ? 'bg-muted text-primary' : '' }}">
                        Pengumuman
                    </a>
                </div>
            </div>

            <a href="{{ route('frontend.document.index') }}" class="block w-full rounded-md px-3 py-2 text-base font-medium transition-colors hover:bg-muted {{ request()->routeIs('frontend.document.*') ? 'bg-muted text-primary' : 'text-foreground' }}">
                Unduh Peraturan
            </a>
            <a href="{{ route('frontend.gallery.index') }}" class="block w-full rounded-md px-3 py-2 text-base font-medium transition-colors hover:bg-muted {{ request()->routeIs('frontend.gallery.*') ? 'bg-muted text-primary' : 'text-foreground' }}">
                Galeri
            </a>
            
            <!-- Profile section with plus button for mobile -->
            <div class="w-full">
                <button class="mobile-dropdown-toggle flex w-full items-center justify-between rounded-md px-3 py-2 text-base font-medium transition-colors hover:bg-muted">
                    <span>Profile</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mobile-dropdown-icon h-5 w-5 transition-transform duration-200">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                </button>
                <div class="mobile-dropdown-menu hidden pl-4 pt-1">
                    @if($profiles->count() > 0)
                        @foreach($profiles as $profile)
                            <a href="{{ route('frontend.profile.show', $profile->slug) }}" class="block w-full rounded-md px-3 py-2 text-base font-medium text-foreground transition-colors hover:bg-muted">
                                {{ $profile->title }}
                            </a>
                        @endforeach
                    @else
                        <span class="block px-3 py-2 text-sm text-muted-foreground">Tidak ada profil</span>
                    @endif
                </div>
            </div>

            <a href="{{ route('frontend.ajuan.check-status') }}" class="block w-full rounded-md px-3 py-2 text-base font-medium transition-colors hover:bg-muted {{ request()->routeIs('frontend.ajuan.check-status') || request()->routeIs('frontend.ajuan.show-by-code') ? 'bg-muted text-primary' : 'text-foreground' }}">
                Cek Status Ajuan
            </a>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }
    
    // Dark mode toggle
    const darkModeToggle = document.getElementById('dark-mode-toggle');
    const darkModeToggleMobile = document.getElementById('dark-mode-toggle-mobile');
    
    // Check for saved theme preference or respect OS preference
    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const initialTheme = savedTheme || (prefersDark ? 'dark' : 'light');
    
    // Apply initial theme
    if (initialTheme === 'dark') {
        document.documentElement.classList.add('dark');
    }
    
    // Toggle dark mode function
    function toggleDarkMode() {
        document.documentElement.classList.toggle('dark');
        const isDark = document.documentElement.classList.contains('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    }
    
    // Add event listeners to both toggle buttons
    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', toggleDarkMode);
    }
    
    if (darkModeToggleMobile) {
        darkModeToggleMobile.addEventListener('click', toggleDarkMode);
    }
    
    // Mobile dropdown toggle
    const mobileDropdownToggles = document.querySelectorAll('.mobile-dropdown-toggle');
    
    mobileDropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const menu = this.nextElementSibling;
            const icon = this.querySelector('.mobile-dropdown-icon');
            
            // Toggle menu visibility
            menu.classList.toggle('hidden');
            
            // Rotate icon
            if (menu.classList.contains('hidden')) {
                icon.style.transform = 'rotate(0deg)';
            } else {
                icon.style.transform = 'rotate(45deg)';
            }
        });
    });
    
    // Desktop dropdown menu fixes (only for desktop view)
    const dropdownContainers = document.querySelectorAll('.dropdown-container');
    
    dropdownContainers.forEach(container => {
        const toggle = container.querySelector('.dropdown-toggle');
        const menu = container.querySelector('.dropdown-menu');
        
        if (toggle && menu) {
            let timeoutId;
            
            // Show dropdown on hover (desktop only)
            container.addEventListener('mouseenter', function() {
                // Only apply to desktop view
                if (window.innerWidth >= 768) {
                    clearTimeout(timeoutId);
                    menu.classList.remove('hidden');
                }
            });
            
            // Hide dropdown with delay (desktop only)
            container.addEventListener('mouseleave', function() {
                // Only apply to desktop view
                if (window.innerWidth >= 768) {
                    timeoutId = setTimeout(() => {
                        menu.classList.add('hidden');
                    }, 300); // 300ms delay before hiding
                }
            });
            
            // Keep dropdown visible when mouse is over the menu (desktop only)
            menu.addEventListener('mouseenter', function() {
                // Only apply to desktop view
                if (window.innerWidth >= 768) {
                    clearTimeout(timeoutId);
                }
            });
            
            // Hide dropdown when mouse leaves the menu (desktop only)
            menu.addEventListener('mouseleave', function() {
                // Only apply to desktop view
                if (window.innerWidth >= 768) {
                    timeoutId = setTimeout(() => {
                        menu.classList.add('hidden');
                    }, 300);
                }
            });
        }
    });
});
</script>