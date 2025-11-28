<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConciergeRequest extends Model
{
    // Explicitly specify the database table name
    protected $table = 'concierge_requests';

    // Allow mass assignment for these fields
    protected $fillable = [
        'name',
        'email',
        'phone',
        'preferred_date',
        'guest_count',
        'budget_range',
        'requirements',
        'status',
    ];
}
