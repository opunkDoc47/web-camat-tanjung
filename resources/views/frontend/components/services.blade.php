<section id="layanan" class="w-full bg-secondary/30 py-20">
  <div class="container px-4">
    <div class="mb-12 text-center">
      <h2 class="mb-4 text-3xl font-bold md:text-4xl">Layanan Kami</h2>
      <p class="mx-auto max-w-2xl text-muted-foreground">
        Berbagai layanan administrasi dan pelayanan publik untuk kemudahan masyarakat
      </p>
    </div>
    
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
      @foreach($kategoriLayanans as $kategori)
      <div class="group cursor-pointer rounded-xl border border-border/50 bg-card p-6 text-card-foreground shadow-sm transition-all hover:border-primary hover:shadow-lg">
        <!-- Icon -->
        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary transition-all group-hover:scale-110 group-hover:bg-primary group-hover:text-primary-foreground">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
            <polyline points="14 2 14 8 20 8"/>
            <path d="M16 13H8"/>
            <path d="M16 17H8"/>
            <path d="M10 9H8"/>
          </svg>
        </div>

        <!-- Nama kategori -->
        <h3 class="text-lg font-semibold mb-2">{{ $kategori->nama_kategori }}</h3>

        <!-- Deskripsi -->
        <p class="text-muted-foreground mb-4 text-sm">
          Layanan yang dikelola oleh <span class="font-medium">{{ strtolower($kategori->nama_kategori) }}</span>.
        </p>

        <!-- Ambil layanan per kategori -->
        @php
          $services = \App\Models\FormLayanan::where('kategori_layanan_id', $kategori->id)->limit(3)->get();
        @endphp

        @if($services->count() > 0)
          <ul class="space-y-1 mb-4">
            @foreach($services as $service)
              <li class="flex items-start text-sm text-muted-foreground">
                <i class="fas fa-check-circle text-green-500 text-xs mt-1 mr-2"></i>
                {{ $service->nama_layanan }}
              </li>
            @endforeach
          </ul>
        @endif

        <!-- Tombol Lihat semua -->
        <a href="{{ route('frontend.layanan.by-category-slug', $kategori->slug) }}" 
           class="text-primary font-semibold text-sm flex items-center group-hover:underline">
          Lihat semua layanan <i class="fas fa-arrow-right ml-1 text-xs"></i>
        </a>
      </div>
      @endforeach
      <div class="group cursor-pointer rounded-xl border border-border/50 bg-card p-6 text-card-foreground shadow-sm transition-all hover:border-primary hover:shadow-lg">
        <!-- Icon -->
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTtkjdOCncScZKnNJnzHyirEs1x-zo-beE9Qg&s" alt="" srcset="" class="h-12 w-12">

        <!-- Nama kategori -->
        <h3 class="text-lg font-semibold mb-2">E Lapor</h3>

        <!-- Deskripsi -->
        <p class="text-muted-foreground mb-4 text-sm">
          Layanan E Lapor yang dikelola oleh Kementerian Pembiayaan Negara.
        </p>
        <!-- Tombol Lihat semua -->
        <a href="https://www.lapor.go.id/"  target="_blank"
           class="text-primary font-semibold text-sm flex items-center group-hover:underline">
          Kunjungi Website <i class="fas fa-arrow-right ml-1 text-xs"></i>
        </a>
      </div>
    </div>
  </div>
</section>