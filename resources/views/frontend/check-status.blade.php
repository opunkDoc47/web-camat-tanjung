@extends('frontend.layout')

@section('title', 'Cek Status Ajuan')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-green-800 mb-2">Cek Status Ajuan</h1>
        <p class="text-gray-600">
            Masukkan kode ajuan Anda untuk melihat status dan mengunduh file jika tersedia
        </p>
    </div>

    <div class="max-w-md mx-auto">
        <form method="GET" action="{{ route('frontend.ajuan.check-status') }}" class="flex gap-2">
            <input type="text" name="code" value="{{ request('code') }}" 
                   class="flex-grow shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:ring-2 focus:ring-green-500"
                   placeholder="Masukkan kode ajuan..." required>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-search"></i>
            </button>
        </form>
        
        @if(session('error'))
        <div class="mt-4 text-center text-red-500">
            {{ session('error') }}
        </div>
        @endif
        
        @if(request('code') && !session('error'))
        <div class="mt-4 text-center text-red-500">
            Ajuan dengan kode "{{ request('code') }}" tidak ditemukan.
        </div>
        @endif
    </div>
</div>
@endsection