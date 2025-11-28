@extends('layouts.app')

@section('title', isset($serviceArea) ? 'Edit Service Area' : 'Create Service Area')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">{{ isset($serviceArea) ? 'Edit Service Area' : 'Create New Service Area' }}</h1>
            <p class="welcome-message">{{ isset($serviceArea) ? 'Update service area details' : 'Add a new service area where your company operates' }}</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.service-areas.index') }}">Service Areas</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ isset($serviceArea) ? 'Edit' : 'Create' }}</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-header">
                <h3 class="card-title-text">Service Area Details</h3>
            </div>
            <div class="card-body">
                <form action="{{ isset($serviceArea) ? route('admin.service-areas.update', $serviceArea->id) : route('admin.service-areas.store') }}" method="POST">
                    @csrf
                    @if(isset($serviceArea))
                        @method('PUT')
                    @endif

                    <div class="form-grid">
                        <!-- Basic Information Section -->
                        <div class="form-section">
                            <h4 class="section-title">Basic Information</h4>
                            
                            <div class="form-group">
                                <label for="name" class="form-label">Service Area Name *</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="{{ old('name', $serviceArea->name ?? '') }}" required>
                                @error('name')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="slug" class="form-label">Slug</label>
                                <input type="text" class="form-control" id="slug" name="slug" 
                                       value="{{ old('slug', $serviceArea->slug ?? '') }}" placeholder="Will be generated automatically">
                                @error('slug')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="county" class="form-label">County</label>
                                <input type="text" class="form-control" id="county" name="county" 
                                       value="{{ old('county', $serviceArea->county ?? '') }}" placeholder="e.g., Washington County">
                                @error('county')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="state" class="form-label">State</label>
                                <select class="form-control" id="state" name="state" required>
                                    <option value="">Select State</option>
                                    <option value="RI" {{ old('state', $serviceArea->state ?? '') == 'RI' ? 'selected' : '' }}>Rhode Island</option>
                                    <option value="MA" {{ old('state', $serviceArea->state ?? '') == 'MA' ? 'selected' : '' }}>Massachusetts</option>
                                    <option value="CT" {{ old('state', $serviceArea->state ?? '') == 'CT' ? 'selected' : '' }}>Connecticut</option>
                                </select>
                                @error('state')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                                           value="1" {{ old('is_active', $serviceArea->is_active ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active Service Area</label>
                                </div>
                                @error('is_active')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="form-section">
                            <h4 class="section-title">Content</h4>
                            
                            <div class="form-group">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control rich-text" id="description" name="description" 
                                          rows="6">{{ old('description', $serviceArea->description ?? '') }}</textarea>
                                @error('description')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="featured_image" class="form-label">Featured Image Path</label>
                                <input type="text" class="form-control" id="featured_image" name="featured_image" 
                                       value="{{ old('featured_image', $serviceArea->featured_image ?? '') }}" placeholder="e.g., service-areas/narragansett.jpg">
                                @error('featured_image')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Services Section -->
                        <div class="form-section">
                            <h4 class="section-title">Available Services</h4>
                            
                            <div class="form-group">
                                <label class="form-label">Select Services Available in This Area</label>
                                <div class="services-checkbox-group">
                                    @foreach($services as $id => $title)
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="service_{{ $id }}" 
                                               name="services[]" value="{{ $id }}"
                                               {{ in_array($id, $selectedServices ?? []) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="service_{{ $id }}">
                                            {{ $title }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                                @error('services')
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
                                       value="{{ old('meta_title', $serviceArea->meta_title ?? '') }}">
                                @error('meta_title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="meta_description" class="form-label">Meta Description</label>
                                <textarea class="form-control" id="meta_description" name="meta_description" 
                                          rows="3">{{ old('meta_description', $serviceArea->meta_description ?? '') }}</textarea>
                                @error('meta_description')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" 
                                       value="{{ old('meta_keywords', $serviceArea->meta_keywords ?? '') }}">
                                @error('meta_keywords')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            {{ isset($serviceArea) ? 'Update Service Area' : 'Create Service Area' }}
                        </button>
                        <a href="{{ route('admin.service-areas.index') }}" class="btn btn-secondary">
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

@push('styles')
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
    list-style: none;
    display: flex;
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
    margin-bottom: 0.5rem;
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

.services-checkbox-group {
    max-height: 300px;
    overflow-y: auto;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 1rem;
    background: white;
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
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate slug from name
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    
    if (nameInput && slugInput) {
        nameInput.addEventListener('blur', function() {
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
});
</script>
@endpush