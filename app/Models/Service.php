<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'parent_id',
        'full_description',
        'featured_image',
        'services_section_title',
        'services',
        'options_section_title',
        'roofing_options',
        'process_section_title',
        'process_content',
        'process_steps',
        'why_work_with_us',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'order',
        'is_featured',
        'is_active'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'services' => 'array',
        'roofing_options' => 'array',
        'process_steps' => 'array',
        'why_work_with_us' => 'array',
        'is_active' => 'boolean',
        'order' => 'integer'
    ];

    // Relationships
    public function parent()
    {
        return $this->belongsTo(Service::class, 'parent_id');
    }
    
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function children()
    {
        return $this->hasMany(Service::class, 'parent_id')->orderBy('order');
    }

    public function features()
    {
        return $this->hasMany(ServiceFeature::class)->orderBy('order');
    }

    public function serviceAreas()
    {
        return $this->belongsToMany(ServiceArea::class, 'service_area_services');
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeParentServices($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('title');
    }

    // Accessors
    public function getServicesAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function getRoofingOptionsAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function getProcessStepsAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function getWhyWorkWithUsAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    // Mutators
    public function setServicesAttribute($value)
    {
        $this->attributes['services'] = is_array($value) ? json_encode($value) : $value;
    }

    public function setRoofingOptionsAttribute($value)
    {
        $this->attributes['roofing_options'] = is_array($value) ? json_encode($value) : $value;
    }

    public function setProcessStepsAttribute($value)
    {
        $this->attributes['process_steps'] = is_array($value) ? json_encode($value) : $value;
    }

    public function setWhyWorkWithUsAttribute($value)
    {
        $this->attributes['why_work_with_us'] = is_array($value) ? json_encode($value) : $value;
    }

    public function setSlugAttribute($value)
    {
        if (empty($value)) {
            $this->attributes['slug'] = Str::slug($this->title);
        } else {
            $this->attributes['slug'] = Str::slug($value);
        }
    }

    // Helper Methods
    public function hasChildren()
    {
        return $this->children()->count() > 0;
    }

    public function getBreadcrumb()
    {
        $breadcrumb = [];
        $current = $this;
        
        while ($current) {
            $breadcrumb[] = [
                'title' => $current->title,
                'url' => route('services.show', $current->slug)
            ];
            $current = $current->parent;
        }
        
        $breadcrumb[] = [
            'title' => 'Services',
            'url' => route('services.index')
        ];
        
        $breadcrumb[] = [
            'title' => 'Home',
            'url' => route('home')
        ];
        
        return array_reverse($breadcrumb);
    }
}