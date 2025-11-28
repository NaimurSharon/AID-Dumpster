<?php
// app/Http/Controllers/Admin/PageController.php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Settings;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\AboutPage;

class PageController extends Controller
{
    

    public function index()
    {
    $search = request()->input('search');
    
    $pages = Page::when($search, function($query) use ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        })
        ->orderBy('created_at', 'desc')
        ->paginate(15)
        ->appends(['search' => $search]);
    
    return view('backend.page.index', compact('pages'));
}

    public function create()
    {
        $pageTypes = Page::types();
        return view('backend.page.create', compact('pageTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string|max:50',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string|max:1000',
            'keywords' => 'nullable|string|max:1000',
            'meta_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $slug = Str::slug($request->title);

        // Check if slug exists
        $count = Page::where('slug', $slug)->count();
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
        }

        $page = new Page();
        $page->type = $request->type;
        $page->title = $request->title;
        $page->slug = $slug;
        $page->content = $request->content;
        $page->meta_title = $request->meta_title;
        $page->meta_description = $request->meta_description;
        $page->keywords = $request->keywords;

        // Handle meta image upload
        if ($request->hasFile('meta_image')) {
            $page->meta_image = $this->handleImageUpload($request->file('meta_image'), 'page_meta');
        }

        $page->save();

        return redirect()->route('admin.page.index')->with('success', 'Page created successfully.');
    }

    public function edit($id)
    {
        $page = Page::findOrFail($id);
        $pageTypes = Page::types();
        return view('backend.page.edit', compact('page', 'pageTypes'));
    }

    public function update(Request $request, $id)
    {
    try {
        $request->validate([
            'type' => 'nullable|string|max:50',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string|max:1000',
            'keywords' => 'nullable|string|max:1000',
            'meta_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $page = Page::findOrFail($id);

        $slug = Str::slug($request->title);
        if ($slug !== $page->slug) {
            $count = Page::where('slug', $slug)->where('id', '!=', $id)->count();
            if ($count > 0) {
                $slug = $slug . '-' . ($count + 1);
            }
            $page->slug = $slug;
        }

        $page->type = $request->type ?? $page->type;
        $page->title = $request->title;
        $page->content = $request->content;
        $page->meta_title = $request->meta_title;
        $page->meta_description = $request->meta_description;
        $page->keywords = $request->keywords;

        // Handle meta image upload/update
        if ($request->hasFile('meta_image')) {
            // Delete old meta image if exists
            if ($page->meta_image) {
                $this->deleteImage($page->meta_image);
            }
            
            $page->meta_image = $this->handleImageUpload($request->file('meta_image'), 'page_meta');
        }

        $page->save();

        return redirect()->route('admin.page.index')->with('success', 'Page updated successfully.');

    } catch (\Illuminate\Validation\ValidationException $e) {
        $errors = implode(' ', collect($e->errors())->flatten()->toArray());
        return back()->withInput()->with('error', $errors);
    } catch (\Exception $e) {
        return back()->withInput()->with('error', 'Error updating page: ' . $e->getMessage());
    }
}

    
    public function homeEditEn()
    {
        // Get or create the home page
        $page = Page::where('type', 'home')->where('lang','en')->first();
        
        if (!$page) {
            $page = new Page();
            $page->type = 'home';
            $page->title = 'Home';
            $page->lang = 'en';
            $page->content = '';
            $page->save();
        }
        
        // Clear cache after update
        \Artisan::call('cache:clear');
        \Artisan::call('view:clear');

        return view('backend.page.homeEdit', compact('page'));
    }
    
    public function homeUpdateEn(Request $request)
    {
    try {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'home_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'home_banner_espanish' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $page = Page::where('type', 'home')->where('lang','en')->firstOrFail();
        $page->title = $request->title;
        $page->content = $request->content;
        $page->save();

        foreach (['home_banner', 'home_banner_espanish'] as $bannerType) {
            if ($request->hasFile($bannerType)) {
                $old = Settings::where('key', $bannerType)->first();
                
                // Delete old banner if exists
                if ($old && $old->value) {
                    $this->deleteImage($old->value);
                }

                // Upload new banner
                $fileUrl = $this->handleImageUpload($request->file($bannerType), 'settings_' . $bannerType);
                Settings::updateOrCreate(['key' => $bannerType], ['value' => $fileUrl]);
            }
        }

        return redirect()->route('admin.page.index')->with('success', 'Page updated successfully.');

    } catch (\Illuminate\Validation\ValidationException $e) {
        $errors = implode(' ', collect($e->errors())->flatten()->toArray());
        return back()->withInput()->with('error', $errors);
    } catch (\Exception $e) {
        return back()->withInput()->with('error', 'Error updating home page: ' . $e->getMessage());
    }
}

    public function serviceEditEn()
    {
            // Get or create the home page
            $page = Page::where('type', 'service')->where('lang','en')->first();
            
            if (!$page) {
                $page = new Page();
                $page->type = 'service';
                $page->title = 'service';
                $page->content = '';
                $page->save();
            }
            
            // Clear cache after update
            \Artisan::call('cache:clear');
            \Artisan::call('view:clear');
    
            return view('backend.page.serviceEdit', compact('page'));
    }
        
    public function serviceUpdateEn(Request $request)
    {
    try {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'service_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
    
        $page = Page::where('type', 'service')->where('lang','en')->firstOrFail();
        $page->title = $request->title;
        $page->content = $request->content;
        $page->save();
    
        if ($request->hasFile('service_banner')) {
            $old = Settings::where('key', 'service_banner')->first();
            
            // Delete old banner if exists
            if ($old && $old->value) {
                $this->deleteImage($old->value);
            }

            // Upload new banner
            $fileUrl = $this->handleImageUpload($request->file('service_banner'), 'settings_service_banner');
            Settings::updateOrCreate(['key' => 'service_banner'], ['value' => $fileUrl]);
        }
    
        return redirect()->route('admin.page.index')->with('success', 'Page updated successfully.');

    } catch (\Illuminate\Validation\ValidationException $e) {
        $errors = implode(' ', collect($e->errors())->flatten()->toArray());
        return back()->withInput()->with('error', $errors);
    } catch (\Exception $e) {
        return back()->withInput()->with('error', 'Error updating service page: ' . $e->getMessage());
    }
}


    public function blogEditEn()
    {
        // Get or create the home page
        $page = Page::where('type', 'blog')->where('lang','en')->first();
        
        if (!$page) {
            $page = new Page();
            $page->type = 'blog';
            $page->title = 'Blog';
            $page->lang='en';
            $page->content = '';
            $page->save();
        }
        
        // Clear cache after update
        \Artisan::call('cache:clear');
        \Artisan::call('view:clear');

        return view('backend.page.blogEdit', compact('page'));
    }
    
    public function blogUpdateEn(Request $request)
{
    try {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string'
        ]);

        $page = Page::where('type', 'blog')->where('lang','en')->firstOrFail();
        $page->title = $request->title;
        $page->content = $request->content;
        $page->save();

        return redirect()->route('admin.page.index')->with('success', 'Page updated successfully.');

    } catch (\Illuminate\Validation\ValidationException $e) {
    $errors = implode(' ', collect($e->errors())->flatten()->toArray());
    return back()->withInput()->with('error', $errors);
    } catch (\Exception $e) {
        return back()->withInput()->with('error', 'Error updating blog page: ' . $e->getMessage());
    }
}

        
    public function show($slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        
        // Set the page title for SEO
        $metaTitle = $page->meta_title ?: $page->title;
        $metaDescription = $page->meta_description;
        $metaImage = $page->meta_image;
        
        return view('frontend.page.show', compact('page', 'metaTitle', 'metaDescription', 'metaImage'));
    }
    
    /**
     * Translates HTML content while preserving HTML tags and image URLs
     */
    protected function translateHtmlContent($translator, $content)
    {
        // Split content into HTML tags and text
        $parts = preg_split('/(<[^>]*>)/', $content, -1, PREG_SPLIT_DELIM_CAPTURE);
        
        $result = '';
        foreach ($parts as $part) {
            if (empty($part)) {
                continue;
            }
            
            // If it's an HTML tag or image URL, leave it unchanged
            if (preg_match('/^<[^>]+>$/', $part) || preg_match('/\.(jpg|jpeg|png|gif|webp)/i', $part)) {
                $result .= $part;
            } else {
                // Otherwise, translate the text
                $result .= $translator->translate($part);
            }
        }
        
        return $result;
    }

    public function destroy($id)
    {
        $page = Page::findOrFail($id);
        
        // Delete meta image if exists
        if ($page->meta_image) {
            $this->deleteImage($page->meta_image);
        }
        
        $page->delete();

        return redirect()->route('admin.page.index')->with('success', 'Page deleted successfully.');
    }

    /**
     * Handle image upload
     */
    protected function handleImageUpload($file, $type)
    {
        $baseName = $type . '_' . Str::uuid();
        $originalExtension = $file->getClientOriginalExtension();
        
        // Determine destination path based on type
        if (str_contains($type, 'settings')) {
            $destinationPath = public_path('storage/settings');
        } else {
            $destinationPath = public_path('storage/pages');
        }
        
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $originalName = $baseName . '.' . $originalExtension;
        $file->move($destinationPath, $originalName);

        // Return relative path for storage
        if (str_contains($type, 'settings')) {
            return 'settings/' . $originalName;
        } else {
            return 'pages/' . $originalName;
        }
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