<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleryItems = GalleryItem::orderBy('order')->orderBy('created_at', 'desc')->get();
        return view('frontend.gallery.index', compact('galleryItems'));
    }
    
    public function adminIndex()
    {
        $galleryItems = GalleryItem::orderBy('order')->orderBy('created_at', 'desc')->get();
        return view('backend.gallery.index', compact('galleryItems'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = GalleryItem::distinct()->pluck('category')->filter();
        return view('backend.gallery.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean'
        ]);

        try {
            if ($request->hasFile('image')) {
                $validated['image'] = $this->handleImageUpload($request->file('image'), 'gallery');
            }

            GalleryItem::create($validated);

            return redirect()->route('gallery.index')
                ->with('success', 'Gallery item created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating gallery item: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GalleryItem $galleryItem)
    {
        $categories = GalleryItem::distinct()->pluck('category')->filter();
        return view('backend.gallery.edit', compact('galleryItem', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GalleryItem $galleryItem)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean'
        ]);

        try {
            if ($request->hasFile('image')) {
                // Delete old image
                $this->deleteImage($galleryItem->image);
                // Upload new image
                $validated['image'] = $this->handleImageUpload($request->file('image'), 'gallery');
            }

            $galleryItem->update($validated);

            return redirect()->route('gallery.index')
                ->with('success', 'Gallery item updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating gallery item: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GalleryItem $galleryItem)
    {
        try {
            // Delete associated image
            $this->deleteImage($galleryItem->image);
            
            $galleryItem->delete();

            return redirect()->route('gallery.index')
                ->with('success', 'Gallery item deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('gallery.index')
                ->with('error', 'Error deleting gallery item: ' . $e->getMessage());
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