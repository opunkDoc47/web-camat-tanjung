@extends('frontend.layouts.app')

@section('title', 'Profil')
@section('meta_description', 'Profil Kantor Camat Tanjung - Informasi profil dari Kantor Camat Tanjung')

@section('content')
<section class="w-full bg-secondary/30 py-10">
  <div class="container px-4 mx-auto max-w-6xl">
    <div class="mb-12 text-center">
      <h1 class="text-3xl font-bold text-foreground mb-2 flex items-center justify-center gap-3">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-8 w-8 text-primary">
          <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
          <circle cx="12" cy="7" r="4"/>
        </svg>
        Profil
      </h1>
      <p class="text-muted-foreground max-w-2xl mx-auto">Informasi profil dari Kantor Camat Tanjung</p>
    </div>

    <!-- Profiles Grid -->
    @if($profiles->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($profiles as $profile)
                <div class="group rounded-xl border border-border bg-card shadow-sm transition-all hover:shadow-lg overflow-hidden flex flex-col h-full">
                    @if($profile->thumbnail)
                        <div class="overflow-hidden h-48">
                            <img src="{{ asset('storage/' . $profile->thumbnail) }}" alt="{{ $profile->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </div>
                    @else
                        <div class="h-48 bg-gradient-to-r from-primary/20 to-primary/40 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-primary/30">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                    @endif
                    <div class="p-6 flex flex-col flex-grow">
                        <h2 class="text-lg font-semibold mb-2 line-clamp-2">
                            {{ $profile->title }}
                        </h2>
                        <p class="text-muted-foreground text-sm mb-4 line-clamp-3">
                            {{ $profile->short_description }}
                        </p>
                        <div class="mt-auto">
                            <a href="{{ route('frontend.profile.show', $profile->slug) }}" 
                               class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                                <span>Lihat Detail</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                  <path d="m9 18 6-6-6-6"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-xl border border-border bg-card p-12 text-center shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mx-auto h-12 w-12 text-muted-foreground/50 mb-4">
                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
            <h3 class="text-xl font-medium text-foreground mb-2">Tidak ada profil ditemukan</h3>
            <p class="text-muted-foreground max-w-md mx-auto">Belum ada profil yang dibuat.</p>
        </div>
    @endif
  </div>
</section>
@endsection