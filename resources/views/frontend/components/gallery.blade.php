<section class="w-full py-20">
  <div class="container px-4">
    <div class="mb-12 text-center">
      <h2 class="mb-4 text-3xl font-bold md:text-4xl">Galeri Kegiatan</h2>
      <p class="mx-auto max-w-2xl text-muted-foreground">
        Dokumentasi kegiatan dan program Kecamatan Tanjung
      </p>
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
      <!-- Gallery Item 1 -->
      <div class="group relative cursor-pointer overflow-hidden rounded-lg shadow-md transition-all hover:shadow-xl hover:shadow-primary/20" onclick="openModal('images/gallery-1.jpg', 'Pelayanan Prima', 'Petugas melayani masyarakat dengan ramah dan profesional')">
        <div class="aspect-[4/3] overflow-hidden">
          <img src="{{ asset('images/gallery-1.jpg') }}" alt="Pelayanan Prima" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/50 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100">
          <div class="absolute bottom-0 left-0 right-0 p-4 text-primary-foreground">
            <h3 class="mb-1 text-lg font-semibold">Pelayanan Prima</h3>
            <p class="text-sm opacity-90">Petugas melayani masyarakat dengan ramah dan profesional</p>
          </div>
        </div>
      </div>
      
      <!-- Gallery Item 2 -->
      <div class="group relative cursor-pointer overflow-hidden rounded-lg shadow-md transition-all hover:shadow-xl hover:shadow-primary/20" onclick="openModal('images/gallery-2.jpg', 'Musyawarah Desa', 'Dialog aktif dengan masyarakat untuk pembangunan desa')">
        <div class="aspect-[4/3] overflow-hidden">
          <img src="{{ asset('images/gallery-2.jpg') }}" alt="Musyawarah Desa" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/50 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100">
          <div class="absolute bottom-0 left-0 right-0 p-4 text-primary-foreground">
            <h3 class="mb-1 text-lg font-semibold">Musyawarah Desa</h3>
            <p class="text-sm opacity-90">Dialog aktif dengan masyarakat untuk pembangunan desa</p>
          </div>
        </div>
      </div>
      
      <!-- Gallery Item 3 -->
      <div class="group relative cursor-pointer overflow-hidden rounded-lg shadow-md transition-all hover:shadow-xl hover:shadow-primary/20" onclick="openModal('images/gallery-3.jpg', 'Upacara Bendera', 'Peringatan hari besar nasional di lingkungan kecamatan')">
        <div class="aspect-[4/3] overflow-hidden">
          <img src="{{ asset('images/gallery-3.jpg') }}" alt="Upacara Bendera" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/50 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100">
          <div class="absolute bottom-0 left-0 right-0 p-4 text-primary-foreground">
            <h3 class="mb-1 text-lg font-semibold">Upacara Bendera</h3>
            <p class="text-sm opacity-90">Peringatan hari besar nasional di lingkungan kecamatan</p>
          </div>
        </div>
      </div>
      
      <!-- Gallery Item 4 -->
      <div class="group relative cursor-pointer overflow-hidden rounded-lg shadow-md transition-all hover:shadow-xl hover:shadow-primary/20" onclick="openModal('images/gallery-4.jpg', 'Pembangunan Infrastruktur', 'Monitoring pembangunan infrastruktur di wilayah kecamatan')">
        <div class="aspect-[4/3] overflow-hidden">
          <img src="{{ asset('images/gallery-4.jpg') }}" alt="Pembangunan Infrastruktur" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/50 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100">
          <div class="absolute bottom-0 left-0 right-0 p-4 text-primary-foreground">
            <h3 class="mb-1 text-lg font-semibold">Pembangunan Infrastruktur</h3>
            <p class="text-sm opacity-90">Monitoring pembangunan infrastruktur di wilayah kecamatan</p>
          </div>
        </div>
      </div>
    </div>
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
      document.getElementById('modalImage').src = '/' + imageSrc;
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
