<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
    protected $fillable = [
        'program_description_th',
        'program_description_en',
        'contact_address_th',
        'contact_address_en',
        'contact_phone',
        'contact_email',
        'background_color',
        'text_color',
        'social_links',
        'quick_links',
        'statistics',
        'copyright_th',
        'copyright_en',
    ];

    protected $casts = [
        'social_links' => 'array',
        'quick_links' => 'array',
        'statistics' => 'array',
    ];
}
