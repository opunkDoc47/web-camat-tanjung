<footer id="kontak" class="w-full border-t bg-secondary/20">
  <div class="container px-4 py-12">
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
      <!-- About -->
      <div class="space-y-4">
        <div class="flex items-center gap-3">
          <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-primary-foreground">
              <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/>
              <path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/>
              <path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/>
              <path d="M10 6h4"/>
              <path d="M10 10h4"/>
              <path d="M10 14h4"/>
              <path d="M10 18h4"/>
            </svg>
          </div>
          <div class="flex flex-col">
            <span class="text-sm font-bold">Kantor Camat Tanjung</span>
            <span class="text-xs text-muted-foreground">Lombok Utara</span>
          </div>
        </div>
        <p class="text-sm text-muted-foreground">
          Melayani masyarakat dengan sepenuh hati untuk Lombok Utara yang lebih baik.
        </p>
      </div>

      <!-- Contact Info -->
      <div class="space-y-4">
        <h3 class="text-sm font-semibold">Kontak Kami</h3>
        <div class="space-y-3">
          <div class="flex items-start gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-primary">
              <path d="M20 10c0-4.4-3.6-8-8-8s-8 3.6-8 8 3.6 8 8 8 8-3.6 8-8z"/>
              <circle cx="12" cy="10" r="3"/>
            </svg>
            <p class="text-sm text-muted-foreground">
              Jl. Raya Tanjung, Kec. Tanjung<br />
              Lombok Utara, NTB 83352
            </p>
          </div>
          <div class="flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-primary">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
            </svg>
            <p class="text-sm text-muted-foreground">(0370) 123456</p>
          </div>
          <div class="flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-primary">
              <rect width="20" height="16" x="2" y="4" rx="2"/>
              <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
            </svg>
            <p class="text-sm text-muted-foreground">camat.tanjung@lombokutara.go.id</p>
          </div>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="space-y-4">
        <h3 class="text-sm font-semibold">Tautan Cepat</h3>
        <ul class="space-y-2">
          <li>
            <a href="#beranda" class="text-sm text-muted-foreground transition-colors hover:text-primary">
              Beranda
            </a>
          </li>
          <li>
            <a href="#layanan" class="text-sm text-muted-foreground transition-colors hover:text-primary">
              Layanan
            </a>
          </li>
          <li>
            <a href="#berita" class="text-sm text-muted-foreground transition-colors hover:text-primary">
              Berita
            </a>
          </li>
          <li>
            <a href="#kontak" class="text-sm text-muted-foreground transition-colors hover:text-primary">
              Kontak
            </a>
          </li>
        </ul>
      </div>

      <!-- Office Hours -->
      <div class="space-y-4">
        <h3 class="text-sm font-semibold">Jam Pelayanan</h3>
        <div class="space-y-2">
          <div class="text-sm">
            <p class="font-medium">Senin - Kamis</p>
            <p class="text-muted-foreground">08:00 - 16:00 WITA</p>
          </div>
          <div class="text-sm">
            <p class="font-medium">Jumat</p>
            <p class="text-muted-foreground">08:00 - 16:30 WITA</p>
          </div>
          <div class="text-sm">
            <p class="font-medium text-destructive">Sabtu - Minggu</p>
            <p class="text-muted-foreground">Libur</p>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-8 border-t pt-8 text-center">
      <p class="text-sm text-muted-foreground">
        &copy; {{ date('Y') }} Kantor Camat Tanjung, Lombok Utara. Hak Cipta Dilindungi.
      </p>
    </div>
  </div>
</footer>
