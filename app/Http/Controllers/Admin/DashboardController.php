<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriLayanan;
use App\Models\FormLayanan;
use App\Models\Blog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $kategoriCount = KategoriLayanan::count();
        $formCount = FormLayanan::count();
        $blogCount = Blog::count();
        
        return view('admin.dashboard', compact('kategoriCount', 'formCount', 'blogCount'));
    }
}