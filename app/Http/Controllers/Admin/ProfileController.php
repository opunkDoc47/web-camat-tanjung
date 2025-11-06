<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = Profile::query();
        
        if ($search) {
            $query->where('title', 'like', '%' . $search . '%');
        }
        
        $profiles = $query->latest()->paginate(10);
        
        return view('admin.profile.index', compact('profiles', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.profile.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:profiles,slug',
            'short_description' => 'required|string',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if (empty($validatedData['slug'])) {
            $validatedData['slug'] = Str::slug($validatedData['title']);
        }

        if ($request->hasFile('thumbnail')) {
            $validatedData['thumbnail'] = $request->file('thumbnail')->store('profile-thumbnails', 'public');
        }

        Profile::create($validatedData);

        return redirect()->route('admin.profile.index')
                        ->with('success', 'Profile created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Profile $profile)
    {
        return view('admin.profile.show', compact('profile'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Profile $profile)
    {
        return view('admin.profile.edit', compact('profile'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Profile $profile)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:profiles,slug,' . $profile->id,
            'short_description' => 'required|string',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if (empty($validatedData['slug'])) {
            $validatedData['slug'] = Str::slug($validatedData['title']);
        }

        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail if exists
            if ($profile->thumbnail) {
                Storage::disk('public')->delete($profile->thumbnail);
            }
            $validatedData['thumbnail'] = $request->file('thumbnail')->store('profile-thumbnails', 'public');
        }

        $profile->update($validatedData);

        return redirect()->route('admin.profile.index')
                        ->with('success', 'Profile updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Profile $profile)
    {
        // Delete thumbnail if exists
        if ($profile->thumbnail) {
            Storage::disk('public')->delete($profile->thumbnail);
        }
        
        $profile->delete();

        return redirect()->route('admin.profile.index')
                        ->with('success', 'Profile deleted successfully.');
    }
}