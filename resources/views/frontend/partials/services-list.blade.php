@if($formLayanans->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($formLayanans as $form)
        <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-start mb-4">
                <i class="fas fa-file-alt text-green-600 text-2xl mr-3"></i>
                <div>
                    <h2 class="text-lg font-bold text-gray-800">{{ $form->nama_layanan }}</h2>
                    <p class="text-xs text-gray-500 mt-1">{{ $form->kategoriLayanan->nama_kategori }}</p>
                </div>
            </div>
            
            @if($form->deskripsi)
            <p class="text-gray-600 text-sm mb-4">
                {{ Str::limit($form->deskripsi, 100) }}
            </p>
            @endif
            
            <div class="flex justify-between items-center">
                <span class="text-xs text-gray-500">
                    Diperbarui {{ $form->updated_at->format('d M Y') }}
                </span>
                <a href="{{ route('frontend.layanan.detail-by-slug', $form->slug) }}" 
                   class="bg-green-600 hover:bg-green-700 text-white text-sm font-bold py-2 px-4 rounded transition duration-300">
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