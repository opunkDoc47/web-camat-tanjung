@extends('admin.layout')

@section('title', 'Dashboard')

@section('header', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-500 mr-4">
                <i class="fas fa-tags fa-2x"></i>
            </div>
            <div>
                <p class="text-gray-500">Bidang/Seksi</p>
                <h2 class="text-2xl font-bold">{{ $kategoriCount }}</h2>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4">
                <i class="fas fa-file-alt fa-2x"></i>
            </div>
            <div>
                <p class="text-gray-500">Layanan</p>
                <h2 class="text-2xl font-bold">{{ $formCount }}</h2>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-500 mr-4">
                <i class="fas fa-newspaper fa-2x"></i>
            </div>
            <div>
                <p class="text-gray-500">Blog/News</p>
                <h2 class="text-2xl font-bold">{{ $blogCount }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-xl font-semibold mb-4">Selamat Datang di Admin Dashboard</h2>
    <p class="text-gray-600">
        Gunakan menu di sidebar untuk mengelola Bidang/Seksi, Layanan, dan Blog/News.
    </p>
</div>
@endsection