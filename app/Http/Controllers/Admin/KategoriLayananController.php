<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriLayanan;
use Illuminate\Http\Request;

class KategoriLayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = KategoriLayanan::query();
        
        if ($search) {
            $query->where('nama_kategori', 'like', '%' . $search . '%');
        }
        
        $kategoriLayanans = $query->paginate(10);
        
        return view('admin.kategori-layanan.index', compact('kategoriLayanans', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kategori-layanan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:kategori_layanans,slug',
        ]);

        KategoriLayanan::create($validatedData);

        return redirect()->route('admin.kategori-layanan.index')
                        ->with('success', 'Kategori Layanan created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kategoriLayanan = KategoriLayanan::findOrFail($id);
        return view('admin.kategori-layanan.edit', compact('kategoriLayanan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kategoriLayanan = KategoriLayanan::findOrFail($id);

        $validatedData = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:kategori_layanans,slug,' . $id,
        ]);

        $kategoriLayanan->update($validatedData);

        return redirect()->route('admin.kategori-layanan.index')
                        ->with('success', 'Kategori Layanan updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kategoriLayanan = KategoriLayanan::findOrFail($id);
        $kategoriLayanan->delete();

        return redirect()->route('admin.kategori-layanan.index')
                        ->with('success', 'Kategori Layanan deleted successfully.');
    }
}