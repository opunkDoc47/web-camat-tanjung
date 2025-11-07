<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompanyProfile;
use Illuminate\Support\Facades\Storage;

class CompanyProfileController extends Controller
{
    /**
     * Display the company profile form.
     */
    public function index()
    {
        $companyProfile = CompanyProfile::first();
        return view('admin.company-profile.index', compact('companyProfile'));
    }

    /**
     * Update the company profile in storage.
     */
    public function update(Request $request)
    {
        $companyProfile = CompanyProfile::first();
        
        if (!$companyProfile) {
            $companyProfile = new CompanyProfile();
        }
        
        $validatedData = $request->validate([
            'nama_company' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'kabupaten_provinsi' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'no_telpon' => 'nullable|string|max:255',
            'no_wa' => 'nullable|string|max:255',
            'email' => 'nullable|string|email|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'jam_layanan' => 'nullable|array',
            'jam_layanan.*.hari' => 'nullable|string|max:255',
            'jam_layanan.*.jam' => 'nullable|string|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'facebook_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($companyProfile->logo) {
                Storage::delete($companyProfile->logo);
            }
            
            $validatedData['logo'] = $request->file('logo')->store('company-logos','public');
        }

        // Handle jam_layanan JSON data
        if ($request->has('jam_layanan')) {
            $jamLayanan = [];
            foreach ($request->jam_layanan as $item) {
                if (!empty($item['hari']) && !empty($item['jam'])) {
                    $jamLayanan[] = [
                        'hari' => $item['hari'],
                        'jam' => $item['jam']
                    ];
                }
            }
            $validatedData['jam_layanan'] = json_encode($jamLayanan);
        }

        $companyProfile->fill($validatedData);
        $companyProfile->save();

        return redirect()->route('admin.company-profile.index')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}