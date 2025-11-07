<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AjuanMasyarakat extends Model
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
            
            // Generate unique code if not provided
            if (empty($model->code)) {
                $model->code = 'AJUAN-' . strtoupper(Str::random(8));
            }
        });
    }

    protected $fillable = [
        'form_layanan_id',
        'code',
        'hasil_form_inputan',
        'status',
        'alasan',
        'file_path'
    ];

    protected $casts = [
        'hasil_form_inputan' => 'array'
    ];

    public function formLayanan()
    {
        return $this->belongsTo(FormLayanan::class, 'form_layanan_id');
    }
    
    public function getStatusLabelAttribute()
    {
        $statuses = [
            'baru' => 'Baru',
            'proses' => 'Dalam Proses',
            'tolak' => 'Ditolak',
            'setujui' => 'Disetujui'
        ];
        
        return $statuses[$this->status] ?? ucfirst($this->status);
    }
    
    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            'baru' => 'bg-blue-100 text-blue-800',
            'proses' => 'bg-yellow-100 text-yellow-800',
            'tolak' => 'bg-red-100 text-red-800',
            'setujui' => 'bg-green-100 text-green-800'
        ];
        
        return $classes[$this->status] ?? 'bg-gray-100 text-gray-800';
    }
    
    /**
     * Get the file information for a specific form field
     */
    public function getFileInfo($fieldName)
    {
        if (!is_array($this->hasil_form_inputan) || !isset($this->hasil_form_inputan[$fieldName])) {
            return null;
        }
        
        $value = $this->hasil_form_inputan[$fieldName];
        
        // Check if this is a file path
        if (is_string($value) && (strpos($value, 'form_files/') === 0)) {
            $fileName = basename($value);
            return [
                'path' => $value,
                'name' => $fileName,
                'url' => asset('storage/' . $value)
            ];
        }
        
        return null;
    }
}