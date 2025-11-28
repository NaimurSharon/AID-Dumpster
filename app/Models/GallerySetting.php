<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GallerySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'button_text',
        'button_link',
        'items_per_row',
        'featured_image',
        'show_category_filter',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_category_filter' => 'boolean',
    ];
}