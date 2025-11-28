<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\HomePage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Service;
use App\Models\BlogPost;
use App\Models\HowToTip;
use App\Models\Partner;
use App\Models\HowWeWork;
use App\Models\ServiceArea;
use App\Models\GalleryItem;
use App\Models\GallerySetting;
use App\Models\Faq; // Add this import

class HomeController extends Controller
{
    
    public function index()
    {
        $blogPosts = BlogPost::with(['author', 'category'])
            ->where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->take(2)
            ->get();
            
        $galleryItems = GalleryItem::active()->ordered()->get();
        $gallerySettings = GallerySetting::first();
        
        $areasWeServe = ServiceArea::active()
            ->ordered()
            ->get();

        // Fetching the HowWeWork data
        $howWeWork = HowWeWork::active()->ordered()->get()->map(function ($item) {
            return [
                'icon' => $item->icon,
                'title' => $item->title,
                'description' => $item->description,
            ];
        });
        
        // Get active FAQs ordered by their order field
        $faqs = Faq::where('is_active', true)
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('frontend.index', compact('blogPosts', 'galleryItems', 'gallerySettings', 'areasWeServe', 'howWeWork', 'faqs'));
    }
    
    public function indexed()
    {
        $blogPosts = BlogPost::with(['author', 'category'])
            ->where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->take(2)
            ->get();
            
        $galleryItems = GalleryItem::active()->ordered()->get();
        $gallerySettings = GallerySetting::first();
        
        $areasWeServe = ServiceArea::active()
            ->ordered()
            ->get();

        // Fetching the HowWeWork data
        $howWeWork = HowWeWork::active()->ordered()->get()->map(function ($item) {
            return [
                'icon' => $item->icon,
                'title' => $item->title,
                'description' => $item->description,
            ];
        });
        
        // Get active FAQs ordered by their order field
        $faqs = Faq::where('is_active', true)
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('frontend.indexed', compact('blogPosts', 'galleryItems', 'gallerySettings', 'areasWeServe', 'howWeWork', 'faqs'));
    }
    public function edit()
    {
        $homePage = HomePage::first();
        
        if (!$homePage) {
            // Create a default home page if it doesn't exist
            $homePage = HomePage::create([
                'hero_title' => 'Welcome to Our Roofing Services',
                'hero_subtitle' => 'Professional roofing solutions for residential and commercial properties',
                'hero_button_text' => 'Get an Instant Quote',
                'why_work_button_text' => 'Get a Quick Quote',
                'warranty_title' => '10-Year Warranty Guarantee',
                'warranty_content' => 'We stand behind our work with a comprehensive warranty',
                'warranty_badge_text' => '10 YEAR WARRANTY',
                'estimator_title' => 'Get Your Roofing Cost Estimate',
                'estimator_subtitle' => 'Quick and accurate estimates for your roofing project',
                'estimator_form_title' => 'Get Your Free Estimate',
                'estimator_button_text' => 'Get Estimate',
            ]);
        }

        return view('backend.page.homeEdit', compact('homePage'));
    }

    public function update(Request $request)
    {
        $homePage = HomePage::firstOrFail();

        $validated = $request->validate([
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'required|string',
            'hero_button_text' => 'required|string|max:100',
            'hero_background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'features' => 'nullable|array',
            'features.*.title' => 'required|string|max:255',
            'features.*.description' => 'required|string',
            'features.*.icon' => 'required|string|max:100',
            'why_work_button_text' => 'required|string|max:100',
            'warranty_title' => 'required|string|max:255',
            'warranty_content' => 'required|string',
            'warranty_badge_text' => 'required|string|max:100',
            'warranty_background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'estimator_title' => 'required|string|max:255',
            'estimator_subtitle' => 'required|string',
            'estimator_form_title' => 'required|string|max:255',
            'estimator_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'estimator_button_text' => 'required|string|max:100',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        // Handle hero background image upload
        if ($request->hasFile('hero_background_image')) {
            // Delete old image if exists
            if ($homePage->hero_background_image) {
                $this->deleteImage($homePage->hero_background_image);
            }
            
            $validated['hero_background_image'] = $this->handleImageUpload($request->file('hero_background_image'), 'hero_bg');
        } else {
            $validated['hero_background_image'] = $homePage->hero_background_image;
        }

        // Handle warranty background image upload
        if ($request->hasFile('warranty_background_image')) {
            // Delete old image if exists
            if ($homePage->warranty_background_image) {
                $this->deleteImage($homePage->warranty_background_image);
            }
            
            $validated['warranty_background_image'] = $this->handleImageUpload($request->file('warranty_background_image'), 'warranty_bg');
        } else {
            $validated['warranty_background_image'] = $homePage->warranty_background_image;
        }

        // Handle estimator image upload
        if ($request->hasFile('estimator_image')) {
            // Delete old image if exists
            if ($homePage->estimator_image) {
                $this->deleteImage($homePage->estimator_image);
            }
            
            $validated['estimator_image'] = $this->handleImageUpload($request->file('estimator_image'), 'estimator');
        } else {
            $validated['estimator_image'] = $homePage->estimator_image;
        }

        // Process features array
        if ($request->has('features')) {
            $features = [];
            foreach ($request->features as $feature) {
                if (!empty($feature['title']) && !empty($feature['description']) && !empty($feature['icon'])) {
                    $features[] = [
                        'title' => $feature['title'],
                        'description' => $feature['description'],
                        'icon' => $feature['icon'],
                    ];
                }
            }
            $validated['features'] = $features;
        } else {
            $validated['features'] = $homePage->features;
        }

        $homePage->update($validated);

        return redirect()->route('admin.home-page.edit')
            ->with('success', 'Home page updated successfully.');
    }

    /**
     * Handle image upload
     */
    protected function handleImageUpload($file, $type)
    {
        $baseName = 'home_' . $type . '_' . Str::uuid();
        $originalExtension = $file->getClientOriginalExtension();
        $destinationPath = public_path('storage/home');
        
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $originalName = $baseName . '.' . $originalExtension;
        $file->move($destinationPath, $originalName);

        return 'home/' . $originalName;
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