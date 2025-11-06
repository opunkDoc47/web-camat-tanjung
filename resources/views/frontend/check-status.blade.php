@extends('frontend.layouts.app')

@section('title', 'Cek Status Ajuan')

@section('content')
<section class="w-full bg-secondary/30 py-10">
  <div class="container px-4 mx-auto max-w-4xl">
    <div class="mb-8 text-center">
      <h1 class="text-3xl font-bold text-foreground mb-2">Cek Status Ajuan</h1>
      <p class="text-muted-foreground max-w-2xl mx-auto">
        Masukkan kode ajuan Anda untuk melihat status dan mengunduh file jika tersedia
      </p>
    </div>

    <div class="bg-card rounded-xl border border-border p-8 shadow-sm max-w-2xl mx-auto">
      <form method="GET" action="{{ route('frontend.ajuan.check-status') }}" class="flex flex-col sm:flex-row gap-3">
        <div class="flex-grow">
          <input type="text" name="code" value="{{ request('code') }}" 
                 class="w-full px-4 py-3 border border-input rounded-lg focus:outline-none focus:ring-2 focus:ring-ring focus:border-input transition"
                 placeholder="Masukkan kode ajuan..." required>
        </div>
        <button type="submit" class="inline-flex h-12 items-center justify-center rounded-lg bg-primary px-6 py-3 text-base font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 shadow-md hover:shadow-lg">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 mr-2">
            <circle cx="11" cy="11" r="8"/>
            <path d="m21 21-4.3-4.3"/>
          </svg>
          Cari
        </button>
      </form>
      
      @if(session('error'))
      <div class="mt-6 p-4 rounded-lg bg-destructive/10 border border-destructive/20 text-destructive text-center">
        {{ session('error') }}
      </div>
      @endif
      
      @if(request('code') && !session('error'))
      <div class="mt-6 p-4 rounded-lg bg-destructive/10 border border-destructive/20 text-destructive text-center">
        Ajuan dengan kode "{{ request('code') }}" tidak ditemukan.
      </div>
      @endif
    </div>
  </div>
</section>
@endsection