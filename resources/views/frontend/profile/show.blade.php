@extends('frontend.layout')

@section('title', $profile->title)
@section('meta_description', $profile->short_description)
@if($profile->thumbnail)
@section('meta_image', asset('storage/' . $profile->thumbnail))
@endif

@section('content')
<div class="bg-gradient-to-br from-white to-green-50 rounded-3xl shadow-xl p-6 mb-8 border border-green-100">
    <div class="mb-6">
        <a href="{{ route('frontend.profile.index') }}" class="inline-flex items-center gap-2 text-green-700 hover:text-green-800 font-medium mb-4">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Profil</span>
        </a>
        <h1 class="text-3xl font-extrabold text-green-800 mb-2">
            {{ $profile->title }}
        </h1>
        <p class="text-gray-600">{{ $profile->short_description }}</p>
    </div>

    <div class="bg-white rounded-2xl shadow-md p-6 mb-8 border border-gray-100">
        <div class="prose max-w-none">
            {!! $profile->content !!}
        </div>
    </div>
</div>
@endsection