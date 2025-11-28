@extends('layouts.app')

@section('title', isset($project) ? 'Edit Project' : 'Create Project')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">{{ isset($project) ? 'Edit Project' : 'Create New Project' }}</h1>
            <p class="welcome-message">{{ isset($project) ? 'Update project details' : 'Add a new project to showcase your work' }}</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.projects.index') }}">Projects</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ isset($project) ? 'Edit' : 'Create' }}</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-header">
                <h3 class="card-title-text">Project Details</h3>
            </div>
            <div class="card-body">
                <form action="{{ isset($project) ? route('admin.projects.update', $project->id) : route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($project))
                        @method('PUT')
                    @endif

                    <div class="form-grid">
                        <!-- Basic Information Section -->
                        <div class="form-section">
                            <h4 class="section-title">Basic Information</h4>
                            
                            <div class="form-group">
                                <label for="title" class="form-label">Project Title *</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="{{ old('title', $project->title ?? '') }}" required>
                                @error('title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="slug" class="form-label">Slug</label>
                                <input type="text" class="form-control" id="slug" name="slug" 
                                       value="{{ old('slug', $project->slug ?? '') }}" placeholder="Will be generated automatically">
                                @error('slug')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="project_type" class="form-label">Project Type</label>
                                <input type="text" class="form-control" id="project_type" name="project_type" 
                                       value="{{ old('project_type', $project->project_type ?? '') }}" placeholder="e.g., Residential Roofing, Commercial Roofing">
                                @error('project_type')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="location" name="location" 
                                       value="{{ old('location', $project->location ?? '') }}" placeholder="e.g., Narragansett, RI">
                                @error('location')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="completion_date" class="form-label">Completion Date</label>
                                <input type="text" class="form-control" id="completion_date" name="completion_date" 
                                       value="{{ old('completion_date', $project->completion_date ?? '') }}" placeholder="e.g., August 2023">
                                @error('completion_date')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="order" class="form-label">Display Order</label>
                                <input type="number" class="form-control" id="order" name="order" 
                                       value="{{ old('order', $project->order ?? 0) }}" min="0">
                                @error('order')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <!-- Status and Featured -->
                            <div class="form-group">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="completed" {{ old('status', $project->status ?? '') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="in_progress" {{ old('status', $project->status ?? '') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="upcoming" {{ old('status', $project->status ?? '') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                                </select>
                                @error('status')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" 
                                           value="1" {{ old('is_featured', $project->is_featured ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_featured">Featured Project</label>
                                </div>
                                @error('is_featured')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                            
                        </div>

                        <!-- Media Uploads Section -->
                        <div class="form-section">
                            <h4 class="section-title">Media Uploads</h4>
                            
                            <!-- Featured Image -->
                            <div class="form-group">
                                <label for="featured_image" class="form-label">Featured Image</label>
                                <input type="file" class="form-control" id="featured_image" name="featured_image" 
                                       accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                @error('featured_image')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                                @if(isset($project) && $project->featured_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('public/storage/' . $project->featured_image) }}" 
                                             alt="Current featured image" 
                                             class="img-thumbnail" 
                                             style="max-height: 150px;">
                                        <small class="d-block text-muted mt-1">Current featured image</small>
                                    </div>
                                @endif
                            </div>

                            <!-- Before Image -->
                            <div class="form-group">
                                <label for="before_image" class="form-label">Before Image</label>
                                <input type="file" class="form-control" id="before_image" name="before_image" 
                                       accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                @error('before_image')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                                @if(isset($project) && $project->before_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('public/storage/' . $project->before_image) }}" 
                                             alt="Current before image" 
                                             class="img-thumbnail" 
                                             style="max-height: 150px;">
                                        <small class="d-block text-muted mt-1">Current before image</small>
                                    </div>
                                @endif
                            </div>

                            <!-- After Image -->
                            <div class="form-group">
                                <label for="after_image" class="form-label">After Image</label>
                                <input type="file" class="form-control" id="after_image" name="after_image" 
                                       accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                @error('after_image')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                                @if(isset($project) && $project->after_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('public/storage/' . $project->after_image) }}" 
                                             alt="Current after image" 
                                             class="img-thumbnail" 
                                             style="max-height: 150px;">
                                        <small class="d-block text-muted mt-1">Current after image</small>
                                    </div>
                                @endif
                            </div>

                            <!-- YouTube Video -->
                            <div class="form-group">
                                <label for="video_url" class="form-label">YouTube Video URL</label>
                                <input type="text" class="form-control" id="video_url" name="video_url" 
                                       value="{{ old('video_url', $project->video_url ?? '') }}" 
                                       placeholder="https://www.youtube.com/watch?v=jYRYWOPoYvo">
                                @error('video_url')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            
                                @if(isset($project) && $project->video_url)
                                    <div class="mt-2">
                                        <iframe width="250" height="150"
                                            src="https://www.youtube.com/embed/{{ \Illuminate\Support\Str::after($project->video_url, 'v=') }}"
                                            frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            allowfullscreen>
                                        </iframe>
                                    </div>
                                @endif
                            </div>


                        </div>

                        <!-- Project Content Section -->
                        <div class="form-section">
                            <h4 class="section-title">Project Content</h4>
                            
                            <div class="form-group">
                                <label for="description" class="form-label">Project Overview</label>
                                <textarea class="form-control rich-text" id="description" name="description" 
                                          rows="4">{{ old('description', $project->description ?? '') }}</textarea>
                                @error('description')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Scope of Work - Dynamic Sections -->
                            <div class="form-group">
                                <label class="form-label">Scope of Work</label>
                                <div id="scope-sections">
                                    @php
                                        $scopeItems = is_array($project->scope_of_work ?? null) ? $project->scope_of_work : 
                                                    (is_string($project->scope_of_work ?? null) ? array_map('trim', explode(',', $project->scope_of_work)) : []);
                                        $scopeItems = array_filter($scopeItems);
                                    @endphp
                                    
                                    @foreach($scopeItems as $index => $item)
                                    <div class="scope-section border p-3 mb-3 position-relative">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Work Item *</label>
                                            <input type="text" name="scope_of_work[]" class="form-control" value="{{ $item }}" required>
                                        </div>
                                        @if($index > 0)
                                        <button type="button" class="btn btn-sm btn-danger remove-scope-section position-absolute" style="right: 15px; top: 15px;">×</button>
                                        @endif
                                    </div>
                                    @endforeach
                                    
                                    @if(empty($scopeItems))
                                    <div class="scope-section border p-3 mb-3 position-relative">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Work Item *</label>
                                            <input type="text" name="scope_of_work[]" class="form-control" placeholder="e.g., Complete roof tear-off">
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <button type="button" class="btn btn-sm btn-primary" id="add-scope-section">Add Work Item</button>
                                @error('scope_of_work')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="project_challenge" class="form-label">Project Challenge</label>
                                <textarea class="form-control rich-text" id="project_challenge" name="project_challenge" 
                                          rows="4">{{ old('project_challenge', $project->project_challenge ?? '') }}</textarea>
                                @error('project_challenge')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="project_solution" class="form-label">Project Solution</label>
                                <textarea class="form-control rich-text" id="project_solution" name="project_solution" 
                                          rows="4">{{ old('project_solution', $project->project_solution ?? '') }}</textarea>
                                @error('project_solution')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="project_result" class="form-label">Project Result</label>
                                <textarea class="form-control rich-text" id="project_result" name="project_result" 
                                          rows="4">{{ old('project_result', $project->project_result ?? '') }}</textarea>
                                @error('project_result')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Client Testimonial Section -->
                        <div class="form-section">
                            <h4 class="section-title">Client Testimonial</h4>
                            
                            <div class="form-group">
                                <label for="client_testimonial" class="form-label">Testimonial Quote</label>
                                <textarea class="form-control" id="client_testimonial" name="client_testimonial" 
                                          rows="3">{{ old('client_testimonial', $project->client_testimonial ?? '') }}</textarea>
                                @error('client_testimonial')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="client_name" class="form-label">Client Name</label>
                                <input type="text" class="form-control" id="client_name" name="client_name" 
                                       value="{{ old('client_name', $project->client_name ?? '') }}">
                                @error('client_name')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="map_embed_code" class="form-label">Google Map Embed Code</label>
                                <textarea class="form-control" id="map_embed_code" name="map_embed_code" 
                                          rows="3" placeholder="Paste Google Maps iframe code here">{{ old('map_embed_code', $project->map_embed_code ?? '') }}</textarea>
                                @error('map_embed_code')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- SEO Settings Section -->
                        <div class="form-section">
                            <h4 class="section-title">SEO Settings</h4>
                            
                            <div class="form-group">
                                <label for="meta_title" class="form-label">Meta Title</label>
                                <input type="text" class="form-control" id="meta_title" name="meta_title" 
                                       value="{{ old('meta_title', $project->meta_title ?? '') }}">
                                @error('meta_title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="meta_description" class="form-label">Meta Description</label>
                                <textarea class="form-control" id="meta_description" name="meta_description" 
                                          rows="3">{{ old('meta_description', $project->meta_description ?? '') }}</textarea>
                                @error('meta_description')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" 
                                       value="{{ old('meta_keywords', $project->meta_keywords ?? '') }}">
                                @error('meta_keywords')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            {{ isset($project) ? 'Update Project' : 'Create Project' }}
                        </button>
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

<style>
.dashboard-container {
    padding: 1.5rem;
    min-height: 100vh;
    background-color: #f8fafc;
}

.dashboard-header {
    margin-bottom: 2rem;
}

.page-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 0.5rem 0;
}

.welcome-message {
    color: #64748b;
    margin: 0;
}

.luxury-breadcrumb {
    background-color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.breadcrumb {
    margin: 0;
    padding: 0;
    display: flex;
    list-style: none;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: ">";
    padding: 0 0.5rem;
    color: #94a3b8;
}

.breadcrumb-item a {
    color: #64748b;
    text-decoration: none;
}

.breadcrumb-item.active {
    color: #1e293b;
}

.luxury-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
}

.card-header {
    padding: 1.5rem;
    border-bottom: 1px solid #e2e8f0;
}

.card-title-text {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
}

.card-body {
    padding: 1.5rem;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-bottom: 2rem;
}

@media (max-width: 1200px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
}

.form-section {
    background: #f8fafc;
    padding: 1.5rem;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
}

.section-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 1rem 0;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #4361ee;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    font-weight: 500;
    color: #374151;
    margin-bottom: 0.5rem;
}

.form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.875rem;
    transition: border-color 0.2s;
    font-family: inherit;
}

.form-control:focus {
    outline: none;
    border-color: #4361ee;
    box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
}

.form-check {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.form-check-input {
    width: 18px;
    height: 18px;
    margin: 0;
}

.form-check-label {
    margin: 0;
    font-weight: 500;
}

.form-text {
    display: block;
    margin-top: 0.25rem;
    font-size: 0.75rem;
    color: #6b7280;
    font-style: italic;
}

.error-message {
    display: block;
    margin-top: 0.25rem;
    font-size: 0.75rem;
    color: #ef4444;
}

.rich-text {
    min-height: 120px;
    resize: vertical;
}

.form-actions {
    display: flex;
    gap: 1rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e2e8f0;
}

.btn {
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-primary {
    background: #4361ee;
    color: white;
}

.btn-primary:hover {
    background: #3a56d4;
    transform: translateY(-1px);
}

.btn-secondary {
    background: #6b7280;
    color: white;
}

.btn-secondary:hover {
    background: #4b5563;
}

.img-thumbnail {
    max-width: 100%;
    height: auto;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 0.25rem;
    background-color: #fff;
}

/* JSON textarea styling */
textarea.form-control {
    font-family: 'Courier New', monospace;
    font-size: 0.8rem;
}

@media (max-width: 768px) {
    .dashboard-container {
        padding: 1rem;
    }
    
    .form-grid {
        gap: 1rem;
    }
    
    .form-section {
        padding: 1rem;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}

.dynamic-section {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1rem;
    position: relative;
    background: white;
}

.remove-section-btn {
    position: absolute;
    right: 15px;
    top: 15px;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    line-height: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate slug from title
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    
    if (titleInput && slugInput) {
        titleInput.addEventListener('blur', function() {
            if (!slugInput.value) {
                const slug = this.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9 -]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
                slugInput.value = slug;
            }
        });
    }

    // Initialize rich text editor if available
    if (typeof tinymce !== 'undefined') {
        tinymce.init({
            selector: '.rich-text',
            plugins: 'link lists table code',
            toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | link table | code',
            menubar: false,
            height: 200
        });
    }

    // Dynamic Sections Functionality
    let scopeSectionCount = {{ count(is_array($project->scope_of_work ?? null) ? $project->scope_of_work : (is_string($project->scope_of_work ?? null) ? array_map('trim', explode(',', $project->scope_of_work)) : [])) }};
    let serviceSectionCount = {{ count($project->services ?? []) }};
    let roofingOptionSectionCount = {{ count($project->roofing_options ?? []) }};
    let processStepSectionCount = {{ count($project->process_steps ?? []) }};

    // Scope of Work Sections
    const addScopeSectionBtn = document.getElementById('add-scope-section');
    if (addScopeSectionBtn) {
        addScopeSectionBtn.addEventListener('click', function() {
            const newSection = document.createElement('div');
            newSection.className = 'scope-section border p-3 mb-3 position-relative';
            newSection.innerHTML = `
                <div class="form-group mb-3">
                    <label class="form-label">Work Item *</label>
                    <input type="text" name="scope_of_work[]" class="form-control" placeholder="e.g., Complete roof tear-off" required>
                </div>
                <button type="button" class="btn btn-sm btn-danger remove-scope-section position-absolute" style="right: 15px; top: 15px;">×</button>
            `;
            document.getElementById('scope-sections').appendChild(newSection);
            scopeSectionCount++;
        });
    }

    // Services Sections
    const addServiceSectionBtn = document.getElementById('add-service-section');
    if (addServiceSectionBtn) {
        addServiceSectionBtn.addEventListener('click', function() {
            const newSection = document.createElement('div');
            newSection.className = 'service-section border p-3 mb-3 position-relative';
            newSection.innerHTML = `
                <div class="form-group mb-3">
                    <label class="form-label">Service Title *</label>
                    <input type="text" name="services[${serviceSectionCount}][title]" class="form-control" placeholder="e.g., Roof Replacement" required>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Service Description *</label>
                    <textarea name="services[${serviceSectionCount}][description]" class="form-control" rows="3" placeholder="Describe the service..." required></textarea>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Service Image</label>
                    <input type="file" name="services[${serviceSectionCount}][image]" class="form-control" accept="image/*">
                </div>
                <button type="button" class="btn btn-sm btn-danger remove-service-section position-absolute" style="right: 15px; top: 15px;">×</button>
            `;
            document.getElementById('services-sections').appendChild(newSection);
            serviceSectionCount++;
        });
    }

    // Roofing Options Sections
    const addRoofingOptionSectionBtn = document.getElementById('add-roofing-option-section');
    if (addRoofingOptionSectionBtn) {
        addRoofingOptionSectionBtn.addEventListener('click', function() {
            const newSection = document.createElement('div');
            newSection.className = 'roofing-option-section border p-3 mb-3 position-relative';
            newSection.innerHTML = `
                <div class="form-group mb-3">
                    <label class="form-label">Option Title *</label>
                    <input type="text" name="roofing_options[${roofingOptionSectionCount}][title]" class="form-control" placeholder="e.g., Asphalt Shingles" required>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Option Description *</label>
                    <textarea name="roofing_options[${roofingOptionSectionCount}][description]" class="form-control" rows="3" placeholder="Describe the roofing option..." required></textarea>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Option Image</label>
                    <input type="file" name="roofing_options[${roofingOptionSectionCount}][image]" class="form-control" accept="image/*">
                </div>
                <button type="button" class="btn btn-sm btn-danger remove-roofing-option-section position-absolute" style="right: 15px; top: 15px;">×</button>
            `;
            document.getElementById('roofing-options-sections').appendChild(newSection);
            roofingOptionSectionCount++;
        });
    }

    // Process Steps Sections
    const addProcessStepSectionBtn = document.getElementById('add-process-step-section');
    if (addProcessStepSectionBtn) {
        addProcessStepSectionBtn.addEventListener('click', function() {
            const newSection = document.createElement('div');
            newSection.className = 'process-step-section border p-3 mb-3 position-relative';
            newSection.innerHTML = `
                <div class="form-group mb-3">
                    <label class="form-label">Step Title *</label>
                    <input type="text" name="process_steps[${processStepSectionCount}][title]" class="form-control" placeholder="e.g., Roof Inspection" required>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Step Description *</label>
                    <textarea name="process_steps[${processStepSectionCount}][description]" class="form-control" rows="3" placeholder="Describe the process step..." required></textarea>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Step Icon (Font Awesome class)</label>
                    <input type="text" name="process_steps[${processStepSectionCount}][icon]" class="form-control" placeholder="e.g., fas fa-clipboard-check">
                </div>
                <button type="button" class="btn btn-sm btn-danger remove-process-step-section position-absolute" style="right: 15px; top: 15px;">×</button>
            `;
            document.getElementById('process-steps-sections').appendChild(newSection);
            processStepSectionCount++;
        });
    }

    // Remove section handlers
    document.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('remove-scope-section')) {
            e.target.closest('.scope-section').remove();
        }
        if (e.target && e.target.classList.contains('remove-service-section')) {
            e.target.closest('.service-section').remove();
            serviceSectionCount--;
        }
        if (e.target && e.target.classList.contains('remove-roofing-option-section')) {
            e.target.closest('.roofing-option-section').remove();
            roofingOptionSectionCount--;
        }
        if (e.target && e.target.classList.contains('remove-process-step-section')) {
            e.target.closest('.process-step-section').remove();
            processStepSectionCount--;
        }
    });

        // Image preview functionality
    const imageFields = ['featured_image', 'before_image', 'after_image'];
    
    imageFields.forEach(field => {
        const input = document.getElementById(field);
        if (input) {
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        // Remove existing preview if any
                        const existingPreview = document.querySelector(`.${field}-preview`);
                        if (existingPreview) {
                            existingPreview.remove();
                        }
                        
                        // Create new preview
                        const previewDiv = document.createElement('div');
                        previewDiv.className = `mt-2 ${field}-preview`;
                        previewDiv.innerHTML = `
                            <img src="${e.target.result}" alt="Preview" class="img-thumbnail" style="max-height: 150px;">
                            <small class="d-block text-muted mt-1">New image preview</small>
                        `;
                        input.parentNode.appendChild(previewDiv);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });

    // Gallery images preview
    const galleryImagesInput = document.getElementById('gallery_images');
    if (galleryImagesInput) {
        galleryImagesInput.addEventListener('change', function(e) {
            const files = e.target.files;
            if (files && files.length > 0) {
                // Remove existing preview if any
                const existingPreview = document.querySelector('.gallery-images-preview');
                if (existingPreview) {
                    existingPreview.remove();
                }
                
                // Create new preview container
                const previewContainer = document.createElement('div');
                previewContainer.className = 'mt-2 gallery-images-preview';
                previewContainer.innerHTML = '<h6 class="text-muted">New Gallery Images Preview:</h6><div class="row"></div>';
                
                const rowDiv = previewContainer.querySelector('.row');
                
                // Add each image preview
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        const colDiv = document.createElement('div');
                        colDiv.className = 'col-3 mb-2';
                        colDiv.innerHTML = `
                            <img src="${e.target.result}" alt="Preview" class="img-thumbnail" style="max-height: 100px;">
                        `;
                        rowDiv.appendChild(colDiv);
                    };
                    
                    reader.readAsDataURL(file);
                }
                
                galleryImagesInput.parentNode.appendChild(previewContainer);
            }
        });
    }

    // JSON formatting helper
    const jsonTextareas = ['services', 'roofing_options', 'process_steps', 'scope_of_work'];
});
</script>