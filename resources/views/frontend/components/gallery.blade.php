<section class="w-full py-20">
  <div class="container px-4">
    <div class="mb-12 text-center">
      <h2 class="mb-4 text-3xl font-bold md:text-4xl">Galeri Kegiatan</h2>
      <p class="mx-auto max-w-2xl text-muted-foreground">
        Dokumentasi kegiatan dan program Kecamatan Tanjung
      </p>
    </div>

    @if(isset($recentGalleries) && $recentGalleries->count() > 0)
      <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        @foreach($recentGalleries as $gallery)
          <div class="group relative cursor-pointer overflow-hidden rounded-lg shadow-md transition-all hover:shadow-xl hover:shadow-primary/20" onclick="openModal('{{ asset('storage/' . $gallery->image) }}', '{{ $gallery->title }}', '{{ $gallery->description ?? $gallery->created_at->format('d M Y') }}')">
            @if($gallery->image)
              <div class="aspect-[4/3] overflow-hidden">
                <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">
              </div>
            @else
              <div class="aspect-[4/3] bg-gradient-to-r from-blue-400 to-blue-600 flex items-center justify-center">
                <i class="fas fa-image text-white text-3xl opacity-30"></i>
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
    @else
      <div class="text-center py-8 bg-gray-50 rounded-xl border border-gray-100">
        <i class="fas fa-images text-5xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-medium text-gray-700 mb-2">Belum ada galeri</h3>
        <p class="text-gray-500 max-w-md mx-auto">Belum ada gambar yang diunggah.</p>
      </div>
    @endif
  </div>
  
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
  </script>
</section>