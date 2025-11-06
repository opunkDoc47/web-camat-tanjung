<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriLayanan;
use App\Models\FormLayanan;
use App\Models\Blog;
use App\Models\AjuanMasyarakat;
use App\Models\Document;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $kategoriCount = KategoriLayanan::count();
        $formCount = FormLayanan::count();
        $blogCount = Blog::count();
        $ajuanCount = AjuanMasyarakat::count();
        $newAjuanCount = AjuanMasyarakat::where('status', 'baru')->count();
        $documentCount = Document::count();
        $galleryCount = Gallery::count();
        $userCount = User::count();
        
        // Get recent ajuan for the table
        $recentAjuan = AjuanMasyarakat::with('formLayanan')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'kategoriCount', 
            'formCount', 
            'blogCount', 
            'ajuanCount', 
            'newAjuanCount',
            'documentCount', 
            'galleryCount', 
            'userCount',
            'recentAjuan'
        ));
    }
}