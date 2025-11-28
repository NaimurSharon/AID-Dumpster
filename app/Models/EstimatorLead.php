<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstimatorLead extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'zip_code',
        'roof_size',
        'roof_type',
        'photos',
        'status',
        'notes'
    ];

    protected $casts = [
        'photos' => 'array'
    ];

    public function getStatusBadgeAttribute()
    {
        $statuses = [
            'new' => 'bg-primary',
            'contacted' => 'bg-info',
            'converted' => 'bg-success',
            'closed' => 'bg-secondary'
        ];

        return '<span class="badge ' . ($statuses[$this->status] ?? 'bg-secondary') . '">' . ucfirst($this->status) . '</span>';
    }

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    public function scopeContacted($query)
    {
        return $query->where('status', 'contacted');
    }

    public function scopeConverted($query)
    {
        return $query->where('status', 'converted');
    }
}