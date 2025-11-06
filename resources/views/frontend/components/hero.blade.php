<section id="beranda" class="relative min-h-[600px] w-full overflow-hidden">
  <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/hero-kantor.jpg') }}')">
    <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/85 to-transparent"></div>
  </div>
  
  <div class="container relative z-10 flex min-h-[600px] flex-col justify-center px-4 py-20">
    <div class="max-w-2xl space-y-6 text-primary-foreground">
      <h1 class="text-4xl font-bold leading-tight md:text-5xl">
        Selamat Datang di {{ $companyProfile->nama_company ?? 'Lombok Utara' }}
      </h1>
      <p class="text-lg opacity-95 md:text-xl">
        {{ $companyProfile->deskripsi ?? 'Melayani masyarakat Lombok Utara dengan sepenuh hati. Kami berkomitmen memberikan pelayanan publik yang cepat, transparan, dan profesional.' }}
      </p>
      <div class="flex flex-wrap gap-4">
        <a href="#layanan" class="inline-flex h-11 items-center justify-center gap-2 rounded-md bg-secondary px-8 py-2 text-sm font-medium text-secondary-foreground shadow-lg transition-all hover:scale-105 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50">
          Lihat Layanan
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
            <path d="M5 12h14"/>
            <path d="m12 5 7 7-7 7"/>
          </svg>
        </a>
        <a href="https://wa.me/{{ $companyProfile->no_wa }}" target="_blank" class="inline-flex h-11 items-center justify-center gap-2 rounded-md border border-primary-foreground bg-transparent px-8 py-2 text-sm font-medium text-primary-foreground shadow-sm transition-all hover:bg-primary-foreground hover:text-primary focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50">
          Hubungi Kami
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="none" class="h-5 w-5">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
          </svg>
        </a>

      </div>
    </div>
  </div>
</section>