<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Lab extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_th',
        'name_en',
        'building_th',
        'building_en',
        'description_th',
        'description_en',
        'image_path',
        'image_type',
        'order',
        'is_active',
    ];
    
    /**
     * Get the image URL attribute based on image type
     */
    public function getImageUrlAttribute()
    {
        if (!$this->image_path) {
            return null;
        }
        
        if ($this->image_type === 'local') {
            return Storage::url($this->image_path);
        } else {
            return $this->image_path; // For URL type, return as is
        }
    }
}