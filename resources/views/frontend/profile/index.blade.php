@extends('frontend.layout')

@section('title', 'Profil')
@section('meta_description', 'Profil Kantor Camat Tanjung - Informasi profil dari Kantor Camat Tanjung')

@section('content')
<div class="bg-gradient-to-br from-white to-green-50 rounded-3xl shadow-xl p-6 mb-8 border border-green-100">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-green-800 mb-2 flex items-center gap-3">
            <i class="fas fa-user-circle text-blue-600"></i>
            Profil
        </h1>
        <p class="text-gray-600">Informasi profil dari Kantor Camat Tanjung</p>
    </div>

    <!-- Profiles Grid -->
    @if($profiles->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($profiles as $profile)
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100 flex flex-col h-full">
                    @if($profile->thumbnail)
                        <div class="overflow-hidden h-48">
                            <img src="{{ asset('storage/' . $profile->thumbnail) }}" alt="{{ $profile->title }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                        </div>
                    @else
                        <div class="bg-gradient-to-r from-blue-400 to-blue-600 h-48 flex items-center justify-center">
                            <i class="fas fa-user-circle text-white text-5xl opacity-30"></i>
                        </div>
                    @endif
                    <div class="p-5 flex flex-col flex-grow">
                        <h2 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2">
                            {{ $profile->title }}
                        </h2>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                            {{ $profile->short_description }}
                        </p>
                        <div class="mt-auto">
                            <a href="{{ route('frontend.profile.show', $profile->slug) }}" 
                               class="w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold py-2.5 rounded-lg flex items-center justify-center gap-2 transition duration-300">
                                <span>Lihat Detail</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm border border-gray-100">
            <i class="fas fa-user-circle text-5xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-medium text-gray-700 mb-2">Tidak ada profil ditemukan</h3>
            <p class="text-gray-500 max-w-md mx-auto">Belum ada profil yang dibuat.</p>
        </div>
    @endif
</div>
@endsection