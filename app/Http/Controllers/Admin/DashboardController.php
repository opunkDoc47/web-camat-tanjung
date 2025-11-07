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
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

    /**
     * Show the change password form
     *
     * @return \Illuminate\View\View
     */
    public function showChangePasswordForm()
    {
        return view('admin.change-password');
    }

    /**
     * Change the user's password
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        // Check if the current password is correct
        if (!Hash::check($request->current_password, Auth::user()->password)) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password saat ini tidak sesuai.',
                    'errors' => [
                        'current_password' => ['Password saat ini tidak sesuai.']
                    ]
                ]);
            }
            
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        // Update the password
        DB::table('users')
            ->where('id', Auth::id())
            ->update(['password' => Hash::make($request->new_password)]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Password berhasil diubah.'
            ]);
        }

        return back()->with('success', 'Password berhasil diubah.');
    }
}