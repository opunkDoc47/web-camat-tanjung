<section class="w-full bg-secondary/30 py-20">
    <div class="container px-4">
        <div class="mb-12 text-center">
            <h2 class="mb-4 text-3xl font-bold md:text-4xl">Dokumen Terbaru</h2>
            <p class="mx-auto max-w-2xl text-muted-foreground">
                Download formulir dan dokumen persyaratan layanan administrasi
            </p>
        </div>

        @if (isset($recentDocuments) && $recentDocuments->count() > 0)
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">

                @foreach ($recentDocuments as $document)
                    <div
                        class="group rounded-xl border border-border bg-card p-6 text-card-foreground shadow-sm transition-all hover:shadow-lg hover:shadow-primary/10 flex flex-col h-full">

                        <div class="flex-grow">
                            <div
                                class="mb-3 flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary transition-all group-hover:bg-primary group-hover:text-primary-foreground">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="h-6 w-6">
                                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                                    <polyline points="14 2 14 8 20 8" />
                                    <line x1="16" y1="13" x2="8" y2="13" />
                                    <line x1="16" y1="17" x2="8" y2="17" />
                                    <line x1="10" y1="9" x2="8" y2="9" />
                                </svg>
                            </div>

                            <h3 class="text-lg font-semibold mb-1 line-clamp-2">{{ $document->title }}</h3>

                            {{-- Menampilkan tipe file dan ukuran file --}}
                            <p class="text-xs text-muted-foreground mb-4">
                                PDF
                                {{-- 
                                  Gunakan properti yang Anda miliki, misalnya $document->formatted_size 
                                  Lihat catatan di bawah cara membuatnya.
                                --}}
                                @if (isset($document->formatted_size))
                                    • {{ $document->formatted_size }}
                                @endif
                            </p>

                            {{-- Anda bisa tambahkan deskripsi jika ada --}}
                            <p class="mb-4 line-clamp-2 text-sm text-muted-foreground">
                                {{ $document->description ?? ' ' }}
                            </p>
                        </div>

                        <div class="mt-auto">
                            <a href="{{ route('frontend.document.download', $document->id) }}"
                                class="inline-flex h-9 w-full items-center justify-center gap-2 rounded-md border border-input bg-background px-3 py-2 text-sm font-medium ring-offset-background transition-colors hover:bg-primary hover:text-primary-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">

                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                    <polyline points="7 10 12 15 17 10" />
                                    <line x1="12" y1="15" x2="12" y2="3" />
                                </svg>
                                Download
                            </a>
                        </div>
                    </div>
                @endforeach

            </div>
        @else
            {{-- Tampilan jika tidak ada dokumen --}}
            <div
                class="text-center py-12 px-6 bg-card rounded-xl border border-border col-span-1 md:col-span-2 lg:col-span-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="h-16 w-16 text-muted-foreground/30 mx-auto mb-4">
                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                    <polyline points="14 2 14 8 20 8" />
                </svg>
                <h3 class="text-xl font-medium text-card-foreground mb-2">Belum ada dokumen</h3>
                <p class="text-muted-foreground max-w-md mx-auto">Belum ada dokumen yang diunggah.</p>
            </div>
        @endif

        {{-- Tombol "Lihat Semua" --}}
        <div class="mt-12 text-center">
            <a href="{{ route('frontend.document.index') }}"
                class="inline-flex h-10 items-center justify-center gap-2 rounded-md bg-primary px-6 py-2 text-sm font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                <span>Lihat semua</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="h-4 w-4">
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                </svg>
            </a>
        </div>

    </div>
</section>
