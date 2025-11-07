<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriLayananController;
use App\Http\Controllers\Admin\FormLayananController;
use App\Http\Controllers\Admin\AjuanMasyarakatController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\AjuanMasyarakatController as FrontendAjuanMasyarakatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Frontend Routes
Route::get('/', [FrontendController::class, 'home'])->name('frontend.home');
Route::get('/layanan', [FrontendController::class, 'allLayanan'])->name('frontend.layanan.all');
Route::get('/layanan/category/{categorySlug}', [FrontendController::class, 'layananByCategorySlug'])->name('frontend.layanan.by-category-slug');
Route::get('/layanan/{slug}', [FrontendController::class, 'layananDetailBySlug'])->name('frontend.layanan.detail-by-slug');
Route::post('/layanan/{slug}/ajuan', [FrontendAjuanMasyarakatController::class, 'store'])->name('frontend.ajuan.store');
Route::get('/ajuan', [FrontendAjuanMasyarakatController::class, 'showByCode'])->name('frontend.ajuan.check-status');
Route::get('/ajuan/{code}', [FrontendAjuanMasyarakatController::class, 'showByCode'])->name('frontend.ajuan.show-by-code');
Route::get('/ajuan/{code}/download', [FrontendAjuanMasyarakatController::class, 'downloadFile'])->name('frontend.ajuan.download-file');

// Blog Routes
Route::get('/blog', [FrontendController::class, 'blogIndex'])->name('frontend.blog.index');
Route::get('/blog/category/{categorySlug}', [FrontendController::class, 'blogByCategory'])->name('frontend.blog.category');
Route::get('/blog/{slug}', [FrontendController::class, 'blogShow'])->name('frontend.blog.show');
Route::post('/blog/{slug}/comment', [FrontendController::class, 'blogCommentStore'])->name('frontend.blog.comment.store');

// Document Routes
Route::get('/documents', [FrontendController::class, 'documentIndex'])->name('frontend.document.index');
Route::get('/documents/{id}', [FrontendController::class, 'documentDownload'])->name('frontend.document.download');

// Gallery Routes
Route::get('/gallery', [FrontendController::class, 'galleryIndex'])->name('frontend.gallery.index');

// Profile Routes
Route::get('/profile', [FrontendController::class, 'profileIndex'])->name('frontend.profile.index');
Route::get('/profile/{slug}', [FrontendController::class, 'profileShow'])->name('frontend.profile.show');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('kategori-layanan', KategoriLayananController::class);
    Route::resource('form-layanan', FormLayananController::class);
    Route::resource('ajuan-masyarakat', AjuanMasyarakatController::class);
    Route::resource('blog', BlogController::class);
    Route::resource('category', CategoryController::class);
    Route::resource('document', DocumentController::class);
    Route::resource('gallery', GalleryController::class);
    Route::resource('profile', ProfileController::class);
    
    // Company Profile Routes
    Route::get('/company-profile', [CompanyProfileController::class, 'index'])->name('company-profile.index');
    Route::put('/company-profile', [CompanyProfileController::class, 'update'])->name('company-profile.update');
    
    // Comment management route
    Route::delete('/comments/{id}', [BlogController::class, 'destroyComment'])->name('comments.destroy');
    
    // Additional routes for ajuan masyarakat
    Route::get('/ajuan-masyarakat/{id}/download-file', [AjuanMasyarakatController::class, 'downloadFile'])->name('ajuan-masyarakat.download-file');
    
    // Additional route for showing form layanan by category
    Route::get('/form-layanan/category/{categoryId}', [FormLayananController::class, 'byCategory'])->name('form-layanan.by-category');
    
    // Document download route
    Route::get('/document/{document}/download', [DocumentController::class, 'download'])->name('document.download');
    
    // Change password routes
    Route::get('/change-password', [DashboardController::class, 'showChangePasswordForm'])->name('change-password');
    Route::post('/change-password', [DashboardController::class, 'changePassword'])->name('change-password.post');
});