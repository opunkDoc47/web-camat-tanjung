<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormLayanan;
use App\Models\KategoriLayanan;
use Illuminate\Http\Request;

class FormLayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $kategoriId = $request->get('kategori_id');
        
        $query = FormLayanan::with('kategoriLayanan');
        
        // Filter by search term
        if ($search) {
            $query->where('nama_layanan', 'like', '%' . $search . '%');
        }
        
        // Filter by category
        if ($kategoriId) {
            $query->where('kategori_layanan_id', $kategoriId);
        }
        
        $formLayanans = $query->paginate(10);
        
        // Get all categories for filter dropdown
        $kategoriLayanans = KategoriLayanan::all();
        
        return view('admin.form-layanan.index', compact('formLayanans', 'kategoriLayanans', 'search', 'kategoriId'));
    }

    /**
     * Display services by category.
     */
    public function byCategory(Request $request, string $categoryId)
    {
        $kategoriId = $request->get('kategori_id');
        $kategori = KategoriLayanan::findOrFail($categoryId);
        $search = $request->get('search');
        
        $query = FormLayanan::with('kategoriLayanan')
            ->where('kategori_layanan_id', $categoryId);
            
        // Filter by search term
        if ($search) {
            $query->where('nama_layanan', 'like', '%' . $search . '%');
        }
        
        $formLayanans = $query->paginate(10);
        
        // Get all categories for filter dropdown
        $kategoriLayanans = KategoriLayanan::all();
        
        return view('admin.form-layanan.index', compact('formLayanans', 'kategori', 'kategoriLayanans', 'search', 'kategoriId'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $kategoriLayanans = KategoriLayanan::all();
        $selectedCategoryId = $request->get('kategori_id');
        return view('admin.form-layanan.create', compact('kategoriLayanans', 'selectedCategoryId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kategori_layanan_id' => 'required|string|exists:kategori_layanans,id',
            'nama_layanan' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:form_layanans,slug',
            'deskripsi' => 'nullable|string',
            'waktu_pelayanan' => 'nullable|string|max:255',
            'listinputan' => 'nullable|array',
            'listinputan.*.nama' => 'nullable|string|max:255',
            'listinputan.*.type' => 'nullable|string|max:255',
        ]);

        // Process listinputan to ensure WhatsApp field is always present
        if (isset($validatedData['listinputan'])) {
            $listinputan = $this->processListInputan($validatedData['listinputan']);
            $validatedData['listinputan'] = json_encode(array_values($listinputan));
        } else {
            // If no inputs provided, create WhatsApp field as default
            $validatedData['listinputan'] = json_encode([
                [
                    'nama' => 'whatsapp',
                    'type' => 'number'
                ]
            ]);
        }

        FormLayanan::create($validatedData);

        return redirect()->route('admin.form-layanan.index')
                        ->with('success', 'Form Layanan created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $formLayanan = FormLayanan::with('kategoriLayanan')->findOrFail($id);
        return view('admin.form-layanan.show', compact('formLayanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $formLayanan = FormLayanan::findOrFail($id);
        $kategoriLayanans = KategoriLayanan::all();
        return view('admin.form-layanan.edit', compact('formLayanan', 'kategoriLayanans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $formLayanan = FormLayanan::findOrFail($id);

        $validatedData = $request->validate([
            'kategori_layanan_id' => 'required|string|exists:kategori_layanans,id',
            'nama_layanan' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:form_layanans,slug,' . $id,
            'deskripsi' => 'nullable|string',
            'waktu_pelayanan' => 'nullable|string|max:255',
            'listinputan' => 'nullable|array',
            'listinputan.*.nama' => 'nullable|string|max:255',
            'listinputan.*.type' => 'nullable|string|max:255',
        ]);

        // Process listinputan to ensure WhatsApp field is always present
        if (isset($validatedData['listinputan'])) {
            $listinputan = $this->processListInputan($validatedData['listinputan']);
            $validatedData['listinputan'] = json_encode(array_values($listinputan));
        } else {
            // If no inputs provided, create WhatsApp field as default
            $validatedData['listinputan'] = json_encode([
                [
                    'nama' => 'whatsapp',
                    'type' => 'number'
                ]
            ]);
        }

        $formLayanan->update($validatedData);

        return redirect()->route('admin.form-layanan.index')
                        ->with('success', 'Form Layanan updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $formLayanan = FormLayanan::findOrFail($id);
        $formLayanan->delete();

        return redirect()->route('admin.form-layanan.index')
                        ->with('success', 'Form Layanan deleted successfully.');
    }
    
    /**
     * Process listinputan to ensure WhatsApp field is always present
     */
    private function processListInputan($listinputan)
    {
        // Create a new array to ensure proper indexing
        $processedInputs = [];
        
        // Always add WhatsApp field first
        $processedInputs[] = [
            'nama' => 'whatsapp',
            'type' => 'number'
        ];
        
        // Add other inputs, skipping any WhatsApp fields from user input
        foreach ($listinputan as $input) {
            // Skip if it's a WhatsApp field (we already added it)
            if (isset($input['nama']) && strtolower($input['nama']) === 'whatsapp') {
                continue;
            }
            
            // Add valid inputs
            if (isset($input['nama']) && !empty($input['nama'])) {
                $processedInputs[] = $input;
            }
        }
        
        return $processedInputs;
    }
}