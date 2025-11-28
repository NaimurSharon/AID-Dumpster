<?php

namespace App\Http\Controllers;

use App\Models\FooterSection;
use App\Models\FooterLink;
use App\Models\FooterSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FooterController extends Controller
{
    public function index()
    {
        $sections = FooterSection::with('links')->orderBy('order')->get();
        $settings = FooterSetting::first();

        return view('backend.footer.index', compact('sections', 'settings'));
    }

    public function storeSection(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'type' => 'required|in:logo,links,contact,newsletter,custom',
            'order' => 'required|integer',
            'is_active' => 'sometimes|boolean'
        ]);

        // Set default value for is_active if not provided
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        try {
            FooterSection::create($validated);

            return redirect()->back()
                ->with('success', 'Footer section created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating footer section: ' . $e->getMessage());
        }
    }

    public function getSectionLinks(FooterSection $section)
    {
        try {
            $links = $section->links()->orderBy('order')->get();
            return response()->json($links);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load links'], 500);
        }
    }

    public function updateSection(Request $request, FooterSection $section)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'type' => 'required|in:logo,links,contact,newsletter,custom',
            'order' => 'required|integer',
            'is_active' => 'sometimes|boolean'
        ]);

        // Set default value for is_active if not provided
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        try {
            $section->update($validated);

            return redirect()->back()
                ->with('success', 'Footer section updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating footer section: ' . $e->getMessage());
        }
    }

    public function destroySection(FooterSection $section)
    {
        try {
            // Delete associated links first
            $section->links()->delete();
            $section->delete();

            return redirect()->back()
                ->with('success', 'Footer section deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting footer section: ' . $e->getMessage());
        }
    }

    public function storeLink(Request $request)
    {
        $validated = $request->validate([
            'footer_section_id' => 'required|exists:footer_sections,id',
            'title' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'order' => 'required|integer',
            'is_active' => 'sometimes|boolean'
        ]);

        // Set default value for is_active if not provided
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        try {
            FooterLink::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Footer link created successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating footer link: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateLink(Request $request, FooterLink $link)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'order' => 'required|integer',
            'is_active' => 'sometimes|boolean'
        ]);

        // Set default value for is_active if not provided
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        try {
            $link->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Footer link updated successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating footer link: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroyLink(FooterLink $link)
    {
        try {
            $link->delete();

            return response()->json([
                'success' => true,
                'message' => 'Footer link deleted successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting footer link: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'background_color' => 'required|string|max:50',
            'text_color' => 'required|string|max:50',
            'link_color' => 'required|string|max:50',
            'link_hover_color' => 'required|string|max:50',
            'copyright_text' => 'required|string',
            'is_active' => 'sometimes|boolean'
        ]);

        // Set default value for is_active if not provided
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        try {
            $settings = FooterSetting::first();
            if (!$settings) {
                $settings = new FooterSetting();
            }

            // Handle background image upload
            if ($request->hasFile('background_image')) {
                // Delete old image if exists
                if ($settings->background_image) {
                    $this->deleteImage($settings->background_image);
                }

                $imagePath = $this->handleImageUpload($request->file('background_image'), 'footer_background');
                $validated['background_image'] = $imagePath;
            } else {
                // Keep existing image if no new image uploaded
                if ($settings->background_image) {
                    $validated['background_image'] = $settings->background_image;
                }
            }

            $settings->fill($validated);
            $settings->save();

            return redirect()->back()
                ->with('success', 'Footer settings updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating footer settings: ' . $e->getMessage());
        }
    }

    public function toggleSectionActive(FooterSection $section)
    {
        try {
            $section->update(['is_active' => !$section->is_active]);

            return redirect()->back()
                ->with('success', 'Section status updated.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating section: ' . $e->getMessage());
        }
    }

    public function toggleLinkActive(FooterLink $link)
    {
        try {
            $link->update(['is_active' => !$link->is_active]);

            return redirect()->back()
                ->with('success', 'Link status updated.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating link: ' . $e->getMessage());
        }
    }

    /**
     * Handle image upload
     */
    protected function handleImageUpload($file, $type)
    {
        $baseName = 'footer_' . $type . '_' . Str::uuid();
        $originalExtension = $file->getClientOriginalExtension();
        $destinationPath = public_path('storage/footer');
        
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $originalName = $baseName . '.' . $originalExtension;
        $file->move($destinationPath, $originalName);

        return 'footer/' . $originalName;
    }

    /**
     * Delete image from storage
     */
    protected function deleteImage($imagePath)
    {
        $fullPath = public_path('storage/' . $imagePath);
        if ($imagePath && file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}