<?php

namespace App\Http\Controllers;

use App\Models\ConciergeRequest;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\ServiceCategory;
use Stichoza\GoogleTranslate\GoogleTranslate;
use App\Mail\NewConciergeRequestNotification;

class ConciergeRequestController extends Controller
{
    
    public function index(Request $request)
    {
    $search = $request->input('search');
    $status = $request->input('status', 'all');
    $budget = $request->input('budget', 'all');
    $date_from = $request->input('date_from');
    $date_to = $request->input('date_to');
    
    $requests = ConciergeRequest::query()
        ->when($search, function($query) use ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        })
        ->when($status !== 'all', function($query) use ($status) {
            $query->where('status', $status);
        })
        ->when($budget !== 'all', function($query) use ($budget) {
            if ($budget === 'flexible') {
                $query->where('budget_range', 'flexible');
            } else {
                $query->where('budget_range', $budget);
            }
        })
        ->when($date_from && $date_to, function($query) use ($date_from, $date_to) {
            $query->whereBetween('preferred_date', [$date_from, $date_to]);
        })
        ->when($date_from && !$date_to, function($query) use ($date_from) {
            $query->where('preferred_date', '>=', $date_from);
        })
        ->when($date_to && !$date_from, function($query) use ($date_to) {
            $query->where('preferred_date', '<=', $date_to);
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10)
        ->withQueryString();

    $budgetRanges = [
        'flexible' => 'Flexible Budget',
        '500-1000' => '$500 - $1,000',
        '1000-2500' => '$1,000 - $2,500',
        '2500-5000' => '$2,500 - $5,000',
        '5000+' => '$5,000+'
    ];

    return view('backend.concierge.index', compact(
        'requests', 
        'search',
        'status',
        'budget',
        'date_from',
        'date_to',
        'budgetRanges'
    ));
}
    
    public function show()
    {
        
        return view('frontend.service.concierge');
    }
    
    public function conciergeEsp()
    {   
        return view('frontend.service.concierge_esp');
    }
    
   public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|max:255',
            'phone'           => 'required|string|max:20',
            'preferred_date'  => 'nullable|date|after_or_equal:today',
            // 'guest_count'     => 'required|integer|min:1',
            // 'budget_range'    => 'required|string|max:50|in:flexible,500-1000,1000-2500,2500-5000,5000+',
            'requirements'    => 'required|string',
        ]);
    
        try {
            $conciergeRequest = ConciergeRequest::create([
                'name'           => $validated['name'],
                'email'          => $validated['email'],
                'phone'          => $validated['phone'],
                'preferred_date' => $validated['preferred_date'],
                // 'guest_count'    => (int)$validated['guest_count'],
                // 'budget_range'   => $validated['budget_range'],
                'requirements'   => $validated['requirements'],
                'status'         => 'pending', // Default status
            ]);
            
            \Mail::to(setting('contact_email'))->send(new NewConciergeRequestNotification($conciergeRequest));
    
            return back()->with('success', 'Your request has been submitted successfully.');
    
        } catch (\Exception $e) {
            \Log::error('Concierge request failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to submit your request. Please try again.');
        }
    }
    
    public function destroy($id)
    {
        $request = ConciergeRequest::findOrFail($id);
        $request->delete();
    
        return redirect()->route('admin.concierge.index')
            ->with('success', 'Request deleted successfully');
    }
}
