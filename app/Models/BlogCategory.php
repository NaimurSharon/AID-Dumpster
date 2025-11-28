<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // <-- make sure you import this at the top


class BlogCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'language',
        'parent_id',
        'order',
    ];


    public function posts(): HasMany
    {
        return $this->hasMany(BlogPost::class, 'category_id');
    }
    
    /**
     * Relationship to parent category
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'parent_id');
    }

    /**
     * Relationship to child categories
     */
     public function children(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(BlogCategory::class, 'parent_id')->orderBy('order');
    }
    
    /**
     * Get all posts including those from child categories
     */
    public function allPosts(): HasManyThrough
    {
        return $this->hasManyThrough(
            BlogPost::class,
            BlogCategory::class,
            'parent_id', // Foreign key on categories table
            'category_id', // Foreign key on posts table
            'id', // Local key on parent categories
            'id' // Local key on child categories
        );
    }


  
    public function getUrlAttribute(): string
    {
        return route('blog.category', $this->slug);
    }
}