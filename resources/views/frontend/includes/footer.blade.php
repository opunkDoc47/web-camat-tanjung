<footer id="kontak" class="w-full border-t bg-secondary/20">
  <div class="container px-4 py-12">
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
      <!-- About -->
      <div class="space-y-4">
        <div class="flex items-center gap-3">
          @if($companyProfile && $companyProfile->nama_company)
            <img src="{{ asset('storage/' . $companyProfile->logo) }}" alt="{{ $companyProfile->nama_company }}" class="h-9 w-10 " />
          @else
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
          @endif
          <div class="flex flex-col">
            @if($companyProfile && $companyProfile->nama_company)
                <span class="text-sm font-bold">{{ $companyProfile->nama_company }}</span>
                @if($companyProfile->kabupaten_provinsi)
                    <span class="text-xs text-muted-foreground">{{ $companyProfile->kabupaten_provinsi }}</span>
                @endif
            @else
                <span class="text-sm font-bold">Kantor Camat Tanjung</span>
                <span class="text-xs text-muted-foreground">Lombok Utara</span>
            @endif
          </div>
        </div>
        @if($companyProfile && $companyProfile->deskripsi)
            <p class="text-sm text-muted-foreground">
                {{ $companyProfile->deskripsi }}
            </p>
        @else
            <p class="text-sm text-muted-foreground">
                Melayani masyarakat dengan sepenuh hati untuk Lombok Utara yang lebih baik.
            </p>
        @endif
        
        <!-- Social Media Links -->
        <!-- Social Media Links -->
        @if(($companyProfile && ($companyProfile->instagram_url || $companyProfile->facebook_url || $companyProfile->youtube_url)))
        <div class="flex space-x-4 pt-2">
          @if($companyProfile->instagram_url)
          <a href="{{ $companyProfile->instagram_url }}" target="_blank" rel="noopener noreferrer" class="text-muted-foreground hover:text-primary transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" 
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
              class="h-8 w-8">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
              <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
              <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
            </svg>
          </a>
          @endif

          @if($companyProfile->facebook_url)
          <a href="{{ $companyProfile->facebook_url }}" target="_blank" rel="noopener noreferrer" class="text-muted-foreground hover:text-primary transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" 
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
              class="h-8 w-8">
              <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
            </svg>
          </a>
          @endif

          @if($companyProfile->youtube_url)
          <a href="{{ $companyProfile->youtube_url }}" target="_blank" rel="noopener noreferrer" class="text-muted-foreground hover:text-primary transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" 
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
              class="h-8 w-8">
              <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/>
              <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/>
            </svg>
          </a>
          @endif
        </div>
        @endif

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
            @if($companyProfile && $companyProfile->alamat)
                <p class="text-sm text-muted-foreground">
                    {{ $companyProfile->alamat }}
                </p>
            @else
                <p class="text-sm text-muted-foreground">
                    Jl. Raya Tanjung, Kec. Tanjung<br />
                    Lombok Utara, NTB 83352
                </p>
            @endif
          </div>
          <div class="flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-primary">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
            </svg>
            @if($companyProfile && $companyProfile->no_telpon)
                <p class="text-sm text-muted-foreground">{{ $companyProfile->no_telpon }}</p>
            @else
                <p class="text-sm text-muted-foreground">(0370) 123456</p>
            @endif
          </div>
          <div class="flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-primary">
              <rect width="20" height="16" x="2" y="4" rx="2"/>
              <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
            </svg>
            @if($companyProfile && $companyProfile->email)
                <p class="text-sm text-muted-foreground">{{ $companyProfile->email }}</p>
            @else
                <p class="text-sm text-muted-foreground">camat.tanjung@lombokutara.go.id</p>
            @endif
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
          @if($companyProfile && $companyProfile->jam_layanan)
            @php
              $jamLayanan = json_decode($companyProfile->jam_layanan, true);
            @endphp
            @if(is_array($jamLayanan))
              @foreach($jamLayanan as $item)
                <div class="text-sm">
                  <p class="font-medium">{{ $item['hari'] ?? '' }}</p>
                  <p class="text-muted-foreground">{{ $item['jam'] ?? '' }}</p>
                </div>
              @endforeach
            @else
              <!-- Default hours if no data -->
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
            @endif
          @else
            <!-- Default hours if no data -->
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
          @endif
        </div>
      </div>
    </div>

    <div class="mt-8 border-t pt-8 text-center">
      <p class="text-sm text-muted-foreground">
        &copy; {{ date('Y') }} 
        IT Diskominfo, 
        @if($companyProfile && $companyProfile->kabupaten_provinsi)
            {{ $companyProfile->kabupaten_provinsi }}
        @else
            Lombok Utara
        @endif
        . Hak Cipta Dilindungi.
      </p>
    </div>
  </div>
</footer>