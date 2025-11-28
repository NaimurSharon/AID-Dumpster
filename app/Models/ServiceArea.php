<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ServiceArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'county',
        'state',
        'description',
        'featured_image',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    // Relationships
    public function services()
    {
        return $this->belongsToMany(Service::class, 'service_area_services');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('name');
    }

    public function scopeByState($query, $state = 'RI')
    {
        return $query->where('state', $state);
    }

    // Mutators
    public function setSlugAttribute($value)
    {
        if (empty($value)) {
            $this->attributes['slug'] = Str::slug($this->name);
        } else {
            $this->attributes['slug'] = Str::slug($value);
        }
    }

    // Helper Methods
    public function getFullLocationAttribute()
    {
        $parts = [];
        if ($this->name) $parts[] = $this->name;
        if ($this->county) $parts[] = $this->county . ' County';
        if ($this->state) $parts[] = $this->state;
        
        return implode(', ', $parts);
    }

    public function hasServices()
    {
        return $this->services()->count() > 0;
    }

    public function getBreadcrumb()
    {
        return [
            ['title' => 'Home', 'url' => route('home')],
            ['title' => 'Service Areas', 'url' => route('service-areas.index')],
            ['title' => $this->name, 'url' => route('service-areas.show', $this->slug)]
        ];
    }
}