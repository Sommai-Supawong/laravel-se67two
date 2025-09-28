<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    protected $table = 'alumni';

    protected $fillable = [
        'name_th',
        'name_en',
        'position_th',
        'position_en',
        'company_th',
        'company_en',
        'role_th',
        'role_en',
        'image_path',
        'order',
        'is_active',
    ];
}