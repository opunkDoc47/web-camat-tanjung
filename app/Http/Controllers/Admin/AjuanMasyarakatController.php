<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AjuanMasyarakat;
use Illuminate\Support\Facades\Storage;

class AjuanMasyarakatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        
        $query = AjuanMasyarakat::with('formLayanan.kategoriLayanan');
        
        if ($search) {
            $query->where('code', 'like', '%' . $search . '%');
        }
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $ajuanMasyarakats = $query->orderBy('created_at', 'desc')->paginate(10);
        
        return view('admin.ajuan-masyarakat.index', compact('ajuanMasyarakats', 'search', 'status'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $ajuanMasyarakat = AjuanMasyarakat::with('formLayanan.kategoriLayanan')->findOrFail($id);
        return view('admin.ajuan-masyarakat.show', compact('ajuanMasyarakat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $ajuanMasyarakat = AjuanMasyarakat::with('formLayanan.kategoriLayanan')->findOrFail($id);
        return view('admin.ajuan-masyarakat.edit', compact('ajuanMasyarakat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $ajuanMasyarakat = AjuanMasyarakat::findOrFail($id);
        
        $validatedData = $request->validate([
            'status' => 'required|in:baru,proses,tolak,setujui',
            'alasan' => 'nullable|string',
            'file' => 'nullable|file|max:2048', // 2MB max
        ]);
        
        // Handle file upload if provided and status is 'setujui'
        if ($request->hasFile('file') && $validatedData['status'] === 'setujui') {
            // Delete old file if exists
            if ($ajuanMasyarakat->file_path) {
                Storage::disk('public')->delete($ajuanMasyarakat->file_path);
            }
            
            $file = $request->file('file');
            $filename = 'ajuan_' . $ajuanMasyarakat->code . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('ajuan_files', $filename, 'public');
            $validatedData['file_path'] = $path;
        }
        
        $ajuanMasyarakat->update($validatedData);
        
        return redirect()->route('admin.ajuan-masyarakat.index')
                        ->with('success', 'Status permohonan berhasil diperbarui.');
    }

    /**
     * Download the file for the specified resource.
     */
    public function downloadFile(string $id)
    {
        $ajuanMasyarakat = AjuanMasyarakat::findOrFail($id);
        
        // Check if this is a form-uploaded file or an admin-uploaded file
        if ($ajuanMasyarakat->file_path) {
            $filePath = $ajuanMasyarakat->file_path;
            
            // Check if it's a form file (starts with form_files/) or admin file (starts with ajuan_files/)
            if (strpos($filePath, 'form_files/') === 0 || strpos($filePath, 'ajuan_files/') === 0) {
                if (!Storage::disk('public')->exists($filePath)) {
                    return redirect()->back()->with('error', 'File tidak ditemukan.');
                }
                
                return response()->download(storage_path('app/public/' . $filePath));
            }
        }
        
        return redirect()->back()->with('error', 'File tidak ditemukan.');
    }
}