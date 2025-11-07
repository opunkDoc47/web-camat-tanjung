<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\KategoriLayanan;
use App\Models\FormLayanan;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Document;
use App\Models\Gallery;
use App\Models\Profile;
use App\Models\CompanyProfile;
use App\Models\AjuanMasyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FrontendController extends Controller
{
    /**
     * Display the home page.
     */
    public function home()
    {
        $kategoriLayanans = KategoriLayanan::all();
        $recentBlogs = Blog::with('category')->published()->latest()->limit(3)->get();
        $recentDocuments = Document::latest()->limit(8)->get();
        $recentGalleries = Gallery::latest()->limit(8)->get();
        $documentsFinished= AjuanMasyarakat::where('status', 'setujui')->count();
        $companyProfile = CompanyProfile::first();
        return view('frontend.index', compact('kategoriLayanans', 'recentBlogs', 'recentDocuments', 'recentGalleries', 'documentsFinished', 'companyProfile'));
    }
    
    /**
     * Display all services with search functionality.
     */
    public function allLayanan(Request $request)
    {
        $search = $request->get('search');
        $ajax = $request->get('ajax');
        
        $query = FormLayanan::with('kategoriLayanan');
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_layanan', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }
        
        $formLayanans = $query->paginate(12);
        
        // Preserve search parameter in pagination links
        $formLayanans->appends(['search' => $search]);
        
        $kategoriLayanans = KategoriLayanan::all();
        
        // If it's an AJAX request, return only the services list partial
        if ($ajax) {
            return view('frontend.partials.services-list', compact('formLayanans'));
        }
        
        return view('frontend.all-layanan', compact('formLayanans', 'kategoriLayanans', 'search'));
    }

    /**
     * Display services by category using slug.
     */
    public function layananByCategorySlug(string $categorySlug)
    {
        $kategori = KategoriLayanan::where('slug', $categorySlug)->firstOrFail();
        $formLayanans = FormLayanan::where('kategori_layanan_id', $kategori->id)
            ->paginate(9);
        
        $kategoriLayanans = KategoriLayanan::all();
        
        return view('frontend.layanan-by-category', compact('kategori', 'formLayanans', 'kategoriLayanans'));
    }

    /**
     * Display service detail using slug.
     */
    public function layananDetailBySlug(string $slug)
    {
        $formLayanan = FormLayanan::with('kategoriLayanan')->where('slug', $slug)->firstOrFail();
        $kategoriLayanans = KategoriLayanan::all();
        
        return view('frontend.layanan-detail', compact('formLayanan', 'kategoriLayanans'));
    }
    
    /**
     * Display the check status page.
     */
    public function checkStatus()
    {
        $kategoriLayanans = KategoriLayanan::all();
        return view('frontend.check-status', compact('kategoriLayanans'));
    }
    
    /**
     * Display all blogs with search functionality.
     */
    public function blogIndex(Request $request)
    {
        
        $kategoriLayanans = KategoriLayanan::all();
        $search = $request->get('search');
        $type = $request->get('type');
        
        $query = Blog::with('category')->published();
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('excerpt', 'like', '%' . $search . '%');
            });
        }
        
        if ($type) {
            $query->where('type', $type);
        }
        
        $blogs = $query->latest()->paginate(6);
        
        // Preserve search parameter in pagination links
        $blogs->appends(['search' => $search, 'type' => $type]);
        
        $categories = Category::all();
        
        return view('frontend.blog.index', compact('blogs', 'categories', 'search', 'type', 'kategoriLayanans'));
    }
    
    /**
     * Display blogs by category.
     */
    public function blogByCategory(string $categorySlug)
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();
        $kategoriLayanans = KategoriLayanan::all();
        $categories = Category::all();
        
        $blogs = Blog::with('category')
            ->where('category_id', $category->id)
            ->published()
            ->latest()
            ->paginate(6);
        
        return view('frontend.blog.category', compact('category', 'categories', 'blogs', 'kategoriLayanans'));
    }
    
    /**
     * Display a single blog post.
     */
    public function blogShow(string $slug)
    {
        $blog = Blog::with('category', 'comments')->where('slug', $slug)->firstOrFail();
        $kategoriLayanans = KategoriLayanan::all();
        $categories = Category::all();
        
        // Get related blogs (same category, excluding current blog)
        $relatedBlogs = Blog::where('category_id', $blog->category_id)
            ->where('id', '!=', $blog->id)
            ->published()
            ->latest()
            ->limit(5)
            ->get();
        
        // If not enough related blogs, get recent blogs from other categories
        if ($relatedBlogs->count() < 3) {
            $additionalBlogs = Blog::where('id', '!=', $blog->id)
                ->published()
                ->latest()
                ->limit(5)
                ->get();
            
            $relatedBlogs = $relatedBlogs->merge($additionalBlogs)->unique('id')->take(5);
        }
        
        return view('frontend.blog.show', compact('blog', 'categories', 'kategoriLayanans', 'relatedBlogs'));
    }
    
    /**
     * Store a new comment for a blog post.
     */
    public function blogCommentStore(Request $request, string $slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'comment' => 'required|string',
        ]);
        
        $validatedData['blog_id'] = $blog->id;
        
        Comment::create($validatedData);
        
        return redirect()->back()->with('success', 'Komentar Anda telah berhasil dikirim dan akan segera ditampilkan setelah moderasi.');
    }
    
    /**
     * Display all documents.
     */
    public function documentIndex(Request $request)
    {
        $kategoriLayanans = KategoriLayanan::all();
        $search = $request->get('search');
        
        $query = Document::query();
        
        if ($search) {
            $query->where('title', 'like', '%' . $search . '%');
        }
        
        $documents = $query->latest()->paginate(12);
        
        return view('frontend.document.index', compact('documents', 'search', 'kategoriLayanans'));
    }
    
    /**
     * Download a document.
     */
    public function documentDownload($documentId)
    {
        $document = Document::findOrFail($documentId);

        // Pastikan file ada
        if (!$document->file) {
            return redirect()->back()->with('error', 'File not found.');
        }

        // Path ke file di storage
        $filePath = storage_path('app/public/' . $document->file);

        // Pastikan file benar-benar ada di storage
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File not found in storage.');
        }

        // Unduh file
        return response()->download($filePath, basename($document->file));
    }

    /**
     * Display all gallery items.
     */
    public function galleryIndex(Request $request)
    {
        $kategoriLayanans = KategoriLayanan::all();
        $search = $request->get('search');
        
        $query = Gallery::query();
        
        if ($search) {
            $query->where('title', 'like', '%' . $search . '%');
        }
        
        $galleries = $query->latest()->paginate(12);
        
        return view('frontend.gallery.index', compact('galleries', 'search', 'kategoriLayanans'));
    }
    
    /**
     * Display all profiles.
     */
    public function profileIndex()
    {
        $kategoriLayanans = KategoriLayanan::all();
        $profiles = Profile::all();
        
        return view('frontend.profile.index', compact('profiles', 'kategoriLayanans'));
    }
    
    /**
     * Display a specific profile by slug.
     */
    public function profileShow($slug)
    {
        $kategoriLayanans = KategoriLayanan::all();
        $profile = Profile::where('slug', $slug)->firstOrFail();
        
        return view('frontend.profile.show', compact('profile', 'kategoriLayanans'));
    }
}