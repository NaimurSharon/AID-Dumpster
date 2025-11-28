<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::active()
            ->parentServices()
            ->with('children')
            ->ordered()
            ->paginate(12);

        return view('frontend.service.index', compact('services'));
    }

    /**
     * Display the specified service.
     */
    public function show($slug)
        {
            $service = Service::with(['serviceAreas', 'parent', 'children'])
                ->where('slug', $slug)
                ->active()
                ->firstOrFail();
    
            $relatedServices = Service::where('id', '!=', $service->id)
                ->where(function($query) use ($service) {
                    $query->where('parent_id', $service->parent_id)
                          ->orWhereNull('parent_id');
                })
                ->active()
                ->ordered()
                ->limit(6)
                ->get();
    
            // Get service areas where this service is available
            $availableAreas = $service->serviceAreas()
                ->active()
                ->ordered()
                ->get();
    
            return view('frontend.service.show', compact(
                'service',
                'relatedServices',
                'availableAreas'
            ));
        }

    /**
     * Display a listing of the services.
     */
    public function adminIndex()
    {
        $services = Service::with('parent')
            ->ordered()
            ->get();

        return view('backend.service.index', compact('services'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        $parentServices = Service::parentServices()
            ->active()
            ->ordered()
            ->pluck('title', 'id')
            ->prepend('None (Parent Service)', '');

        return view('backend.service.form', compact('parentServices'));
    }

    /**
     * Store a newly created service in storage.
     */
        public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug',
            'parent_id' => 'nullable|exists:services,id',
            'full_description' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'services_section_title' => 'nullable|string|max:255',
            'services' => 'nullable|array',
            'services.*.title' => 'nullable|string|max:255',
            'services.*.description' => 'nullable|string',
            'services.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'options_section_title' => 'nullable|string|max:255',
            'roofing_options' => 'nullable|array',
            'roofing_options.*.title' => 'nullable|string|max:255',
            'roofing_options.*.description' => 'nullable|string',
            'roofing_options.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'process_section_title' => 'nullable|string|max:255',
            'process_content' => 'nullable|string',
            'process_steps' => 'nullable|array',
            'process_steps.*.title' => 'nullable|string|max:255',
            'process_steps.*.description' => 'nullable|string',
            'process_steps.*.icon' => 'nullable|string|max:255',
            'why_work_with_us' => 'nullable|array',
            'why_work_with_us.*.title' => 'nullable|string|max:255',
            'why_work_with_us.*.description' => 'nullable|string',
            'why_work_with_us.*.icon' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean'
        ]);

        try {
            // Auto-generate slug if not provided
            if (empty($validated['slug'])) {
                $validated['slug'] = Str::slug($validated['title']);
            }

            // Handle featured image upload
            if ($request->hasFile('featured_image')) {
                $validated['featured_image'] = $this->handleImageUpload($request->file('featured_image'), 'featured');
            }

            // Handle services with image uploads
            if ($request->has('services')) {
                $services = [];
                foreach ($request->services as $index => $service) {
                    if (!empty($service['title']) && !empty($service['description'])) {
                        $serviceData = [
                            'title' => $service['title'],
                            'description' => $service['description']
                        ];
                        
                        // Handle service image upload
                        if ($request->hasFile("services.{$index}.image")) {
                            $serviceData['image'] = $this->handleImageUpload($request->file("services.{$index}.image"), "service_{$index}");
                        }
                        
                        $services[] = $serviceData;
                    }
                }
                $validated['services'] = !empty($services) ? $services : null;
            }

            // Handle roofing options with image uploads
            if ($request->has('roofing_options')) {
                $roofingOptions = [];
                foreach ($request->roofing_options as $index => $option) {
                    if (!empty($option['title']) && !empty($option['description'])) {
                        $optionData = [
                            'title' => $option['title'],
                            'description' => $option['description']
                        ];
                        
                        // Handle option image upload
                        if ($request->hasFile("roofing_options.{$index}.image")) {
                            $optionData['image'] = $this->handleImageUpload($request->file("roofing_options.{$index}.image"), "option_{$index}");
                        }
                        
                        $roofingOptions[] = $optionData;
                    }
                }
                $validated['roofing_options'] = !empty($roofingOptions) ? $roofingOptions : null;
            }

            // Handle process steps
            if ($request->has('process_steps')) {
                $processSteps = [];
                foreach ($request->process_steps as $step) {
                    if (!empty($step['title']) && !empty($step['description'])) {
                        $processSteps[] = [
                            'title' => $step['title'],
                            'description' => $step['description'],
                            'icon' => $step['icon'] ?? null
                        ];
                    }
                }
                $validated['process_steps'] = !empty($processSteps) ? $processSteps : null;
            }

            // Handle why work with us
            if ($request->has('why_work_with_us')) {
                $whyWorkWithUs = [];
                foreach ($request->why_work_with_us as $item) {
                    if (!empty($item['title']) && !empty($item['description'])) {
                        $whyWorkWithUs[] = [
                            'title' => $item['title'],
                            'description' => $item['description'],
                            'icon' => $item['icon'] ?? null
                        ];
                    }
                }
                $validated['why_work_with_us'] = !empty($whyWorkWithUs) ? $whyWorkWithUs : null;
            }

            $service = Service::create($validated);

            return redirect()->route('admin.services.index')
                ->with('success', 'Service created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error creating service: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service)
    {
        $parentServices = Service::parentServices()
            ->active()
            ->where('id', '!=', $service->id)
            ->ordered()
            ->pluck('title', 'id')
            ->prepend('None (Parent Service)', '');

        return view('backend.service.form', compact('service', 'parentServices'));
    }

    /**
     * Update the specified service in storage.
     */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug,' . $service->id,
            'parent_id' => 'nullable|exists:services,id',
            'full_description' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'services_section_title' => 'nullable|string|max:255',
            'services' => 'nullable|array',
            'services.*.title' => 'nullable|string|max:255',
            'services.*.description' => 'nullable|string',
            'services.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'options_section_title' => 'nullable|string|max:255',
            'roofing_options' => 'nullable|array',
            'roofing_options.*.title' => 'nullable|string|max:255',
            'roofing_options.*.description' => 'nullable|string',
            'roofing_options.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'process_section_title' => 'nullable|string|max:255',
            'process_content' => 'nullable|string',
            'process_steps' => 'nullable|array',
            'process_steps.*.title' => 'nullable|string|max:255',
            'process_steps.*.description' => 'nullable|string',
            'process_steps.*.icon' => 'nullable|string|max:255',
            'why_work_with_us' => 'nullable|array',
            'why_work_with_us.*.title' => 'nullable|string|max:255',
            'why_work_with_us.*.description' => 'nullable|string',
            'why_work_with_us.*.icon' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean'
        ]);

        try {
            // Auto-generate slug if not provided
            if (empty($validated['slug'])) {
                $validated['slug'] = Str::slug($validated['title']);
            }

            // Handle featured image upload
            if ($request->hasFile('featured_image')) {
                // Delete old featured image if exists
                if ($service->featured_image) {
                    $this->deleteImage($service->featured_image);
                }
                
                $validated['featured_image'] = $this->handleImageUpload($request->file('featured_image'), 'featured');
            } else {
                // Keep the existing image if no new image is uploaded
                $validated['featured_image'] = $service->featured_image;
            }

            // Handle services with image management
            if ($request->has('services')) {
                $services = [];
                foreach ($request->services as $index => $serviceItem) {
                    if (!empty($serviceItem['title']) && !empty($serviceItem['description'])) {
                        $serviceData = [
                            'title' => $serviceItem['title'],
                            'description' => $serviceItem['description']
                        ];
                        
                        // Handle service image upload/update
                        if ($request->hasFile("services.{$index}.image")) {
                            // Delete old service image if exists
                            if (isset($service->services[$index]['image'])) {
                                $this->deleteImage($service->services[$index]['image']);
                            }
                            $serviceData['image'] = $this->handleImageUpload($request->file("services.{$index}.image"), "service_{$index}");
                        } elseif (isset($serviceItem['existing_image'])) {
                            $serviceData['image'] = $serviceItem['existing_image'];
                        }
                        
                        $services[] = $serviceData;
                    }
                }
                $validated['services'] = !empty($services) ? $services : null;
            }

            // Handle roofing options with image management
            if ($request->has('roofing_options')) {
                $roofingOptions = [];
                foreach ($request->roofing_options as $index => $option) {
                    if (!empty($option['title']) && !empty($option['description'])) {
                        $optionData = [
                            'title' => $option['title'],
                            'description' => $option['description']
                        ];
                        
                        // Handle option image upload/update
                        if ($request->hasFile("roofing_options.{$index}.image")) {
                            // Delete old option image if exists
                            if (isset($service->roofing_options[$index]['image'])) {
                                $this->deleteImage($service->roofing_options[$index]['image']);
                            }
                            $optionData['image'] = $this->handleImageUpload($request->file("roofing_options.{$index}.image"), "option_{$index}");
                        } elseif (isset($option['existing_image'])) {
                            $optionData['image'] = $option['existing_image'];
                        }
                        
                        $roofingOptions[] = $optionData;
                    }
                }
                $validated['roofing_options'] = !empty($roofingOptions) ? $roofingOptions : null;
            }

            // Handle process steps
            if ($request->has('process_steps')) {
                $processSteps = [];
                foreach ($request->process_steps as $step) {
                    if (!empty($step['title']) && !empty($step['description'])) {
                        $processSteps[] = [
                            'title' => $step['title'],
                            'description' => $step['description'],
                            'icon' => $step['icon'] ?? null
                        ];
                    }
                }
                $validated['process_steps'] = !empty($processSteps) ? $processSteps : null;
            }

            // Handle why work with us
            if ($request->has('why_work_with_us')) {
                $whyWorkWithUs = [];
                foreach ($request->why_work_with_us as $item) {
                    if (!empty($item['title']) && !empty($item['description'])) {
                        $whyWorkWithUs[] = [
                            'title' => $item['title'],
                            'description' => $item['description'],
                            'icon' => $item['icon'] ?? null
                        ];
                    }
                }
                $validated['why_work_with_us'] = !empty($whyWorkWithUs) ? $whyWorkWithUs : null;
            }

            $service->update($validated);

            return redirect()->route('admin.services.index')
                ->with('success', 'Service updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error updating service: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified service from storage.
     */
    public function destroy(Service $service)
    {
        try {
            // Prevent deletion if service has children
            if ($service->children()->count() > 0) {
                return redirect()->back()
                    ->with('error', 'Cannot delete service that has sub-services.');
            }

            // Delete featured image
            if ($service->featured_image) {
                $this->deleteImage($service->featured_image);
            }

            // Delete service images
            if ($service->services && is_array($service->services)) {
                foreach ($service->services as $serviceItem) {
                    if (isset($serviceItem['image'])) {
                        $this->deleteImage($serviceItem['image']);
                    }
                }
            }

            // Delete roofing option images
            if ($service->roofing_options && is_array($service->roofing_options)) {
                foreach ($service->roofing_options as $option) {
                    if (isset($option['image'])) {
                        $this->deleteImage($option['image']);
                    }
                }
            }

            $service->delete();

            return redirect()->route('admin.services.index')
                ->with('success', 'Service deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting service: ' . $e->getMessage());
        }
    }

    /**
     * Toggle service status
     */
    public function toggleStatus(Service $service)
    {
        $service->update(['is_active' => !$service->is_active]);
        
        $status = $service->is_active ? 'activated' : 'deactivated';
        
        return redirect()->back()
            ->with('success', "Service {$status} successfully.");
    }
    
        /**
     * Toggle featured status
     */
    public function toggleFeatured(Service $service)
    {
        $service->update(['is_featured' => !$service->is_featured]);
        
        $status = $service->is_featured ? 'featured' : 'unfeatured';
        
        return redirect()->back()
            ->with('success', "Service {$status} successfully.");
    }

    /**
     * Handle image upload
     */
    protected function handleImageUpload($file, $type)
    {
        $baseName = 'service_' . $type . '_' . Str::uuid();
        $originalExtension = $file->getClientOriginalExtension();
        $destinationPath = public_path('storage/services');
        
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $originalName = $baseName . '.' . $originalExtension;
        $file->move($destinationPath, $originalName);

        return 'services/' . $originalName;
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