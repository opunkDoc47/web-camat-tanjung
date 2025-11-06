<section id="beranda" class="relative min-h-[600px] w-full overflow-hidden">
  <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/hero-kantor.jpg') }}')">
    <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/85 to-transparent"></div>
  </div>
  
  <div class="container relative z-10 flex min-h-[600px] flex-col justify-center px-4 py-20">
    <div class="max-w-2xl space-y-6 text-primary-foreground">
      <h1 class="text-4xl font-bold leading-tight md:text-5xl lg:text-6xl">
        Selamat Datang di Kantor Camat Tanjung
      </h1>
      <p class="text-lg opacity-95 md:text-xl">
        Melayani masyarakat Lombok Utara dengan sepenuh hati. Kami berkomitmen memberikan pelayanan publik yang cepat, transparan, dan profesional.
      </p>
      <div class="flex flex-wrap gap-4">
        <a href="#layanan" class="inline-flex h-11 items-center justify-center gap-2 rounded-md bg-secondary px-8 py-2 text-sm font-medium text-secondary-foreground shadow-lg transition-all hover:scale-105 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50">
          Lihat Layanan
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
            <path d="M5 12h14"/>
            <path d="m12 5 7 7-7 7"/>
          </svg>
        </a>
        <a href="#kontak" class="inline-flex h-11 items-center justify-center gap-2 rounded-md border border-primary-foreground bg-transparent px-8 py-2 text-sm font-medium text-primary-foreground shadow-sm transition-all hover:bg-primary-foreground hover:text-primary focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50">
          Hubungi Kami
        </a>
      </div>
    </div>
  </div>
</section>
