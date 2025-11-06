@extends('frontend.layouts.app')

@section('title', $profile->title)
@section('meta_description', $profile->short_description)
@if($profile->thumbnail)
@section('meta_image', asset(url('storage/' . $profile->thumbnail)))
@endif

@section('content')
<section class="w-full bg-secondary/30 py-10">
  <div class="container px-4 mx-auto max-w-4xl">
    <div class="mb-6">
      <a href="{{ route('frontend.profile.index') }}" class="inline-flex items-center gap-2 text-primary hover:underline mb-4 transition duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
          <path d="m12 19-7-7 7-7"/>
          <path d="M19 12H5"/>
        </svg>
        <span>Kembali ke Profil</span>
      </a>
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-foreground mb-2">
          {{ $profile->title }}
        </h1>
        <p class="text-muted-foreground max-w-2xl mx-auto">{{ $profile->short_description }}</p>
      </div>
    </div>

    <div class="bg-card rounded-xl border border-border p-6 shadow-sm">
      {{-- @if($profile->thumbnail)
        <div class="mb-6 rounded-lg overflow-hidden">
          <img src="{{ asset('storage/' . $profile->thumbnail) }}" alt="{{ $profile->title }}" class="w-full h-96 object-cover">
        </div>
      @endif --}}
      
      <div class="prose max-w-none text-foreground">
        {!! $profile->content !!}
      </div>
    </div>
  </div>
</section>
@endsection