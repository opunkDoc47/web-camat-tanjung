@extends('frontend.layouts.app')

@section('title', 'Semua Layanan - Kantor Camat Tanjung')
@section('meta_description', 'Daftar semua layanan yang tersedia di Kantor Camat Tanjung - Portal resmi Kecamatan Tanjung untuk pelayanan publik')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-green-800 mb-2">Semua Layanan Tersedia</h1>
        <p class="text-gray-600">
            Berikut adalah daftar semua layanan yang tersedia di Kantor Camat Tanjung
        </p>
    </div>

    <!-- Search Form -->
    <div class="mb-6">
        <form id="search-form" class="flex flex-col sm:flex-row gap-2">
            <div class="flex-grow">
                <input type="text" name="search" id="search-input" value="{{ request('search') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       placeholder="Cari layanan...">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-search mr-2"></i> Cari
                </button>
                <button type="button" id="reset-search" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300" style="display: none;">
                    <i class="fas fa-times mr-2"></i> Reset
                </button>
            </div>
        </form>
    </div>

    <!-- Services Container -->
    <div id="services-container">
        @include('frontend.partials.services-list', ['formLayanans' => $formLayanans])
    </div>
</div>

<div class="bg-green-50 rounded-lg p-6">
    <h2 class="text-xl font-bold text-green-800 mb-4">Petunjuk Penggunaan Layanan</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="flex items-start">
            <div class="bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 flex-shrink-0">
                1
            </div>
            <p class="text-gray-700">
                Pilih layanan yang ingin Anda akses dari daftar di atas
            </p>
        </div>
        <div class="flex items-start">
            <div class="bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 flex-shrink-0">
                2
            </div>
            <p class="text-gray-700">
                Klik tombol "Ajukan Permohonan" untuk melihat informasi lengkap layanan
            </p>
        </div>
        <div class="flex items-start">
            <div class="bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center mr-3 flex-shrink-0">
                3
            </div>
            <p class="text-gray-700">
                Ikuti petunjuk pengisian formulir dan persyaratan yang diperlukan
            </p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('search-form');
    const searchInput = document.getElementById('search-input');
    const resetButton = document.getElementById('reset-search');
    const servicesContainer = document.getElementById('services-container');
    
    // Show reset button if there's a search term
    if (searchInput.value.trim() !== '') {
        resetButton.style.display = 'block';
    }
    
    // Handle form submission
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        performSearch();
    });
    
    // Handle reset button
    resetButton.addEventListener('click', function() {
        searchInput.value = '';
        resetButton.style.display = 'none';
        performSearch();
    });
    
    // Handle input changes
    searchInput.addEventListener('input', function() {
        if (searchInput.value.trim() !== '') {
            resetButton.style.display = 'block';
        } else {
            resetButton.style.display = 'none';
        }
    });
    
    // Perform search function
    function performSearch() {
        const searchTerm = searchInput.value.trim();
        
        // Show loading indicator
        servicesContainer.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-3xl text-green-600"></i><p class="mt-2 text-gray-600">Memuat layanan...</p></div>';
        
        // Make AJAX request
        fetch('{{ route("frontend.layanan.all") }}?search=' + encodeURIComponent(searchTerm) + '&ajax=1', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            servicesContainer.innerHTML = html;
        })
        .catch(error => {
            servicesContainer.innerHTML = '<div class="text-center py-8 text-red-500">Terjadi kesalahan saat memuat data. Silakan coba lagi.</div>';
            console.error('Error:', error);
        });
    }
});
</script>
@endsection