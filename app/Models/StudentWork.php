<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentWork extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_th',
        'title_en',
        'description_th',
        'description_en',
        'student_names',
        'presented_at',
        'year',
        'image_path',
        'link',
        'order',
        'is_active',
    ];

    protected $casts = [
        'year' => 'integer',
    ];
}