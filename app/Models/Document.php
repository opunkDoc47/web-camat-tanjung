<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute; 

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'file',
    ];

    protected function formattedSize(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                // Pastikan kolom 'file_size' ada dan valid
                $bytes = $attributes['file_size'] ?? 0;

                if ($bytes <= 0) {
                    return '0 B';
                }

                $units = ['B', 'KB', 'MB', 'GB', 'TB'];
                $i = (int) floor(log($bytes, 1024));
                $i = min($i, count($units) - 1); // Cegah index out of range

                $size = $bytes / pow(1024, $i);

                return round($size, 2) . ' ' . $units[$i];
            }
        );
}

    

    
}


