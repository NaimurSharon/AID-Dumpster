<?php

namespace App\Http\Controllers;

use App\Models\ContactLead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * Display the contact page.
     */
    public function index()
    {
        return view('frontend.contact');
    }
    
    /**
     * Store a new contact lead.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'nullable|string',
        ]);

       if ($validator->fails()) {
            $errorMessages = implode(' ', $validator->errors()->all());
            return back()
                ->withInput()
                ->with('error', 'Please fix the errors below: ' . $errorMessages);
        }


        try {
            // Combine first and last name
            $fullName = $request->first_name . ' ' . $request->last_name;

            $contactLead = ContactLead::create([
                'name' => $fullName,
                'email' => $request->email,
                'phone' => $request->phone,
                'message' => $request->message,
                'project_type' => 'General Inquiry', // Default since not in form
                'city' => 'Not specified', // Default since not in form
                'status' => ContactLead::STATUS_NEW
            ]);

            // Here you can add email notification logic
            // $this->sendNotificationEmail($contactLead);

            
           return back()->with('success', 'Thank you for your message! We will contact you within 24 hours.');

        } catch (\Exception $e) {
            return back()->with('error', 'There was an error submitting your message. Please try again.');
        }
    }
    
    public function adminIndex(Request $request)
    {
        $query = ContactLead::query();
        
        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $leads = $query->latest()->paginate(20);
        
        return view('backend.contact-leads.index', compact('leads'));
    }
    
    public function show(ContactLead $contactLead)
    {
        return response()->json([
            'success' => true,
            'lead' => $contactLead
        ]);
    }
    
    public function updateStatus(Request $request, ContactLead $contactLead)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,contacted,quoted,closed'
        ]);
    
        $contactLead->update(['status' => $validated['status']]);
    
        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'lead' => $contactLead
        ]);
    }
    
    public function destroy(ContactLead $contactLead)
    {
        $contactLead->delete();
    
        return response()->json([
            'success' => true,
            'message' => 'Lead deleted successfully'
        ]);
    }

    /**
     * Export leads to CSV
     */
    public function export(Request $request)
    {
        $leads = ContactLead::latest()->get();
        
        $fileName = 'contact-leads-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function() use ($leads) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, ['Name', 'Email', 'Phone', 'City', 'Project Type', 'Message', 'Status', 'Created At']);
            
            // Add data rows
            foreach ($leads as $lead) {
                fputcsv($file, [
                    $lead->name,
                    $lead->email,
                    $lead->phone,
                    $lead->city,
                    $lead->project_type,
                    $lead->message,
                    $lead->status,
                    $lead->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Send notification email (to be implemented)
     */
    protected function sendNotificationEmail($contactLead)
    {
        // Implement email notification logic here
        // This could send emails to admin and/or confirmation to the user
    }
}