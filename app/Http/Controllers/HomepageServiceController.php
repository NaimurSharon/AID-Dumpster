<?php

namespace App\Http\Controllers;

use App\Models\HomepageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HomepageServiceController extends Controller
{
    /**
     * Display the services management page
     */
    public function index()
    {
        $services = HomepageService::orderBy('order')->get();
        return view('backend.homepage-services.index', compact('services'));
    }

    /**
     * Store a newly created service
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $this->handleImageUpload($request->file('image'));
        }

        HomepageService::create($validated);

        return redirect()->route('admin.homepage-services.index')
            ->with('success', 'Service added successfully.');
    }

    /**
     * Update the specified service
     */
    public function update(Request $request, HomepageService $homepageService)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($homepageService->image) {
                $this->deleteImage($homepageService->image);
            }
            $validated['image'] = $this->handleImageUpload($request->file('image'));
        } else {
            $validated['image'] = $homepageService->image;
        }

        $homepageService->update($validated);

        return redirect()->route('admin.homepage-services.index')
            ->with('success', 'Service updated successfully.');
    }

    /**
     * Remove the specified service
     */
    public function destroy(HomepageService $homepageService)
    {
        // Delete image if exists
        if ($homepageService->image) {
            $this->deleteImage($homepageService->image);
        }

        $homepageService->delete();

        return redirect()->route('admin.homepage-services.index')
            ->with('success', 'Service deleted successfully.');
    }

    /**
     * Handle image upload
     */
    protected function handleImageUpload($file)
    {
        $baseName = 'homepage_service_' . Str::uuid();
        $originalExtension = $file->getClientOriginalExtension();
        $destinationPath = public_path('storage/homepage-services');
        
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $originalName = $baseName . '.' . $originalExtension;
        $file->move($destinationPath, $originalName);

        return 'homepage-services/' . $originalName;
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