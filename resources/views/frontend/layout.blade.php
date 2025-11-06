<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kantor Camat Tanjung')</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="@yield('meta_description', 'Kantor Camat Tanjung - Portal resmi Kecamatan Tanjung untuk pelayanan publik dan informasi terkini')">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Kantor Camat Tanjung')">
    <meta property="og:description" content="@yield('meta_description', 'Kantor Camat Tanjung - Portal resmi Kecamatan Tanjung untuk pelayanan publik dan informasi terkini')">
    @hasSection('meta_image')
    <meta property="og:image" content="@yield('meta_image')">
    @else
    <meta property="og:image" content="{{ asset('favicon.ico') }}">
    @endif
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'Kantor Camat Tanjung')">
    <meta property="twitter:description" content="@yield('meta_description', 'Kantor Camat Tanjung - Portal resmi Kecamatan Tanjung untuk pelayanan publik dan informasi terkini')">
    @hasSection('meta_image')
    <meta property="twitter:image" content="@yield('meta_image')">
    @else
    <meta property="twitter:image" content="{{ asset('favicon.ico') }}">
    @endif
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .dropdown:hover .dropdown-menu {
            display: block;
        }
        .mobile-menu-active {
            display: block !important;
        }
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: #fff;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .active::after {
            width: 100% !important;
        }
        
        /* Custom utilities for blog cards */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        /* Pagination styles */
        .pagination {
            display: flex;
            justify-content: center;
            padding: 1rem 0;
        }
        
        .pagination a, .pagination span {
            padding: 0.5rem 0.75rem;
            margin: 0 0.25rem;
            border-radius: 0.5rem;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .pagination a {
            background-color: #f3f4f6;
            color: #4b5563;
            border: 1px solid #e5e7eb;
        }
        
        .pagination a:hover {
            background-color: #e5e7eb;
            color: #166534;
        }
        
        .pagination .active {
            background-color: #16a34a;
            color: white;
            border-color: #16a34a;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-3">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center mb-4 md:mb-0">
                    <div class="bg-green-600 text-white rounded-lg p-2 mr-3">
                        <i class="fas fa-landmark text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">KANTOR CAMAT TANJUNG</h1>
                        <p class="text-xs text-gray-600">Kabupaten Tabalong</p>
                    </div>
                </div>
                <div class="text-center md:text-right hidden md:block">
                    <p class="text-sm text-gray-600">
                        <i class="fas fa-map-marker-alt mr-1"></i>Jl. Jend. S. Parman No. 1 Tanjung
                    </p>
                    <p class="text-sm text-gray-600">
                        <i class="fas fa-phone mr-1"></i>(0514) 123456 | 
                        <i class="fas fa-envelope mr-1 ml-2"></i>camattanjung@tabalong.go.id
                    </p>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-green-700 to-green-800 text-white sticky top-0 z-50 shadow-md">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="w-full md:w-auto flex justify-between items-center py-3">
                    <div class="md:hidden">
                        <button id="mobile-menu-button" class="text-white p-2 rounded-md hover:bg-green-600 transition">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>
                </div>
                
                <div id="mobile-menu" class="hidden md:flex flex-col md:flex-row w-full md:w-auto py-2 md:py-0">
                    <a href="{{ route('frontend.home') }}" class="px-4 py-3 hover:bg-green-600 transition nav-link {{ request()->routeIs('frontend.home') ? 'active' : '' }}">Beranda</a>
                    
                    <!-- Blog Link -->
                    <a href="{{ route('frontend.layanan.all') }}" class="px-4 py-3 hover:bg-green-600 transition nav-link {{ request()->routeIs('frontend.blog.*') ? 'active' : '' }}">
                        Layanan
                    </a>
                    
                    <!-- Information Dropdown -->
                    <div class="relative group">
                        <button class="px-4 py-3 hover:bg-green-600 transition nav-link flex items-center gap-1">
                            Informasi
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div class="absolute left-0 mt-1 w-48 bg-white rounded-lg shadow-lg py-2 hidden group-hover:block z-50">
                            <a href="{{ route('frontend.blog.index', ['type' => 'Berita']) }}" 
                               class="block px-4 py-2 text-gray-800 hover:bg-green-100 transition">
                                Berita
                            </a>
                            <a href="{{ route('frontend.blog.index', ['type' => 'Pengumuman']) }}" 
                               class="block px-4 py-2 text-gray-800 hover:bg-green-100 transition">
                                Pengumuman
                            </a>
                        </div>
                    </div>
                    
                    <!-- Document Link -->
                    <a href="{{ route('frontend.document.index') }}" class="px-4 py-3 hover:bg-green-600 transition nav-link {{ request()->routeIs('frontend.document.*') ? 'active' : '' }}">
                        Unduh Peraturan
                    </a>
                    
                    <!-- Gallery Link -->
                    <a href="{{ route('frontend.gallery.index') }}" class="px-4 py-3 hover:bg-green-600 transition nav-link {{ request()->routeIs('frontend.gallery.*') ? 'active' : '' }}">
                        Galeri
                    </a>
                    
                    <!-- Profile Dropdown -->
                    <div class="relative group">
                        <button class="px-4 py-3 hover:bg-green-600 transition nav-link flex items-center gap-1">
                            Profile
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div class="absolute left-0 mt-1 w-64 bg-white rounded-lg shadow-lg py-2 hidden group-hover:block z-50">
                            @php
                                $profiles = \App\Models\Profile::all();
                            @endphp
                            @if($profiles->count() > 0)
                                @foreach($profiles as $profile)
                                    <a href="{{ route('frontend.profile.show', $profile->slug) }}" 
                                       class="block px-4 py-2 text-gray-800 hover:bg-green-100 transition">
                                        {{ $profile->title }}
                                    </a>
                                @endforeach
                            @else
                                <span class="block px-4 py-2 text-gray-500">Tidak ada profil</span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Check Status Link -->
                    <a href="{{ route('frontend.ajuan.check-status') }}" class="px-4 py-3 hover:bg-green-600 transition nav-link {{ request()->routeIs('frontend.ajuan.check-status') || request()->routeIs('frontend.ajuan.show-by-code') ? 'active' : '' }}">
                        Cek Status Ajuan
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Success Notification -->
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Berhasil! </strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
        @endif

        <!-- Error Notification -->
        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Error! </strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-10 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <div class="flex items-center mb-4">
                        <div class="bg-white text-green-600 rounded-lg p-2 mr-3">
                            <i class="fas fa-landmark text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold">KANTOR CAMAT TANJUNG</h3>
                    </div>
                    <p class="text-gray-300 mb-4">
                        Melayani masyarakat dengan profesional dan ramah. 
                        Menjadi kecamatan yang maju dan sejahtera.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="bg-green-600 hover:bg-green-700 p-2 rounded-full transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="bg-green-400 hover:bg-green-500 p-2 rounded-full transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="bg-red-600 hover:bg-red-700 p-2 rounded-full transition">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" class="bg-green-500 hover:bg-green-600 p-2 rounded-full transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4">Kontak Kami</h3>
                    <ul class="text-gray-300 space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-3"></i>
                            <span>Jl. Jend. S. Parman No. 1 Tanjung, Kabupaten Tabalong</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone mr-3"></i>
                            <span>(0514) 123456</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-3"></i>
                            <span>camattanjung@tabalong.go.id</span>
                        </li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4">Jam Pelayanan</h3>
                    <ul class="text-gray-300 space-y-3">
                        <li class="flex items-center">
                            <i class="fas fa-clock mr-3"></i>
                            <span>Senin - Jumat: 08:00 - 16:00 WITA</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-clock mr-3"></i>
                            <span>Sabtu: 08:00 - 12:00 WITA</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-times-circle mr-3"></i>
                            <span>Minggu: Libur</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Kantor Camat Tanjung. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('mobile-menu-active');
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('mobile-menu');
            const button = document.getElementById('mobile-menu-button');
            
            if (!button.contains(event.target) && !menu.contains(event.target)) {
                menu.classList.remove('mobile-menu-active');
            }
        });
    </script>
</body>
</html>