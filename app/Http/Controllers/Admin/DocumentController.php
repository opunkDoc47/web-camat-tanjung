<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = Document::query();
        
        if ($search) {
            $query->where('title', 'like', '%' . $search . '%');
        }
        
        $documents = $query->latest()->paginate(10);
        
        return view('admin.document.index', compact('documents', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.document.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf|max:10240', // 10MB max, PDF only
        ]);

        if ($request->hasFile('file')) {
            $validatedData['file'] = $request->file('file')->store('documents', 'public');
        }

        Document::create($validatedData);

        return redirect()->route('admin.document.index')
                        ->with('success', 'Document created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document)
    {
        return view('admin.document.show', compact('document'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Document $document)
    {
        return view('admin.document.edit', compact('document'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Document $document)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:pdf|max:10240', // 10MB max, PDF only
        ]);

        if ($request->hasFile('file')) {
            // Delete old file if exists
            if ($document->file) {
                Storage::disk('public')->delete($document->file);
            }
            $validatedData['file'] = $request->file('file')->store('documents', 'public');
        }

        $document->update($validatedData);

        return redirect()->route('admin.document.index')
                        ->with('success', 'Document updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document)
    {
        // Delete file if exists
        if ($document->file) {
            Storage::disk('public')->delete($document->file);
        }
        
        $document->delete();

        return redirect()->route('admin.document.index')
                        ->with('success', 'Document deleted successfully.');
    }
    
    /**
     * Download the specified document.
     */
    public function download(Document $document)
    {
        if (!$document->file) {
            return redirect()->back()->with('error', 'File not found.');
        }
        
        return Storage::disk('public')->download($document->file, $document->title);
    }
}