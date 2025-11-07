<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Custom styles for better dashboard appearance -->
    <style>
        :root {
            --primary-color: #16a34a;
            --primary-light: #dcfce7;
            --secondary-color: #059669;
            --sidebar-bg: #1e293b;
            --sidebar-hover: #334155;
            --header-bg: #ffffff;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        body {
            background-color: #f1f5f9;
            font-family: 'Figtree', sans-serif;
        }
        
        .sidebar {
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #0f172a 100%);
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            /* Make sidebar scrollable */
            overflow-y: auto;
            height: 100vh;
            position: sticky;
            top: 0;
        }
        
        /* Custom scrollbar for sidebar */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }
        
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .sidebar-item:hover {
            background-color: var(--sidebar-hover);
        }
        
        .sidebar-item.active {
            background-color: var(--sidebar-hover);
            border-left: 4px solid var(--primary-color);
        }
        
        .header {
            background-color: var(--header-bg);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .content-area {
            background-color: #f1f5f9;
        }
        
        .stat-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--card-shadow);
        }
        
        .menu-section {
            color: #94a3b8;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .new-badge {
            background-color: #ef4444;
            color: white;
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 10px;
            margin-left: 8px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar text-white w-64 py-6 px-4 hidden md:block">
            <div class="mb-8 px-2">
                <div class="flex items-center space-x-3">
                    <div class="bg-primary rounded-lg p-2">
                        <i class="fas fa-building text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold">Kantor Camat</h1>
                        <p class="text-xs text-gray-400">Admin Dashboard</p>
                    </div>
                </div>
            </div>
            <nav class="space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-item flex items-center py-3 px-4 rounded-lg transition duration-200 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home mr-3"></i>
                    <span>Dashboard</span>
                </a>
                
                <!-- Management Layanan -->
                <div class="menu-section px-4 py-3">Layanan</div>
                
                <a href="{{ route('admin.kategori-layanan.index') }}" class="sidebar-item flex items-center py-3 px-4 rounded-lg transition duration-200 {{ request()->routeIs('admin.kategori-layanan.*') ? 'active' : '' }}">
                    <i class="fas fa-tags mr-3 ml-4"></i>
                    <span>Bidang/Seksi</span>
                </a>
                <a href="{{ route('admin.form-layanan.index') }}" class="sidebar-item flex items-center py-3 px-4 rounded-lg transition duration-200 {{ request()->routeIs('admin.form-layanan.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt mr-3 ml-4"></i>
                    <span>Layanan</span>
                </a>
                <a href="{{ route('admin.ajuan-masyarakat.index') }}" class="sidebar-item flex items-center py-3 px-4 rounded-lg transition duration-200 {{ request()->routeIs('admin.ajuan-masyarakat.*') ? 'active' : '' }}">
                    <i class="fas fa-inbox mr-3 ml-4"></i>
                    <span>Ajuan Masyarakat</span>
                    @if(isset($newAjuanCount) && $newAjuanCount > 0)
                        <span class="new-badge">{{ $newAjuanCount }}</span>
                    @endif
                </a>
                
                <!-- Management Berita -->
                <div class="menu-section px-4 py-3">Berita & Informasi</div>
                <a href="{{ route('admin.category.index') }}" class="sidebar-item flex items-center py-3 px-4 rounded-lg transition duration-200 {{ request()->routeIs('admin.category.*') ? 'active' : '' }}">
                    <i class="fas fa-tags mr-3 ml-4"></i>
                    <span>Kategori Berita</span>
                </a>
                <a href="{{ route('admin.blog.index') }}" class="sidebar-item flex items-center py-3 px-4 rounded-lg transition duration-200 {{ request()->routeIs('admin.blog.*') ? 'active' : '' }}">
                    <i class="fas fa-newspaper mr-3 ml-4"></i>
                    <span>Blog/News</span>
                </a>
                
                <!-- Media Management -->
                <div class="menu-section px-4 py-3">Media</div>
                <a href="{{ route('admin.document.index') }}" class="sidebar-item flex items-center py-3 px-4 rounded-lg transition duration-200 {{ request()->routeIs('admin.document.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt mr-3 ml-4"></i>
                    <span>Dokumen</span>
                </a>
                <a href="{{ route('admin.gallery.index') }}" class="sidebar-item flex items-center py-3 px-4 rounded-lg transition duration-200 {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
                    <i class="fas fa-images mr-3 ml-4"></i>
                    <span>Galeri</span>
                </a>
                
                <!-- Profile Management -->
                <div class="menu-section px-4 py-3">Profil</div>
                <a href="{{ route('admin.profile.index') }}" class="sidebar-item flex items-center py-3 px-4 rounded-lg transition duration-200 {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                    <i class="fas fa-user-circle mr-3 ml-4"></i>
                    <span>Profil</span>
                </a>
                <a href="{{ route('admin.company-profile.index') }}" class="sidebar-item flex items-center py-3 px-4 rounded-lg transition duration-200 {{ request()->routeIs('admin.company-profile.*') ? 'active' : '' }}">
                    <i class="fas fa-building mr-3 ml-4"></i>
                    <span>Profil Instansi</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="header">
                <div class="flex items-center justify-between p-4">
                    <div class="flex items-center">
                        <button id="sidebarToggle" class="md:hidden text-gray-500 focus:outline-none mr-4">
                            <i class="fas fa-bars text-lg"></i>
                        </button>
                        <h1 class="text-xl font-semibold text-gray-800">@yield('header', 'Dashboard')</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <div class="flex items-center space-x-2 text-gray-600">
                                <div class="h-8 w-8 rounded-full bg-primary-light flex items-center justify-center">
                                    <i class="fas fa-user text-primary"></i>
                                </div>
                                <span class="hidden md:inline text-sm font-medium">
                                    {{ Auth::user()->name ?? 'Admin' }}
                                </span>
                            </div>
                        </div>
                        <div class="relative">
                            <button id="userDropdownButton" class="flex items-center text-gray-600 hover:text-primary focus:outline-none text-sm">
                                <i class="fas fa-cog mr-1"></i> 
                                <span class="hidden md:inline">Pengaturan</span>
                                <i class="fas fa-chevron-down ml-1 text-xs"></i>
                            </button>
                            <div id="userDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 hidden z-50">
                                <a href="{{ route('admin.change-password') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-key mr-2"></i> Ganti Password
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="content-area flex-1 overflow-y-auto p-4 md:p-6">
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <strong class="font-bold">Berhasil!</strong>
                        </div>
                        <span class="block sm:inline mt-1">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <strong class="font-bold">Error!</strong>
                        </div>
                        <span class="block sm:inline mt-1">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('hidden');
        });
        
        // Dropdown toggle
        document.getElementById('userDropdownButton').addEventListener('click', function() {
            document.getElementById('userDropdown').classList.toggle('hidden');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const dropdownButton = document.getElementById('userDropdownButton');
            const dropdown = document.getElementById('userDropdown');
            
            if (dropdownButton && dropdown && !dropdownButton.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
</body>
</html>