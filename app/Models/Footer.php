<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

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
    
    /**
     * Get the first footer record with caching
     */
    public static function getFirstWithCache()
    {
        return Cache::remember('footer_data', 3600, function () {
            return self::first();
        });
    }
    
    /**
     * Clear the cached footer data
     */
    public static function clearCache()
    {
        Cache::forget('footer_data');
    }
    
    /**
     * Override the save method to clear cache after saving
     */
    public function save(array $options = [])
    {
        $result = parent::save($options);
        
        if ($result) {
            self::clearCache();
        }
        
        return $result;
    }
    
    /**
     * Override the update method to clear cache after updating
     */
    public function update(array $attributes = [], array $options = [])
    {
        $result = parent::update($attributes, $options);
        
        if ($result) {
            self::clearCache();
        }
        
        return $result;
    }
}
