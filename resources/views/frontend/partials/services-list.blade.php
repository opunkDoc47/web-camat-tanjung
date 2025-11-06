@if($formLayanans->count() > 0)
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach($formLayanans as $form)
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
            
            <div class="flex items-start mb-4">
                <div>
                    <h2 class="text-lg font-semibold mb-2">{{ $form->nama_layanan }}</h2>
                    <p class="text-xs text-muted-foreground">
                        {{ $form->kategoriLayanan->nama_kategori }}
                    </p>
                </div>
            </div>
            
            @if($form->deskripsi)
            <p class="text-muted-foreground text-sm mb-4">
                {{ Str::limit($form->deskripsi, 100) }}
            </p>
            @endif
            
            <div class="flex justify-between items-center">
                <span class="text-xs text-muted-foreground">
                    Diperbarui {{ $form->updated_at->format('d M Y') }}
                </span>
                <a href="{{ route('frontend.layanan.detail-by-slug', $form->slug) }}" 
                   class="inline-flex items-center rounded-md bg-primary px-3 py-1.5 text-sm font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                    Ajukan Permohonan
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($formLayanans->hasPages())
    <div class="mt-8">
        {{ $formLayanans->links() }}
    </div>
    @endif
@else
    <div class="text-center py-12">
        <i class="fas fa-file-alt text-gray-300 text-5xl mb-4"></i>
        <h3 class="text-xl font-bold text-gray-700 mb-2">Tidak Ada Layanan Tersedia</h3>
        <p class="text-gray-600">
            @if(request('search'))
                Tidak ditemukan layanan yang sesuai dengan kata kunci "{{ request('search') }}".
            @else
                Belum ada layanan yang tersedia di Kantor Camat Tanjung.
            @endif
        </p>
    </div>
@endif