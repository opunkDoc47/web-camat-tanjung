@extends('frontend.layouts.app')

@section('title', 'Galeri')
@section('meta_description', 'Galeri foto kegiatan dan dokumentasi dari Kantor Camat Tanjung - Lihat momen penting dan kegiatan kami')

@section('content')
<section class="w-full py-10">
  <div class="container px-4">
    <div class="mb-12 text-center">
      <h1 class="mb-4 text-3xl font-bold md:text-4xl">Galeri</h1>
      <p class="mx-auto max-w-2xl text-muted-foreground">
        Dokumentasi kegiatan dan momen penting dari Kantor Camat Tanjung
      </p>
    </div>
    
    <!-- Search Form -->
    <div class="mb-12 max-w-2xl mx-auto">
      <form method="GET" action="{{ route('frontend.gallery.index') }}" class="flex flex-col sm:flex-row gap-2">
        <div class="flex-grow">
          <input type="text" name="search" placeholder="Cari galeri..." value="{{ request('search') }}" 
              class="w-full px-4 py-2 border border-input rounded-lg focus:outline-none focus:ring-2 focus:ring-ring focus:border-input">
        </div>
        <div class="flex gap-2">
          <button type="submit" class="inline-flex h-10 items-center justify-center rounded-md bg-primary px-6 py-2 text-sm font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
            Cari
          </button>
          <a href="{{ route('frontend.gallery.index') }}" class="inline-flex h-10 items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-800 ring-offset-background transition-colors hover:bg-gray-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
            Reset
          </a>
        </div>
      </form>
    </div>

    <!-- Gallery Grid -->
    @if($galleries->count() > 0)
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach($galleries as $gallery)
                <div class="group relative cursor-pointer overflow-hidden rounded-lg shadow-md transition-all hover:shadow-xl hover:shadow-primary/20" onclick="openModal('{{ asset('storage/' . $gallery->image) }}', '{{ $gallery->title }}', '{{ $gallery->description ?? $gallery->created_at->format('d M Y') }}')">
                    @if($gallery->image)
                        <div class="aspect-[4/3] overflow-hidden">
                            <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">
                        </div>
                    @else
                        <div class="aspect-[4/3] bg-gradient-to-r from-blue-400 to-blue-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white text-3xl opacity-30">
                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>
                                <circle cx="9" cy="9" r="2"/>
                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                            </svg>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/50 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                        <div class="absolute bottom-0 left-0 right-0 p-4 text-primary-foreground">
                            <h3 class="mb-1 text-lg font-semibold">{{ $gallery->title }}</h3>
                            <p class="text-sm opacity-90">{{ $gallery->description ?? $gallery->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($galleries->hasPages())
        <div class="mt-12">
            {{ $galleries->links() }}
        </div>
        @endif
    @else
        <div class="rounded-xl border border-border bg-card p-12 text-center text-card-foreground shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mx-auto h-12 w-12 text-muted-foreground/50 mb-4">
                <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>
                <circle cx="9" cy="9" r="2"/>
                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
            </svg>
            <h3 class="text-xl font-medium text-foreground mb-2">Tidak ada galeri ditemukan</h3>
            @if(request('search'))
            <p class="text-muted-foreground max-w-md mx-auto">Tidak ada galeri yang sesuai dengan kata kunci "{{ request('search') }}".</p>
            @else
            <p class="text-muted-foreground max-w-md mx-auto">Belum ada gambar yang diunggah.</p>
            @endif
        </div>
    @endif
  </div>
</section>

<!-- Modal for image preview -->
<div id="galleryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-75 p-4">
  <div class="relative max-h-full max-w-4xl">
    <button onclick="closeModal()" class="absolute -top-10 right-0 text-white hover:text-gray-300">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-8 w-8">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
    </button>
    <img id="modalImage" src="" alt="Gallery" class="max-h-[80vh] w-auto rounded-lg object-contain">
    <div id="modalCaption" class="mt-2 text-center text-white">
      <h3 id="modalTitle" class="text-xl font-bold"></h3>
      <p id="modalDescription" class="text-gray-300"></p>
    </div>
  </div>
</div>

<script>
  function openModal(imageSrc, title, description) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalDescription').textContent = description;
    document.getElementById('galleryModal').classList.remove('hidden');
    document.getElementById('galleryModal').classList.add('flex');
  }
  
  function closeModal() {
    document.getElementById('galleryModal').classList.add('hidden');
    document.getElementById('galleryModal').classList.remove('flex');
  }
  
  // Close modal when clicking outside the image
  document.getElementById('galleryModal').addEventListener('click', function(event) {
    if (event.target === this) {
      closeModal();
    }
  });
  
  // Close modal with Escape key
  document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
      const modal = document.getElementById('galleryModal');
      if (!modal.classList.contains('hidden')) {
        closeModal();
      }
    }
  });
</script>
@endsection