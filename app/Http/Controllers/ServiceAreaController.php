<?php

namespace App\Http\Controllers;

use App\Models\ServiceArea;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceAreaController extends Controller
{
    /**
     * Display a listing of the service areas.
     */
    public function index()
    {
        $serviceAreas = ServiceArea::active()
            ->ordered()
            ->get();

        return view('frontend.service-areas.index', compact('serviceAreas'));
    }

    /**
     * Display the specified service area.
     */
    public function show($slug)
    {
        $serviceArea = ServiceArea::where('slug', $slug)
            ->with(['services' => function($query) {
                $query->where('is_active', true)
                      ->orderBy('service_area_services.order')
                      ->orderBy('services.order');
            }])
            ->active()
            ->firstOrFail();

        $allServiceAreas = ServiceArea::active()
            ->ordered()
            ->get();
            
        $services = $serviceArea->services;

        return view('frontend.service-areas.show', compact('serviceArea', 'allServiceAreas','services'));
    }

    /**
     * Admin index - list all service areas
     */
    public function adminIndex()
    {
        $serviceAreas = ServiceArea::withCount('services')
            ->ordered()
            ->paginate(20);

        return view('backend.service-areas.index', compact('serviceAreas'));
    }

    /**
     * Show the form for creating a new service area.
     */
    public function create()
    {
        $services = Service::active()
            ->ordered()
            ->pluck('title', 'id');

        return view('backend.service-areas.form', compact('services'));
    }

    /**
     * Store a newly created service area in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:service_areas,slug',
            'county' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'featured_image' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'is_active' => 'boolean',
            'services' => 'nullable|array',
            'services.*' => 'exists:services,id'
        ]);

        $serviceArea = ServiceArea::create($validated);

        // Sync services if provided
        if (isset($validated['services'])) {
            $serviceArea->services()->sync($validated['services']);
        }

        return redirect()->route('admin.service-areas.index')
            ->with('success', 'Service area created successfully.');
    }

    /**
     * Show the form for editing the specified service area.
     */
    public function edit(ServiceArea $serviceArea)
    {
        $services = Service::active()
            ->ordered()
            ->pluck('title', 'id');

        $selectedServices = $serviceArea->services->pluck('id')->toArray();

        return view('backend.service-areas.form', compact('serviceArea', 'services', 'selectedServices'));
    }

    /**
     * Update the specified service area in storage.
     */
    public function update(Request $request, ServiceArea $serviceArea)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:service_areas,slug,' . $serviceArea->id,
            'county' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'featured_image' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'is_active' => 'boolean',
            'services' => 'nullable|array',
            'services.*' => 'exists:services,id'
        ]);

        $serviceArea->update($validated);

        // Sync services if provided
        if (isset($validated['services'])) {
            $serviceArea->services()->sync($validated['services']);
        } else {
            $serviceArea->services()->detach();
        }

        return redirect()->route('admin.service-areas.index')
            ->with('success', 'Service area updated successfully.');
    }

    /**
     * Remove the specified service area from storage.
     */
    public function destroy(ServiceArea $serviceArea)
    {
        $serviceArea->delete();

        return redirect()->route('admin.service-areas.index')
            ->with('success', 'Service area deleted successfully.');
    }

    /**
     * Toggle service area status
     */
    public function toggleStatus(ServiceArea $serviceArea)
    {
        $serviceArea->update(['is_active' => !$serviceArea->is_active]);
        
        $status = $serviceArea->is_active ? 'activated' : 'deactivated';
        
        return redirect()->back()
            ->with('success', "Service area {$status} successfully.");
    }
}