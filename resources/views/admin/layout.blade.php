<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="bg-gray-800 text-white w-64 py-4 px-2 hidden md:block">
            <div class="mb-6 px-4">
                <h1 class="text-xl font-bold">Admin Dashboard</h1>
            </div>
            <nav>
                <a href="{{ route('admin.dashboard') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-home mr-2"></i>Dashboard
                </a>
                <!-- Management Layanan -->
                <div class="py-2.5 px-4 text-gray-300 font-medium">Management Layanan</div>
                
                <a href="{{ route('admin.kategori-layanan.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('admin.kategori-layanan.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-tags mr-2 ml-4"></i>Bidang/Seksi
                </a>
                <a href="{{ route('admin.form-layanan.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('admin.form-layanan.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-file-alt mr-2 ml-4"></i>Layanan
                </a>
                <a href="{{ route('admin.ajuan-masyarakat.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('admin.ajuan-masyarakat.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-inbox mr-2 ml-4"></i>Ajuan Masyarakat
                </a>
                
                <!-- Management Berita -->
                <div class="py-2.5 px-4 text-gray-300 font-medium">Management Berita</div>
                <a href="{{ route('admin.category.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('admin.category.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-tags mr-2 ml-4"></i>Blog Categories
                </a>
                <a href="{{ route('admin.blog.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('admin.blog.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-newspaper mr-2 ml-4"></i>Blog/News
                </a>
                
                <!-- Media Management -->
                <div class="py-2.5 px-4 text-gray-300 font-medium">Media Management</div>
                <a href="{{ route('admin.document.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('admin.document.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-file-alt mr-2 ml-4"></i>Documents
                </a>
                <a href="{{ route('admin.gallery.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('admin.gallery.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-images mr-2 ml-4"></i>Gallery
                </a>
                
                <!-- Profile Management -->
                <div class="py-2.5 px-4 text-gray-300 font-medium">Profile Management</div>
                <a href="{{ route('admin.profile.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 {{ request()->routeIs('admin.profile.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-user-circle mr-2 ml-4"></i>Profiles
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow">
                <div class="flex items-center justify-between p-4">
                    <div class="flex items-center">
                        <button id="sidebarToggle" class="md:hidden text-gray-500 focus:outline-none">
                            <i class="fas fa-bars"></i>
                        </button>
                        <h1 class="ml-4 text-xl font-semibold text-gray-700">@yield('header', 'Dashboard')</h1>
                    </div>
                    <div class="flex items-center">
                        <div class="relative">
                            <button class="flex items-center text-gray-600 focus:outline-none">
                                <i class="fas fa-user-circle text-2xl"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-4 bg-gray-100">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong class="font-bold">Success!</strong>
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong class="font-bold">Error!</strong>
                        <span class="block sm:inline">{{ session('error') }}</span>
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
    </script>
</body>
</html>