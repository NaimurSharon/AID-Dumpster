<?php

namespace App\Http\Controllers;

use App\Models\GallerySetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GallerySettingController extends Controller
{
    /**
     * Show the form for editing gallery settings.
     */
    public function edit()
    {
        $gallerySetting = GallerySetting::first();
        
        if (!$gallerySetting) {
            $gallerySetting = new GallerySetting();
        }
        
        return view('backend.page.gallery', compact('gallerySetting'));
    }

    /**
     * Update gallery settings.
     */
    public function update(Request $request, GallerySetting $gallerySetting)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string',
            'button_text' => 'required|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'items_per_row' => 'required|integer|min:1|max:4',
            'show_category_filter' => 'nullable|boolean',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'nullable|boolean'
        ]);
    
        try {
            // Handle featured image removal
            if ($request->has('remove_featured_image') && $request->remove_featured_image) {
                if ($gallerySetting->featured_image) {
                    $this->deleteImage($gallerySetting->featured_image);
                }
                $validated['featured_image'] = null;
            }
    
            // Handle featured image upload
            if ($request->hasFile('featured_image')) {
                // Delete old featured image if exists
                if ($gallerySetting->featured_image) {
                    $this->deleteImage($gallerySetting->featured_image);
                }
                // Upload new featured image
                $validated['featured_image'] = $this->handleImageUpload($request->file('featured_image'), 'gallery_featured');
            }
    
            $gallerySetting->update($validated);
    
            return back()->with('success', 'Gallery settings updated successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating gallery settings: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Handle image upload
     */
    protected function handleImageUpload($file, $type)
    {
        $baseName = 'gallery_' . $type . '_' . Str::uuid();
        $originalExtension = $file->getClientOriginalExtension();
        $destinationPath = public_path('storage/gallery');
        
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $originalName = $baseName . '.' . $originalExtension;
        $file->move($destinationPath, $originalName);

        return 'gallery/' . $originalName;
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