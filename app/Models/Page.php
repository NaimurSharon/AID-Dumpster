<?php
// app/Models/Page.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'slug',
        'content',
        'meta_title',
        'meta_description',
        'keywords',
        'meta_image'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public static function types()
    {
        return [
            'page' => 'Regular Page',
            'contact' => 'Contact Page',
            // 'home' => 'Home Page',
            'about-us' => 'About Us',
            'detail' => 'Website Detail Page',
            // Add more page types as needed
        ];
    }
}