<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Service;

class DashboardController extends Controller
{
    public function contractorIndex()
    {
        $user = auth()->user();
        
        
        $upcomingBookings = Booking::where('user_id', $user->id)
            ->where('start_date', '>=', now())
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();
            
        $pastBookings = Booking::where('user_id', $user->id)
            ->where('start_date', '<', now())
            ->count();
            
        // For demo purposes - in a real app you'd track favorite services
        $favoriteServices = 3;
        
        $recentBookings = Booking::with('service')
            ->where('user_id', $user->id)
            ->where('start_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->take(5)
            ->get();
            
        $recommendedServices = Service::with('details')
            ->where('is_active', true)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('frontend.user.dashboard', compact(
            'upcomingBookings',
            'pastBookings',
            'favoriteServices',
            'recentBookings',
            'recommendedServices'
        ));
    }
}