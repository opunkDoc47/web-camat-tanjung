<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $type = $request->get('type');
        
        $query = Blog::with('category');
        
        if ($search) {
            $query->where('title', 'like', '%' . $search . '%');
        }
        
        if ($type) {
            $query->where('type', $type);
        }
        
        $blogs = $query->latest()->paginate(10);
        
        return view('admin.blog.index', compact('blogs', 'search', 'type'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.blog.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:Berita,Pengumuman',
            'slug' => 'nullable|string|unique:blogs,slug',
            'excerpt' => 'required|string',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        

        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image')->store('blog-images', 'public');
        }

        $validatedData['status'] = $request->boolean('status');

        Blog::create($validatedData);

        return redirect()->route('admin.blog.index')
                        ->with('success', 'Blog created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $blog = Blog::with('category')->findOrFail($id);
        return view('admin.blog.show', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $blog = Blog::with('comments')->findOrFail($id);
        $categories = Category::all();
        return view('admin.blog.edit', compact('blog', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $blog = Blog::findOrFail($id);

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:Berita,Pengumuman',
            'slug' => 'nullable|string|unique:blogs,slug,' . $id,
            'excerpt' => 'required|string',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $validatedData['image'] = $request->file('image')->store('blog-images', 'public');
        }

        $validatedData['status'] = $request->boolean('status') ? 1 : 0;

        $blog->update($validatedData);

        return redirect()->route('admin.blog.index')
                        ->with('success', 'Blog updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $blog = Blog::findOrFail($id);
        
        // Delete image if exists
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }
        
        $blog->delete();

        return redirect()->route('admin.blog.index')
                        ->with('success', 'Blog deleted successfully.');
    }
    
    /**
     * Remove the specified comment from storage.
     */
    public function destroyComment(string $id)
    {
        $comment = \App\Models\Comment::findOrFail($id);
        $comment->delete();
        
        return redirect()->back()->with('success', 'Comment deleted successfully.');
    }
}
