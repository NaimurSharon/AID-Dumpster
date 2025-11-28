<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    use HasFactory;
    
    protected $table = 'about_page';

    protected $fillable = [
        'title',
        'intro',
        'content',
        'hero_image',
        'mission_image',
        'serve_image',
        'services',
        'why_different',
        'who_we_are',
        'our_experience',
        'our_vision',
        'our_values',
        'footer_text'
    ];

    protected $casts = [
        'services' => 'array',
        'why_different' => 'array',
        'who_we_are' => 'array',
        'our_values' => 'array',
        'our_vision' => 'array',
        'our_experience' => 'array',
        'footer_text' => 'array'
    ];

    // Add accessors to handle the JSON data
    public function getWhyDifferentAttribute($value)
    {
        return is_array($value) ? $value : json_decode($value, true) ?? [];
    }

    public function getServicesAttribute($value)
    {
        return is_array($value) ? $value : json_decode($value, true) ?? ['title' => '', 'items' => []];
    }

    public function getWhoWeAreAttribute($value)
    {
        return is_array($value) ? $value : json_decode($value, true) ?? ['title' => '', 'content' => ''];
    }
    
    public function getOurExperience($value)
    {
        return is_array($value) ? $value : json_decode($value, true) ?? ['title' => '', 'content' => ''];
    }
    
    public function getOurVision($value)
    {
        return is_array($value) ? $value : json_decode($value, true) ?? ['title' => '', 'content' => ''];
    }
    
    public function getOurValues($value)
    {
        return is_array($value) ? $value : json_decode($value, true) ?? ['title' => '', 'content' => ''];
    }

    public function getFooterTextAttribute($value)
    {
        return is_array($value) ? $value : json_decode($value, true) ?? ['quote' => '', 'content' => ''];
    }
}