@extends('admin.layout')

@section('title', 'Permohonan')

@section('header', 'Permohonan')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold">Daftar Permohonan</h2>
    </div>

    <!-- Search and Filter Form -->
    <div class="mb-6">
        <form method="GET" action="{{ route('admin.ajuan-masyarakat.index') }}" class="flex flex-col sm:flex-row gap-2">
            <div class="flex-grow">
                <input type="text" name="search" value="{{ request('search') }}" 
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                       placeholder="Cari kode permohonan...">
            </div>
            <div>
                <select name="status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="">Semua Status</option>
                    <option value="baru" {{ request('status') == 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Dalam Proses</option>
                    <option value="tolak" {{ request('status') == 'tolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="setujui" {{ request('status') == 'setujui' ? 'selected' : '' }}>Disetujui</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
                @if(request('search') || request('status'))
                <a href="{{ route('admin.ajuan-masyarakat.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    <i class="fas fa-times mr-2"></i>Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-2 px-4 bg-gray-100 text-left">No</th>
                    <th class="py-2 px-4 bg-gray-100 text-left">Kode Permohonan</th>
                    <th class="py-2 px-4 bg-gray-100 text-left">Layanan</th>
                    <th class="py-2 px-4 bg-gray-100 text-left">Bidang/Seksi</th>
                    <th class="py-2 px-4 bg-gray-100 text-left">Tanggal Permohonan</th>
                    <th class="py-2 px-4 bg-gray-100 text-left">Status</th>
                    <th class="py-2 px-4 bg-gray-100 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ajuanMasyarakats as $ajuan)
                <tr class="border-b">
                    <td class="py-2 px-4">{{ $ajuanMasyarakats->firstItem() + $loop->index }}</td>
                    <td class="py-2 px-4 font-medium">{{ $ajuan->code }}</td>
                    <td class="py-2 px-4">{{ $ajuan->formLayanan->nama_layanan }}</td>
                    <td class="py-2 px-4">{{ $ajuan->formLayanan->kategoriLayanan->nama_kategori }}</td>
                    <td class="py-2 px-4">{{ $ajuan->created_at->format('d M Y H:i') }}</td>
                    <td class="py-2 px-4">
                        <span class="px-2 py-1 rounded text-xs {{ $ajuan->status_badge_class }}">
                            {{ $ajuan->status_label }}
                        </span>
                    </td>
                    <td class="py-2 px-4">
                        <a href="{{ route('admin.ajuan-masyarakat.show', $ajuan->id) }}" class="text-green-500 hover:text-green-700 mr-3">
                            <i class="fas fa-eye"></i> Lihat
                        </a>
                        <a href="{{ route('admin.ajuan-masyarakat.edit', $ajuan->id) }}" class="text-blue-500 hover:text-blue-700 mr-3">
                            <i class="fas fa-edit"></i> Ubah Status
                        </a>
                        @if($ajuan->status === 'setujui')
                            @php
                                // Extract WhatsApp number from form input data
                                $whatsappNumber = null;
                                if (is_array($ajuan->hasil_form_inputan)) {
                                    // Check for common WhatsApp field names
                                    $whatsappKeys = ['whatsapp', 'no_wa', 'nomor_wa', 'whatsapp_number', 'no_whatsapp'];
                                    foreach ($whatsappKeys as $key) {
                                        if (isset($ajuan->hasil_form_inputan[$key]) && !empty($ajuan->hasil_form_inputan[$key])) {
                                            $whatsappNumber = $ajuan->hasil_form_inputan[$key];
                                            break;
                                        }
                                    }
                                    
                                    // If not found, check any field that might contain a phone number
                                    if (!$whatsappNumber) {
                                        foreach ($ajuan->hasil_form_inputan as $key => $value) {
                                            if (is_string($value) && (strpos(strtolower($key), 'wa') !== false || strpos(strtolower($key), 'whatsapp') !== false || strpos(strtolower($key), 'telepon') !== false || strpos(strtolower($key), 'phone') !== false) && !empty($value)) {
                                                $whatsappNumber = $value;
                                                break;
                                            }
                                        }
                                    }
                                }
                                
                                // Generate WhatsApp message
                                $message = "Status permohonan layanan Anda dengan kode *" . $ajuan->code . "* telah diperbarui.\n\n";
                                $message .= "Status: Disetujui\n";
                                if ($ajuan->file_path) {
                                    $message .= "File hasil telah tersedia untuk diunduh.\n";
                                }
                                $message .= "Permohonan Anda telah selesai diproses.\n\n";
                                $message .= "Untuk informasi lebih lanjut, kunjungi website kami.";
                                $encodedMessage = urlencode($message);
                            @endphp
                            
                            @if($whatsappNumber)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsappNumber) }}?text={{ $encodedMessage }}" 
                                   target="_blank" 
                                   class="bg-green-500 hover:bg-green-700 text-white text-xs py-1 px-2 rounded inline-flex items-center">
                                    <i class="fab fa-whatsapp mr-1"></i> Kirim Notifikasi
                                </a>
                            @endif
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-4 px-4 text-center text-gray-500">
                        Tidak ada data permohonan
                        @if(request('search') || request('status'))
                            dengan filter yang diterapkan
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($ajuanMasyarakats->hasPages())
    <div class="mt-6">
        {{ $ajuanMasyarakats->links() }}
    </div>
    @endif
</div>
@endsection