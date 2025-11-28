<?php

namespace App\Http\Controllers;

use App\Models\EstimatorLead;
use App\Models\HomePage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EstimatorLeadController extends Controller
{
    public function frontIndex()
    {
        $homeData = HomePage::first();
        
        return view('frontend.estimator.index', compact('homeData'));
    }
    
    public function index()
    {
        $leads = EstimatorLead::orderBy('created_at', 'desc')->paginate(20);
        $stats = [
            'total' => EstimatorLead::count(),
            'new' => EstimatorLead::new()->count(),
            'contacted' => EstimatorLead::contacted()->count(),
            'converted' => EstimatorLead::converted()->count(),
        ];

        return view('backend.estimator-leads.index', compact('leads', 'stats'));
    }

    public function show(EstimatorLead $estimatorLead)
    {
        return view('backend.estimator-leads.show', compact('estimatorLead'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'nullable|email|max:255',
            'zip_code' => 'nullable|string|max:20',
            'roof_size' => 'nullable|string|max:100',
            'roof_type' => 'nullable|string|max:100',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);
    
        try {
            // Handle file uploads
            $photoPaths = [];
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $path = $this->handleImageUpload($photo, 'estimator_lead');
                    $photoPaths[] = $path;
                }
            }
    
            $validated['photos'] = $photoPaths;
    
            EstimatorLead::create($validated);
    
            return back()->with('success', 'Thank you! We will contact you soon with your estimate.');
            
        } catch (\Exception $e) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => 'There was an error submitting your request. Please try again.'
            ]);
            return back()->with('error', $e);
            
        }
    }

    public function update(Request $request, EstimatorLead $estimatorLead)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,contacted,converted,closed',
            'notes' => 'nullable|string'
        ]);

        $estimatorLead->update($validated);

        return redirect()->route('admin.estimator-leads.show', $estimatorLead)
            ->with('toast', [
                'type' => 'success',
                'message' => 'Lead updated successfully.'
            ]);
    }

    public function destroy(EstimatorLead $estimatorLead)
    {
        try {
            // Delete associated photos
            if ($estimatorLead->photos) {
                foreach ($estimatorLead->photos as $photo) {
                    $this->deleteImage($photo);
                }
            }

            $estimatorLead->delete();

            return redirect()->route('admin.estimator-leads.index')
                ->with('toast', [
                    'type' => 'success',
                    'message' => 'Lead deleted successfully.'
                ]);
        } catch (\Exception $e) {
            return redirect()->route('admin.estimator-leads.index')
                ->with('toast', [
                    'type' => 'error',
                    'message' => 'There was an error deleting the lead. Please try again.'
                ]);
        }
    }

    /**
     * Handle image upload for estimator leads
     */
    protected function handleImageUpload($file, $type)
    {
        $baseName = 'estimator_lead_' . $type . '_' . Str::uuid();
        $originalExtension = $file->getClientOriginalExtension();
        $destinationPath = public_path('storage/estimator-leads');
        
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $originalName = $baseName . '.' . $originalExtension;
        $file->move($destinationPath, $originalName);

        return 'estimator-leads/' . $originalName;
    }

    /**
     * Delete image from storage
     */
    protected function deleteImage($imagePath)
    {
        if ($imagePath && file_exists(public_path('storage/' . $imagePath))) {
            unlink(public_path('storage/' . $imagePath));
        }
    }
}