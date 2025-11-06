@extends('frontend.layouts.app')

@section('title', 'Layanan Kami')
@section('meta_description', 'Daftar lengkap layanan administrasi dan pelayanan publik yang tersedia di Kantor Camat Tanjung')

@section('content')
<section class="w-full bg-secondary/30 py-20">
  <div class="container px-4">
    <div class="mb-12 text-center">
      <h1 class="mb-4 text-3xl font-bold md:text-4xl">Layanan Kami</h1>
      <p class="mx-auto max-w-2xl text-muted-foreground">
        Berbagai layanan administrasi dan pelayanan publik untuk kemudahan masyarakat
      </p>
    </div>

    <!-- Search Form -->
    <div class="mb-8 max-w-2xl mx-auto">
      <form id="search-form" class="flex flex-col sm:flex-row gap-2">
        <div class="flex-grow">
          <input type="text" name="search" id="search-input" value="{{ request('search') }}" 
                 class="w-full px-4 py-2 border border-input rounded-lg focus:outline-none focus:ring-2 focus:ring-ring focus:border-input"
                 placeholder="Cari layanan...">
        </div>
        <div class="flex gap-2">
          <button type="submit" class="inline-flex h-10 items-center justify-center rounded-md bg-primary px-6 py-2 text-sm font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
            Cari
          </button>
          <button type="button" id="reset-search" class="inline-flex h-10 items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-800 ring-offset-background transition-colors hover:bg-gray-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" style="display: none;">
            Reset
          </button>
        </div>
      </form>
    </div>

    <!-- Services Container -->
    <div id="services-container">
      @include('frontend.partials.services-list', ['formLayanans' => $formLayanans])
    </div>
  </div>
</section>

<section class="w-full bg-background py-20">
  <div class="container px-4">
    <div class="bg-green-50 rounded-lg p-6 md:p-8">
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
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('search-form');
    const searchInput = document.getElementById('search-input');
    const resetButton = document.getElementById('reset-search');
    const servicesContainer = document.getElementById('services-container');
    
    // Show reset button if there's a search term
    if (searchInput.value.trim() !== '') {
        resetButton.style.display = 'inline-flex';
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
            resetButton.style.display = 'inline-flex';
        } else {
            resetButton.style.display = 'none';
        }
    });
    
    // Perform search function
    function performSearch() {
        const searchTerm = searchInput.value.trim();
        
        // Show loading indicator
        servicesContainer.innerHTML = '<div class="text-center py-8"><div class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-solid border-current border-r-transparent align-[-0.125em] text-primary motion-reduce:animate-[spin_1.5s_linear_infinite]"></div><p class="mt-2 text-muted-foreground">Memuat layanan...</p></div>';
        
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
            servicesContainer.innerHTML = '<div class="text-center py-8 text-destructive">Terjadi kesalahan saat memuat data. Silakan coba lagi.</div>';
            console.error('Error:', error);
        });
    }
});
</script>
@endsection