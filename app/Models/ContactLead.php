<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactLead extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email', 
        'phone',
        'city',
        'project_type',
        'message',
        'status',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Status constants
    const STATUS_NEW = 'new';
    const STATUS_CONTACTED = 'contacted';
    const STATUS_QUOTED = 'quoted';
    const STATUS_CLOSED = 'closed';

    // Project type options
    public static function getProjectTypes()
    {
        return [
            'residential_roofing' => 'Residential Roofing',
            'commercial_roofing' => 'Commercial Roofing',
            'roof_repair' => 'Roof Repair',
            'roof_replacement' => 'Roof Replacement',
            'roof_inspection' => 'Roof Inspection',
            'emergency_repair' => 'Emergency Repair',
            'other' => 'Other'
        ];
    }

    // Urgency options
    public static function getUrgencyOptions()
    {
        return [
            'immediate' => 'Immediate (Within 24 hours)',
            'urgent' => 'Urgent (Within 1 week)',
            'soon' => 'Soon (Within 2 weeks)',
            'planning' => 'Planning (Future project)'
        ];
    }

    // Budget range options
    public static function getBudgetRanges()
    {
        return [
            'under_5000' => 'Under $5,000',
            '5000_10000' => '$5,000 - $10,000',
            '10000_20000' => '$10,000 - $20,000',
            '20000_50000' => '$20,000 - $50,000',
            'over_50000' => 'Over $50,000',
            'not_sure' => 'Not Sure'
        ];
    }

    // Best time to contact options
    public static function getContactTimes()
    {
        return [
            'morning' => 'Morning (8AM - 12PM)',
            'afternoon' => 'Afternoon (12PM - 5PM)',
            'evening' => 'Evening (5PM - 8PM)',
            'weekend' => 'Weekend',
            'anytime' => 'Anytime'
        ];
    }

    // Heard about us options
    public static function getHeardAboutOptions()
    {
        return [
            'google' => 'Google Search',
            'referral' => 'Friend/Family Referral',
            'social_media' => 'Social Media',
            'previous_customer' => 'Previous Customer',
            'drive_by' => 'Saw Your Work',
            'other' => 'Other'
        ];
    }
}