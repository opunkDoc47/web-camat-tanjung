<section class="w-full bg-gradient-to-br from-primary via-primary to-accent py-20">
  <div class="container px-4">
    <div class="mx-auto max-w-4xl text-center">
      <div class="mb-6 inline-flex rounded-full bg-primary-foreground/10 px-4 py-2 text-sm font-medium text-primary-foreground">
        Layanan Cepat & Mudah
      </div>
      
      <h2 class="mb-6 text-3xl font-bold text-primary-foreground md:text-4xl">
        Butuh Bantuan Layanan Administrasi?
      </h2>
      
      <p class="mb-8 text-lg text-primary-foreground/90">
        Tim kami siap membantu Anda dengan layanan administrasi kependudukan dan pelayanan publik lainnya. 
        Hubungi kami atau kunjungi kantor kami untuk informasi lebih lanjut.
      </p>

      <div class="flex flex-wrap items-center justify-center gap-4">
        <a href="https://wa.me/{{ $companyProfile->no_wa}}" target="_blank" class="inline-flex h-11 items-center justify-center gap-2 rounded-md bg-secondary px-8 py-2 text-sm font-medium text-secondary-foreground shadow-lg transition-all hover:scale-105 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="none" class="h-5 w-5">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
          </svg>
          Hubungi Kami
        </a>
        

        <a href="mailto:{{ $companyProfile->email }}" target="_blank" class="inline-flex h-11 items-center justify-center gap-2 rounded-md border-2 border-primary-foreground bg-transparent px-8 py-2 text-sm font-medium text-primary-foreground shadow-lg transition-all hover:scale-105 hover:bg-primary-foreground hover:text-primary focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
            <path d="m3 21 1.9-5.7a8.5 8.5 0 1 1 3.8 3.8z"/>
          </svg>
          Sampaikan Aspirasi
        </a>
      </div>

      <div class="mt-12 grid gap-6 md:grid-cols-3">
        <div class="rounded-lg bg-primary-foreground/10 p-6 backdrop-blur-sm">
          <div class="mb-2 text-3xl font-bold text-primary-foreground">{{ $documentsFinished ==0 ? '0' : $documentsFinished }}</div>
          <div class="text-sm text-primary-foreground/80">Dokumen Terbit</div>
        </div>
        <div class="rounded-lg bg-primary-foreground/10 p-6 backdrop-blur-sm">
          <div class="mb-2 text-3xl font-bold text-primary-foreground">2 x 24 Jam</div>
          <div class="text-sm text-primary-foreground/80">Waktu Proses Rata-rata</div>
        </div>
        <div class="rounded-lg bg-primary-foreground/10 p-6 backdrop-blur-sm">
          <div class="mb-2 text-3xl font-bold text-primary-foreground">100%</div>
          <div class="text-sm text-primary-foreground/80">Kepuasan Masyarakat</div>
        </div>
      </div>
    </div>
  </div>
</section>