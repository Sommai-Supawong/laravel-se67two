<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_th',
        'name_en',
        'position_th',
        'position_en',
        'bio_th',
        'bio_en',
        'image_path',
        'image_type',
        'order',
        'is_active',
    ];

    public function works()
    {
        return $this->hasMany(TeacherWork::class);
    }
    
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