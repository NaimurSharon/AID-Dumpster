<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HowToTip extends Model
{
    use HasFactory;

    protected $fillable = [
        'author_id',
        'title',
        'content',
        'category_id',
        'status'
    ];

    public function author()
    {
        return $this->belongsTo(ContractorProfile::class, 'author_id');
    }

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class);
    }
}