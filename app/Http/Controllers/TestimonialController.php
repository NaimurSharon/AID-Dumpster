<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TestimonialController extends Controller
{
    /**
     * Display a listing of testimonials for frontend
     */
    public function index()
    {
        $testimonials = Testimonial::approved()
            ->ordered()
            ->paginate(12);

        $featuredTestimonials = Testimonial::featured()
            ->approved()
            ->ordered()
            ->limit(6)
            ->get();

        return view('frontend.testimonials.index', compact('testimonials', 'featuredTestimonials'));
    }

    /**
     * Display the specified testimonial
     */
    public function show($id)
    {
        $testimonial = Testimonial::approved()->findOrFail($id);
        
        // Get related testimonials
        $relatedTestimonials = Testimonial::approved()
            ->where('id', '!=', $id)
            ->inRandomOrder()
            ->limit(3)
            ->get();

        return view('frontend.testimonials.show', compact('testimonial', 'relatedTestimonials'));
    }

    /**
     * Admin - Display all testimonials
     */
    public function adminIndex()
    {
        $testimonials = Testimonial::orderBy('created_at', 'desc')
            ->paginate(20);

        return view('backend.testimonials.index', compact('testimonials'));
    }

    /**
     * Show the form for creating a new testimonial
     */
    public function create()
    {
        return view('backend.testimonials.form');
    }

    /**
     * Store a newly created testimonial
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_company' => 'nullable|string|max:255',
            'client_position' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'project_type' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'video_url' => 'nullable|url|max:500',
            'is_featured' => 'boolean',
            'is_approved' => 'boolean',
            'order' => 'nullable|integer'
        ]);

        try {
            // Handle featured image upload
            if ($request->hasFile('featured_image')) {
                $validated['featured_image'] = $this->handleImageUpload($request->file('featured_image'), 'testimonial');
            }

            Testimonial::create($validated);

            return redirect()->route('admin.testimonials.index')
                ->with('success', 'Testimonial created successfully.');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error creating testimonial: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified testimonial
     */
    public function edit(Testimonial $testimonial)
    {
        return view('backend.testimonials.form', compact('testimonial'));
    }

    /**
     * Update the specified testimonial
     */
    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_company' => 'nullable|string|max:255',
            'client_position' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'project_type' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'video_url' => 'nullable|url|max:500',
            'is_featured' => 'boolean',
            'is_approved' => 'boolean',
            'order' => 'nullable|integer'
        ]);

        try {
            // Handle featured image upload
            if ($request->hasFile('featured_image')) {
                // Delete old image if exists
                if ($testimonial->featured_image) {
                    $this->deleteImage($testimonial->featured_image);
                }
                
                $validated['featured_image'] = $this->handleImageUpload($request->file('featured_image'), 'testimonial');
            } else {
                // Keep existing image if no new image uploaded
                $validated['featured_image'] = $testimonial->featured_image;
            }

            $testimonial->update($validated);

            return redirect()->route('admin.testimonials.index')
                ->with('success', 'Testimonial updated successfully.');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error updating testimonial: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified testimonial
     */
    public function destroy(Testimonial $testimonial)
    {
        try {
            // Delete featured image if exists
            if ($testimonial->featured_image) {
                $this->deleteImage($testimonial->featured_image);
            }

            $testimonial->delete();

            return redirect()->route('admin.testimonials.index')
                ->with('success', 'Testimonial deleted successfully.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting testimonial: ' . $e->getMessage());
        }
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(Testimonial $testimonial)
    {
        $testimonial->update(['is_featured' => !$testimonial->is_featured]);
        
        $status = $testimonial->is_featured ? 'featured' : 'unfeatured';
        
        return redirect()->back()
            ->with('success', "Testimonial {$status} successfully.");
    }

    /**
     * Toggle approval status
     */
    public function toggleApproval(Testimonial $testimonial)
    {
        $testimonial->update(['is_approved' => !$testimonial->is_approved]);
        
        $status = $testimonial->is_approved ? 'approved' : 'unapproved';
        
        return redirect()->back()
            ->with('success', "Testimonial {$status} successfully.");
    }

    /**
     * Handle image upload
     */
    protected function handleImageUpload($file, $type)
    {
        $baseName = 'testimonial_' . $type . '_' . Str::uuid();
        $originalExtension = $file->getClientOriginalExtension();
        $destinationPath = public_path('storage/testimonials');
        
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $originalName = $baseName . '.' . $originalExtension;
        $file->move($destinationPath, $originalName);

        return 'testimonials/' . $originalName;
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