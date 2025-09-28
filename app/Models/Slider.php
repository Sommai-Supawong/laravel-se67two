<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Slider extends Model
{
    protected $fillable = [
        'title',
        'image_path',
        'image_type',
        'url',
        'order',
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
