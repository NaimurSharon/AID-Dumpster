<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NavigationSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_text',
        'brand_text_color',
        'brand_highlight_text',
        'brand_highlight_color',
        'background_color',
        'scrolled_background_color',
        'button_background_color',
        'button_text_color',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}