<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_company',
        'deskripsi',
        'kabupaten_provinsi',
        'alamat',
        'no_telpon',
        'no_wa',
        'email',
        'logo',
        'jam_layanan',
        'instagram_url',
        'facebook_url',
        'youtube_url',
    ];
}