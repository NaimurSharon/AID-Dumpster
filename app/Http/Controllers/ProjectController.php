<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\HowWeWork;

class ProjectController extends Controller
{
    /**
     * Display a listing of the projects.
     */
    public function index()
    {
        $projects = Project::where('status', 'completed')
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('frontend.project.index', compact('projects'));
    }

    /**
     * Display the specified project.
     */
    public function show($slug)
    {
        $project = Project::where('slug', $slug)
            ->firstOrFail();
    
        $galleryImages = $project->gallery_images ?? [];
        
        // Fetch related projects (same project type, excluding current project)
        $relatedProjects = Project::where('id', '!=', $project->id)
            ->where('status', 'completed')
            ->orderBy('is_featured', 'desc')
            ->orderBy('completion_date', 'desc')
            ->limit(3)
            ->get();
        
        // Fetching the HowWeWork data
        $howWeWork = HowWeWork::active()->ordered()->get()->map(function ($item) {
            return [
                'icon' => $item->icon,
                'title' => $item->title,
                'description' => $item->description,
            ];
        });
    
        return view('frontend.project.show', compact('project', 'howWeWork', 'galleryImages', 'relatedProjects'));
    }

    /**
     * Admin index - list all projects
     */
    public function adminIndex()
    {
        $projects = Project::orderBy('order')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('backend.project.index', compact('projects'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create()
    {
        return view('backend.project.form');
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug',
            'description' => 'nullable|string',
            'project_type' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'completion_date' => 'nullable|string|max:100',
            'scope_of_work' => 'nullable|array',
            'scope_of_work.*' => 'nullable|string|max:255',
            'project_challenge' => 'nullable|string',
            'project_solution' => 'nullable|string',
            'project_result' => 'nullable|string',
            'client_testimonial' => 'nullable|string',
            'client_name' => 'nullable|string|max:255',
            'map_embed_code' => 'nullable|string',
            'before_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'after_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'video_url' => 'nullable|url|max:500',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'is_featured' => 'boolean',
            'order' => 'nullable|integer',
            'status' => 'required|in:completed,in_progress,upcoming'
        ]);

        try {
            // Auto-generate slug if not provided
            if (empty($validated['slug'])) {
                $validated['slug'] = Str::slug($validated['title']);
            }
            
            if (!empty($validated['video_url'])) {
                $validated['video_url'] = $this->normalizeYouTubeUrl($validated['video_url']);
            }

            // Handle image uploads
            $imageFields = ['featured_image', 'before_image', 'after_image'];
            foreach ($imageFields as $field) {
                if ($request->hasFile($field)) {
                    $validated[$field] = $this->handleImageUpload($request->file($field), $field);
                }
            }

            // Handle scope of work
            if ($request->has('scope_of_work')) {
                $scopeOfWork = array_filter($request->scope_of_work);
                $validated['scope_of_work'] = !empty($scopeOfWork) ? json_encode($scopeOfWork) : null;
            }

            $project = Project::create($validated);

            return redirect()->route('admin.projects.index')
                ->with('success', 'Project created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error creating project: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified project in storage.
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug,' . $project->id,
            'description' => 'nullable|string',
            'project_type' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'completion_date' => 'nullable|string|max:100',
            'scope_of_work' => 'nullable|array',
            'scope_of_work.*' => 'nullable|string|max:255',
            'project_challenge' => 'nullable|string',
            'project_solution' => 'nullable|string',
            'project_result' => 'nullable|string',
            'client_testimonial' => 'nullable|string',
            'client_name' => 'nullable|string|max:255',
            'map_embed_code' => 'nullable|string',
            'before_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'after_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'video_url' => 'nullable|url|max:500',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'is_featured' => 'boolean',
            'order' => 'nullable|integer',
            'status' => 'required|in:completed,in_progress,upcoming'
        ]);

        try {
            // Auto-generate slug if not provided
            if (empty($validated['slug'])) {
                $validated['slug'] = Str::slug($validated['title']);
            }
            
            if (!empty($validated['video_url'])) {
                $validated['video_url'] = $validated['video_url'];
            }

            // Handle image uploads and delete old images
            $imageFields = [
                'featured_image' => $project->featured_image,
                'before_image' => $project->before_image,
                'after_image' => $project->after_image
            ];

            foreach ($imageFields as $field => $oldImage) {
                if ($request->hasFile($field)) {
                    // Delete old image
                    if ($oldImage) {
                        $this->deleteImage($oldImage);
                    }
                    $validated[$field] = $this->handleImageUpload($request->file($field), $field);
                }
            }

            // Handle scope of work
            if ($request->has('scope_of_work')) {
                $scopeOfWork = array_filter($request->scope_of_work);
                $validated['scope_of_work'] = !empty($scopeOfWork) ? json_encode($scopeOfWork) : null;
            }

            $project->update($validated);

            return redirect()->route('admin.projects.index')
                ->with('success', 'Project updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error updating project: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project)
    {
        return view('backend.project.form', compact('project'));
    }

    /**
     * Remove the specified project from storage.
     */
    public function destroy(Project $project)
    {
        try {
            // Delete all images
            $imageFields = ['featured_image', 'before_image', 'after_image'];
            foreach ($imageFields as $field) {
                if ($project->$field) {
                    $this->deleteImage($project->$field);
                }
            }

            $project->delete();

            return redirect()->route('admin.projects.index')
                ->with('success', 'Project deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting project: ' . $e->getMessage());
        }
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(Project $project)
    {
        $project->update(['is_featured' => !$project->is_featured]);
        
        $status = $project->is_featured ? 'featured' : 'unfeatured';
        
        return redirect()->back()
            ->with('success', "Project {$status} successfully.");
    }

    /**
     * Handle image upload
     */
    protected function handleImageUpload($file, $type)
    {
        $baseName = 'project_' . $type . '_' . Str::uuid();
        $originalExtension = $file->getClientOriginalExtension();
        $destinationPath = public_path('storage/projects');
        
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $originalName = $baseName . '.' . $originalExtension;
        $file->move($destinationPath, $originalName);

        return 'projects/' . $originalName;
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