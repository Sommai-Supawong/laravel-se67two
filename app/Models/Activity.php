<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_th',
        'title_en',
        'description_th',
        'description_en',
        'image_path',
        'cover_image_path',
        'activity_date',
        'order',
        'is_active',
    ];

    protected $casts = [
        'activity_date' => 'date',
    ];
}