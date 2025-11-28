<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable; 
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
        'member_id',
        'provider_id',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

     protected $casts = [
         'email_verified_at' => 'datetime',
     ];
 
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    public function member()
    {
        return $this->hasOne(Member::class, 'id', 'member_id');
    }
    
    // In User.php model
    public function connects()
    {
        return $this->hasOne(Connect::class);
    }
        
    public function provider()
    {
        return $this->hasOne(Provider::class, 'id', 'member_id');
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    // In User model
    public function contractorProfile()
    {
        return $this->hasOne(ContractorProfile::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function messagesSent()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function messagesReceived()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function credits()
    {
        return $this->hasMany(Credit::class);
    }

    public function isAdmin()
    {
        return $this->role == 'admin';
    }

    public function isContractor()
    {
        // dd($this->roles());
        return $this->role == 'contractor';
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'user_id');
    }

    public function contractorBookings()
    {
        return $this->hasMany(Booking::class, 'contractor_id');
    }

    public function totalBookingsCount()
    {
        return $this->contractorBookings()
            ->where('status', Booking::STATUS_COMPLETED)
            ->count();
    }
    
    // Add these to your existing User model (app/Models/User.php)

    public function subscriptions()
    {
        return $this->hasMany(MembershipSubscription::class);
    }
    
    public function activeSubscription()
    {
        return $this->subscriptions()
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->latest()
            ->first();
    }
    
    public function hasActiveSubscription(): bool
    {
        return (bool) $this->activeSubscription();
    }
    
    public function hasFeature(string $feature): bool
    {
        if ($this->isAdmin()) {
            return true;
        }
    
        $subscription = $this->activeSubscription();
        
        if (!$subscription) {
            return false;
        }
        
        return $subscription->plan->hasFeature($feature);
    }
    
    public function subscribedToPlan($planId): bool
    {
        return $this->subscriptions()
            ->where('plan_id', $planId)
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->exists();
    }

}
