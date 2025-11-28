<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\HomePage;
use App\Models\GalleryItem;
use App\Models\GallerySetting;
use App\Models\Partner;
use App\Models\HowWeWork;
use App\Models\AreasWeServe;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HomePageController extends Controller
{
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

        // Get related data
        $galleryItems = GalleryItem::active()->ordered()->get();
        $gallerySettings = GallerySetting::first();
        $partners = Partner::all();
        $areasWeServe = AreasWeServe::active()->ordered()->get();
        $howWeWorkItems = HowWeWork::active()->ordered()->get();
        $faqs = Faq::active()->ordered()->get();

        return view('backend.home-page.edit', compact(
            'homePage', 
            'galleryItems', 
            'gallerySettings', 
            'partners', 
            'areasWeServe',
            'howWeWorkItems',
            'faqs'
        ));
    }
    
    // Index Views
    public function indexGalleryItems()
    {
        $galleryItems = GalleryItem::orderBy('order')->get();
        return view('backend.gallery-items.index', compact('galleryItems'));
    }
    
    public function indexPartners()
    {
        $partners = Partner::all();
        return view('backend.partners.index', compact('partners'));
    }
    
    public function indexAreas()
    {
        $areas = AreasWeServe::orderBy('order')->get();
        return view('backend.areas.index', compact('areas'));
    }
    
    public function indexHowWeWork()
    {
        $howWeWorkItems = HowWeWork::orderBy('order')->get();
        return view('backend.how-we-work.index', compact('howWeWorkItems'));
    }
    
    public function indexFaqs()
    {
        $faqs = Faq::orderBy('order')->get();
        return view('backend.faq.index', compact('faqs'));
    }

    // Update views 
    public function update(Request $request)
    {
        $homePage = HomePage::firstOrFail();

        $validated = $request->validate([
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'required|string',
            'hero_button_text' => 'required|string|max:100',
            'hero_background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'why_work_button_text' => 'required|string|max:100',
            'warranty_title' => 'required|string|max:255',
            'warranty_content' => 'required|string',
            'warranty_badge_text' => 'required|string|max:100',
            'warranty_background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'estimator_title' => 'required|string|max:255',
            'estimator_subtitle' => 'required|string',
            'estimator_form_title' => 'required|string|max:255',
            'estimator_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'estimator_button_text' => 'required|string|max:100',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            
            // Gallery Settings
            'gallery_title' => 'nullable|string|max:255',
            'gallery_subtitle' => 'nullable|string',
            'gallery_button_text' => 'nullable|string|max:100',
            'gallery_button_link' => 'nullable|string|max:255',
            'gallery_items_per_row' => 'nullable|integer|min:1|max:6',
            'gallery_show_category_filter' => 'nullable|boolean',
        ]);

        // Handle hero background image upload
        if ($request->hasFile('hero_background_image')) {
            if ($homePage->hero_background_image) {
                $this->deleteImage($homePage->hero_background_image);
            }
            $validated['hero_background_image'] = $this->handleImageUpload($request->file('hero_background_image'), 'hero_bg');
        } else {
            $validated['hero_background_image'] = $homePage->hero_background_image;
        }

        // Handle warranty background image upload
        if ($request->hasFile('warranty_background_image')) {
            if ($homePage->warranty_background_image) {
                $this->deleteImage($homePage->warranty_background_image);
            }
            $validated['warranty_background_image'] = $this->handleImageUpload($request->file('warranty_background_image'), 'warranty_bg');
        } else {
            $validated['warranty_background_image'] = $homePage->warranty_background_image;
        }

        // Handle estimator image upload
        if ($request->hasFile('estimator_image')) {
            if ($homePage->estimator_image) {
                $this->deleteImage($homePage->estimator_image);
            }
            $validated['estimator_image'] = $this->handleImageUpload($request->file('estimator_image'), 'estimator');
        } else {
            $validated['estimator_image'] = $homePage->estimator_image;
        }

        // Update gallery settings
        $gallerySettings = GallerySetting::firstOrNew();
        $gallerySettings->title = $request->gallery_title ?? 'Our Projects Gallery';
        $gallerySettings->subtitle = $request->gallery_subtitle ?? 'Browse our completed projects to see the quality of our work';
        $gallerySettings->button_text = $request->gallery_button_text ?? 'View Projects';
        $gallerySettings->button_link = $request->gallery_button_link ?? '#';
        $gallerySettings->items_per_row = $request->gallery_items_per_row ?? 3;
        $gallerySettings->show_category_filter = $request->gallery_show_category_filter ?? false;
        $gallerySettings->save();

        $homePage->update($validated);

        return redirect()->route('admin.home-page.edit')
            ->with('success', 'Home page updated successfully.');
    }

    // Gallery Items Management
    public function storeGalleryItem(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
    
        if ($request->hasFile('image')) {
            $validated['image'] = $this->handleImageUpload($request->file('image'), 'gallery');
        }
    
        GalleryItem::create($validated);
    
        return back()->with('success', 'Gallery item added successfully.');
    }
    
    public function updateGalleryItem(Request $request, GalleryItem $galleryItem)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
    
        if ($request->hasFile('image')) {
            if ($galleryItem->image) {
                $this->deleteImage($galleryItem->image);
            }
            $validated['image'] = $this->handleImageUpload($request->file('image'), 'gallery');
        } else {
            $validated['image'] = $galleryItem->image;
        }
    
        $galleryItem->update($validated);
    
        return back()->with('success', 'Gallery item updated successfully.');
    }
    
    public function destroyGalleryItem(GalleryItem $galleryItem)
    {
        if ($galleryItem->image) {
            $this->deleteImage($galleryItem->image);
        }
        $galleryItem->delete();
    
        return back()->with('success', 'Gallery item deleted successfully.');
    }

    // Partners Management
    public function storePartner(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'url' => 'nullable|url|max:255',
        ]);
    
        if ($request->hasFile('logo')) {
            $validated['logo'] = $this->handleImageUpload($request->file('logo'), 'partners');
        }
    
        Partner::create($validated);
    
        return back()->with('success', 'Partner added successfully.');
    }
    
    public function updatePartner(Request $request, Partner $partner)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'url' => 'nullable|url|max:255',
        ]);
    
        if ($request->hasFile('logo')) {
            if ($partner->logo) {
                $this->deleteImage($partner->logo);
            }
            $validated['logo'] = $this->handleImageUpload($request->file('logo'), 'partners');
        } else {
            $validated['logo'] = $partner->logo;
        }
    
        $partner->update($validated);
    
        return back()->with('success', 'Partner updated successfully.');
    }
    
    public function destroyPartner(Partner $partner)
    {
        if ($partner->logo) {
            $this->deleteImage($partner->logo);
        }
        $partner->delete();
    
        return back()->with('success', 'Partner deleted successfully.');
    }

    // Areas We Serve Management
    public function storeArea(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
    
        AreasWeServe::create($validated);
    
        return back()->with('success', 'Area added successfully.');
    }
    
    public function updateArea(Request $request, AreasWeServe $area)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
    
        $area->update($validated);
    
        return back()->with('success', 'Area updated successfully.');
    }
    
    public function destroyArea(AreasWeServe $area)
    {
        $area->delete();
    
        return back()->with('success', 'Area deleted successfully.');
    }

        // How We Work Management
    public function storeHowWeWork(Request $request)
    {
        $validated = $request->validate([
            'icon' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
    
        HowWeWork::create($validated);
    
        return back()->with('success', 'How We Work item added successfully.');
    }
    
    public function updateHowWeWork(Request $request, HowWeWork $howWeWork)
    {
        $validated = $request->validate([
            'icon' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
    
        $howWeWork->update($validated);
    
        return back()->with('success', 'How We Work item updated successfully.');
    }
    
    public function destroyHowWeWork(HowWeWork $howWeWork)
    {
        $howWeWork->delete();
    
        return back()->with('success', 'How We Work item deleted successfully.');
    }
    
    // FAQs Management
    public function storeFaq(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
    
        Faq::create($validated);
    
        return back()->with('success', 'FAQ added successfully.');
    }
    
    public function updateFaq(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);
    
        $faq->update($validated);
    
        return back()->with('success', 'FAQ updated successfully.');
    }
    
    public function destroyFaq(Faq $faq)
    {
        $faq->delete();
    
        return back()->with('success', 'FAQ deleted successfully.');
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