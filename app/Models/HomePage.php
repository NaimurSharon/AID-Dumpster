<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HomePage extends Model
{
    use HasFactory;

    // Table name (if it doesn't match the plural convention "home_pages")
    protected $table = 'home_page';

    // Primary key (if it's not 'id')
    protected $primaryKey = 'id';

    // Disable timestamps if your table doesn't have created_at / updated_at
    public $timestamps = false;

    // Mass assignable columns
    protected $fillable = [
        'lang',
        'hero_title',
        'hero_subtitle',
        'hero_button_text',
        'hero_background_image',
        'residential_title',
        'residential_description',
        'residential_button_text',
        'residential_image',
        'commercial_title',
        'commercial_description',
        'commercial_button_text',
        'commercial_image',
        'how_we_work_title',
        'how_we_work_subtitle',
        'process_items',
        'how_we_work_button_text',
        'areas_serve_title',
        'areas_serve_subtitle',
        'areas_list',
        'areas_additional_text',
        'why_work_title',
        'why_work_subtitle',
        'features',
        'why_work_button_text',
        'warranty_title',
        'warranty_content',
        'warranty_badge_text',
        'warranty_background_image',
        'gallery_title',
        'gallery_subtitle',
        'gallery_items',
        'gallery_button_text',
        'faq_title',
        'faq_subtitle',
        'faq_items',
        'estimator_title',
        'estimator_subtitle',
        'estimator_form_title',
        'estimator_image',
        'estimator_button_text',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'process_items' => 'array',
        'areas_list' => 'array',
        'features' => 'array',
        'gallery_items' => 'array',
        'faq_items' => 'array',
    ];

    // Relationship with partners
    public function partners(): HasMany
    {
        return $this->hasMany(Partner::class, 'home_page_id');
    }
}