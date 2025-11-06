@extends('admin.layout')

@section('title', 'Dashboard')

@section('header', 'Dashboard')

@section('content')
<!-- Welcome Section -->
<div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 mb-4">
    <h2 class="text-xl font-semibold text-gray-800 mb-4">Selamat Datang di Admin Dashboard</h2>
    <p class="text-gray-600 mb-4">
        Gunakan menu di sidebar untuk mengelola semua konten dan layanan. Dashboard ini menampilkan ringkasan aktivitas terkini 
        dan statistik penting untuk membantu Anda memantau kinerja sistem.
    </p>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
        <div class="bg-blue-50 rounded-lg p-4">
            <div class="flex items-start">
                <i class="fas fa-file-alt text-blue-600 mt-1 mr-3"></i>
                <div>
                    <h3 class="font-medium text-gray-800">Kelola Layanan</h3>
                    <p class="text-sm text-gray-600 mt-1">Atur bidang, seksi, dan formulir layanan publik</p>
                </div>
            </div>
        </div>
        <div class="bg-green-50 rounded-lg p-4">
            <div class="flex items-start">
                <i class="fas fa-newspaper text-green-600 mt-1 mr-3"></i>
                <div>
                    <h3 class="font-medium text-gray-800">Berita & Informasi</h3>
                    <p class="text-sm text-gray-600 mt-1">Publikasikan berita dan pengumuman terkini</p>
                </div>
            </div>
        </div>
        <div class="bg-amber-50 rounded-lg p-4">
            <div class="flex items-start">
                <i class="fas fa-inbox text-amber-600 mt-1 mr-3"></i>
                <div>
                    <h3 class="font-medium text-gray-800">Ajuan Masyarakat</h3>
                    <p class="text-sm text-gray-600 mt-1">Pantau dan proses pengajuan masyarakat</p>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <!-- Kategori Layanan Card -->
    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-blue-50 text-blue-600 mr-4">
                <i class="fas fa-tags fa-lg"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Bidang/Seksi</p>
                <h2 class="text-2xl font-bold text-gray-800">{{ $kategoriCount }}</h2>
            </div>
        </div>
        <div class="mt-4">
            <div class="flex items-center text-sm text-gray-500">
                <i class="fas fa-info-circle mr-1"></i>
                <span>Jumlah bidang/seksi</span>
            </div>
        </div>
    </div>

    <!-- Form Layanan Card -->
    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-green-50 text-green-600 mr-4">
                <i class="fas fa-file-alt fa-lg"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Layanan</p>
                <h2 class="text-2xl font-bold text-gray-800">{{ $formCount }}</h2>
            </div>
        </div>
        <div class="mt-4">
            <div class="flex items-center text-sm text-gray-500">
                <i class="fas fa-info-circle mr-1"></i>
                <span>Total layanan tersedia</span>
            </div>
        </div>
    </div>
    
    <!-- Blog/News Card -->
    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-purple-50 text-purple-600 mr-4">
                <i class="fas fa-newspaper fa-lg"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Blog/News</p>
                <h2 class="text-2xl font-bold text-gray-800">{{ $blogCount }}</h2>
            </div>
        </div>
        <div class="mt-4">
            <div class="flex items-center text-sm text-gray-500">
                <i class="fas fa-info-circle mr-1"></i>
                <span>Artikel dan berita</span>
            </div>
        </div>
    </div>
    
    <!-- Ajuan Masyarakat Card -->
    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-amber-50 text-amber-600 mr-4">
                <i class="fas fa-inbox fa-lg"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Ajuan Masyarakat</p>
                <h2 class="text-2xl font-bold text-gray-800">{{ $ajuanCount }}</h2>
            </div>
        </div>
        <div class="mt-4">
            <div class="flex items-center text-sm text-gray-500">
                <i class="fas fa-info-circle mr-1"></i>
                <span>Pengajuan masyarakat</span>
            </div>
        </div>
    </div>
</div>

<!-- Additional Stats Row -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <!-- Documents Card -->
    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-cyan-50 text-cyan-600 mr-4">
                <i class="fas fa-file-pdf fa-lg"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Dokumen</p>
                <h2 class="text-2xl font-bold text-gray-800">{{ $documentCount }}</h2>
            </div>
        </div>
    </div>
    
    <!-- Gallery Card -->
    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-pink-50 text-pink-600 mr-4">
                <i class="fas fa-images fa-lg"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Galeri</p>
                <h2 class="text-2xl font-bold text-gray-800">{{ $galleryCount }}</h2>
            </div>
        </div>
    </div>
    
    <!-- Users Card -->
    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-indigo-50 text-indigo-600 mr-4">
                <i class="fas fa-users fa-lg"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Admin Users</p>
                <h2 class="text-2xl font-bold text-gray-800">{{ $userCount }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Recent Ajuan Table -->
<div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 mb-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-gray-800">Ajuan Masyarakat Terbaru</h2>
        <a href="{{ route('admin.ajuan-masyarakat.index') }}" class="text-primary hover:text-primary-dark text-sm font-medium">
            Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    
    @if($recentAjuan->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Layanan</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($recentAjuan as $ajuan)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $ajuan->code }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $ajuan->formLayanan->nama_layanan ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $ajuan->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $ajuan->status_badge_class }}">
                                    {{ $ajuan->status_label }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-8">
            <i class="fas fa-inbox text-gray-300 text-4xl mb-3"></i>
            <p class="text-gray-500">Belum ada ajuan masyarakat</p>
        </div>
    @endif
</div>


@endsection