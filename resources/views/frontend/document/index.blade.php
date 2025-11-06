@extends('frontend.layouts.app')

@section('title', 'Unduh Dokumen Peraturan')
@section('meta_description', 'Unduh dokumen Peraturan penting dari Kantor Camat Tanjung - Unduh dokumen Peraturan yang tersedia untuk masyarakat')

@section('content')
<section class="w-full py-10">
  <div class="container px-4">
    <div class="mb-12 text-center">
      <h1 class="mb-4 text-3xl font-bold md:text-4xl">Dokumen Peraturan</h1>
      <p class="mx-auto max-w-2xl text-muted-foreground">
        Unduh dokumen Peraturan  yang tersedia untuk masyarakat
      </p>
    </div>
    
    <!-- Search Form -->
    <div class="mb-12 max-w-2xl mx-auto">
      <form method="GET" action="{{ route('frontend.document.index') }}" class="flex flex-col sm:flex-row gap-2">
        <div class="flex-grow">
          <input type="text" name="search" placeholder="Cari dokumen..." value="{{ request('search') }}" 
              class="w-full px-4 py-2 border border-input rounded-lg focus:outline-none focus:ring-2 focus:ring-ring focus:border-input">
        </div>
        <div class="flex gap-2">
          <button type="submit" class="inline-flex h-10 items-center justify-center rounded-md bg-primary px-6 py-2 text-sm font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
            Cari
          </button>
          <a href="{{ route('frontend.document.index') }}" class="inline-flex h-10 items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-800 ring-offset-background transition-colors hover:bg-gray-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
            Reset
          </a>
        </div>
      </form>
    </div>

    <!-- Documents Grid -->
    @if($documents->count() > 0)
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($documents as $document)
                <div class="rounded-xl border border-border bg-card shadow-sm transition-all hover:shadow-lg overflow-hidden flex flex-col h-full">
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex justify-center items-center mb-4">
                            <div class="bg-green-100 p-4 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-8 w-8 text-green-600">
                                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                            </div>
                        </div>
                        <h2 class="text-lg font-semibold mb-2 line-clamp-2 text-center">
                            {{ $document->title }}
                        </h2>
                        <p class="text-xs text-muted-foreground text-center mb-4">
                            Diunggah pada {{ $document->created_at->format('d M Y') }}
                        </p>
                        <div class="mt-auto">
                            <a href="{{ route('frontend.document.download', $document) }}" 
                               class="w-full inline-flex items-center justify-center gap-2 rounded-md bg-green-600 px-4 py-2 text-sm font-medium text-green-50 ring-offset-background transition-colors hover:bg-green-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7 10 12 15 17 10"/>
                                    <line x1="12" y1="15" x2="12" y2="3"/>
                                </svg>
                                <span>Unduh Dokumen</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($documents->hasPages())
        <div class="mt-12">
            {{ $documents->links() }}
        </div>
        @endif
    @else
        <div class="rounded-xl border border-border bg-card p-12 text-center text-card-foreground shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mx-auto h-12 w-12 text-muted-foreground/50 mb-4">
                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
                <line x1="10" y1="9" x2="8" y2="9"/>
            </svg>
            <h3 class="text-xl font-medium text-foreground mb-2">Tidak ada dokumen ditemukan</h3>
            @if(request('search'))
            <p class="text-muted-foreground max-w-md mx-auto">Tidak ada dokumen yang sesuai dengan kata kunci "{{ request('search') }}".</p>
            @else
            <p class="text-muted-foreground max-w-md mx-auto">Belum ada dokumen yang diunggah.</p>
            @endif
        </div>
    @endif
  </div>
</section>
@endsection