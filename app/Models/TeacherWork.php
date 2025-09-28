<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherWork extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'title_th',
        'title_en',
        'description_th',
        'description_en',
        'image_path',
        'link',
        'work_date',
        'order',
        'is_active',
    ];

    protected $casts = [
        'work_date' => 'date',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}