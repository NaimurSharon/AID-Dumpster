<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'project_type',
        'location',
        'completion_date',
        'scope_of_work',
        'project_challenge',
        'project_solution',
        'project_result',
        'client_testimonial',
        'client_name',
        'map_embed_code',
        'before_image',
        'after_image',
        'featured_image',
        'video_url',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_featured',
        'order',
        'status'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('created_at', 'desc');
    }

    public function scopeRecent($query, $limit = 6)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    public function getScopeOfWorkAttribute($value)
    {
        if (!$value) return [];
        
        // Try to decode as JSON first, then fall back to string parsing
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded;
        }
        
        // If it's a string, try to parse as comma-separated
        return array_map('trim', explode(',', $value));
    }

    public function getCompletionDateFormattedAttribute()
    {
        return $this->completion_date ? $this->completion_date : 'Not specified';
    }

    public function getStatusLabelAttribute()
    {
        $statuses = [
            'completed' => 'Completed',
            'in_progress' => 'In Progress',
            'upcoming' => 'Upcoming'
        ];
        
        return $statuses[$this->status] ?? 'Unknown';
    }

    public function setScopeOfWorkAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['scope_of_work'] = json_encode($value);
        } else {
            $this->attributes['scope_of_work'] = $value;
        }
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
    public function hasBeforeAfterImages()
    {
        return !empty($this->before_image) && !empty($this->after_image);
    }

    public function hasTestimonial()
    {
        return !empty($this->client_testimonial);
    }

    public function hasProjectStory()
    {
        return !empty($this->project_challenge) || !empty($this->project_solution) || !empty($this->project_result);
    }

    public function getBreadcrumb()
    {
        return [
            ['title' => 'Home', 'url' => route('home')],
            ['title' => 'Projects', 'url' => route('projects.index')],
            ['title' => $this->title, 'url' => route('projects.show', $this->slug)]
        ];
    }

    public function getServiceName()
    {
        return $this->service ? $this->service->title : 'General';
    }
}