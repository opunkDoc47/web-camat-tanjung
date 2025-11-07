<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AjuanMasyarakat;
use App\Models\FormLayanan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AjuanMasyarakatController extends Controller
{
    /**
     * Store a newly created ajuan masyarakat in storage.
     */
    public function store(Request $request, string $formLayananSlug)
    {
        // Find the form layanan by slug
        $formLayanan = FormLayanan::where('slug', $formLayananSlug)->firstOrFail();
        
        // Validate the request data
        $rules = [
            'hasil_form_inputan' => 'required|array',
        ];
        
        // Add validation rules for all inputs based on form definition
        if ($formLayanan->listinputan) {
            $listinputan = json_decode($formLayanan->listinputan, true);
            if (is_array($listinputan)) {
                foreach ($listinputan as $index => $input) {
                    $inputName = $input['nama'] ?? $index;
                    $inputType = $input['type'] ?? 'text';
                    
                    // Set validation rules based on input type
                    switch ($inputType) {
                        case 'file':
                            $rules['hasil_form_inputan.' . $inputName] = 'nullable|file|max:2048'; // 2MB max
                            break;
                        case 'email':
                            $rules['hasil_form_inputan.' . $inputName] = 'nullable|email|max:255';
                            break;
                        case 'number':
                            $rules['hasil_form_inputan.' . $inputName] = 'nullable|numeric';
                            break;
                        case 'date':
                            $rules['hasil_form_inputan.' . $inputName] = 'nullable|date';
                            break;
                        case 'textarea':
                            $rules['hasil_form_inputan.' . $inputName] = 'nullable|string|max:5000';
                            break;
                        default:
                            $rules['hasil_form_inputan.' . $inputName] = 'nullable|string|max:255';
                            break;
                    }
                }
            }
        }
        
        $validatedData = $request->validate($rules);
        
        // Handle file uploads and collect all form data
        $formData = $validatedData['hasil_form_inputan'] ?? [];
        
        if ($formLayanan->listinputan) {
            $listinputan = json_decode($formLayanan->listinputan, true);
            if (is_array($listinputan)) {
                foreach ($listinputan as $index => $input) {
                    $inputName = $input['nama'] ?? $index;
                    $inputType = $input['type'] ?? 'text';
                    
                    // Handle file uploads specifically
                    if ($inputType === 'file' && $request->hasFile('hasil_form_inputan.' . $inputName)) {
                        $file = $request->file('hasil_form_inputan.' . $inputName);
                        $filename = 'form_' . $formLayanan->id . '_' . time() . '_' . $file->getClientOriginalName();
                        $path = $file->storeAs('form_files', $filename, 'public');
                        
                        // Store file path in form data
                        $formData[$inputName] = $path;
                    }
                    // For non-file inputs, the data is already in $formData from validation
                }
            }
        }
        
        // Create the ajuan masyarakat
        $ajuanMasyarakat = AjuanMasyarakat::create([
            'form_layanan_id' => $formLayanan->id,
            'hasil_form_inputan' => $formData,
        ]);
        
        // Add notification message
        $notificationMessage = "Terima kasih! Ajuan Anda telah berhasil diajukan dengan kode: " . $ajuanMasyarakat->code . ". Simpan kode ini untuk pengecekan status.";
        
        return redirect()->back()->with('success', $notificationMessage);
    }
    
    /**
     * Show the ajuan masyarakat detail by code.
     */
    public function showByCode(Request $request, string $code = null)
    {
        // If code is provided as a parameter, use it
        if (!$code) {
            $code = $request->get('code');
        }
        
        // Debug: Log the code value
        Log::info('Checking ajuan with code: ' . $code);
        
        // If no code is provided, show the check status page
        if (!$code) {
            $kategoriLayanans = \App\Models\KategoriLayanan::all();
            return view('frontend.check-status', compact('kategoriLayanans'));
        }
        
        // Find the ajuan by code
        $ajuanMasyarakat = AjuanMasyarakat::with('formLayanan.kategoriLayanan')
            ->where('code', $code)
            ->first();
            
        // Debug: Log the result
        Log::info('Ajuan found: ' . ($ajuanMasyarakat ? 'yes' : 'no'));
        if ($ajuanMasyarakat) {
            Log::info('Ajuan data: ' . json_encode($ajuanMasyarakat));
        }
            
        // If ajuan not found, show the check status page with error
        if (!$ajuanMasyarakat) {
            $kategoriLayanans = \App\Models\KategoriLayanan::all();
            return redirect()->route('frontend.ajuan.check-status')->with('error', 'Ajuan dengan kode "' . $code . '" tidak ditemukan.');
        }
            
        // Ensure $kategoriLayanans is available for the layout
        $kategoriLayanans = \App\Models\KategoriLayanan::all();
        return view('frontend.ajuan-detail', compact('ajuanMasyarakat', 'kategoriLayanans'));
    }
    
    /**
     * Download the file for the specified ajuan.
     */
    public function downloadFile(string $code)
    {
        $ajuanMasyarakat = AjuanMasyarakat::where('code', $code)->firstOrFail();
        
        if (!$ajuanMasyarakat->file_path) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }
        
        if (!Storage::disk('public')->exists($ajuanMasyarakat->file_path)) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }
        
        return response()->download(storage_path('app/public/' . $ajuanMasyarakat->file_path));
    }
}