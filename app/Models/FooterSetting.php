<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FooterSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'background_image',
        'background_color',
        'text_color',
        'link_color',
        'link_hover_color',
        'copyright_text',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    // Accessors
    public function getCopyrightTextFormattedAttribute()
    {
        return str_replace('[year]', date('Y'), $this->copyright_text);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}