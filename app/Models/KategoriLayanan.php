<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class KategoriLayanan extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = Str::uuid()->toString();
            }
            
            // Generate slug from nama_kategori if not provided
            if (empty($model->slug)) {
                $slug = Str::slug($model->nama_kategori);
                // Check if slug already exists, if so, append ID
                $existingSlug = DB::table('kategori_layanans')->where('slug', $slug)->where('id', '!=', $model->{$model->getKeyName()})->exists();
                if ($existingSlug) {
                    $slug .= '-' . $model->{$model->getKeyName()};
                }
                $model->slug = $slug;
            }
        });
    }

    protected $fillable = [
        'nama_kategori',
        'slug'
    ];

    public function formLayanans()
    {
        return $this->hasMany(FormLayanan::class, 'kategori_layanan_id');
    }
}