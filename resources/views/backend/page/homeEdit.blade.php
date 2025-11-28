@extends('layouts.app')

@section('title', 'Edit Home Page')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Edit Home Page</h1>
            <p class="welcome-message">Customize your website's homepage content and appearance</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Home Page</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-header">
                <h3 class="card-title-text">Home Page Content</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.home-page.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-grid">
                        <!-- Hero Section -->
                        <div class="form-section">
                            <h4 class="section-title">Hero Section</h4>
                            
                            <div class="form-group">
                                <label for="hero_title" class="form-label">Hero Title *</label>
                                <input type="text" class="form-control" id="hero_title" name="hero_title" 
                                       value="{{ old('hero_title', $homePage->hero_title) }}" required>
                                @error('hero_title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="hero_subtitle" class="form-label">Hero Subtitle *</label>
                                <textarea class="form-control" id="hero_subtitle" name="hero_subtitle" 
                                          rows="3" required>{{ old('hero_subtitle', $homePage->hero_subtitle) }}</textarea>
                                @error('hero_subtitle')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="hero_button_text" class="form-label">Button Text *</label>
                                <input type="text" class="form-control" id="hero_button_text" name="hero_button_text" 
                                       value="{{ old('hero_button_text', $homePage->hero_button_text) }}" required>
                                @error('hero_button_text')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="hero_background_image" class="form-label">Background Image</label>
                                <input type="file" class="form-control" id="hero_background_image" name="hero_background_image" 
                                       accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                @error('hero_background_image')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                                @if($homePage->hero_background_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('public/storage/' . $homePage->hero_background_image) }}" 
                                             alt="Current hero background" 
                                             class="img-thumbnail" 
                                             style="max-height: 150px;">
                                        <small class="d-block text-muted mt-1">Current background image</small>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Dumpster Services Section -->
                        <div class="form-section">
                            <h4 class="section-title">Dumpster Services Section</h4>
                            
                            <div class="form-group">
                                <label class="form-label">Dumpster Services</label>
                                <div id="features-container">
                                    @php
                                        $features = old('features', $homePage->features ?? []);
                                        if (empty($features)) {
                                            $features = [
                                                ['title' => '', 'description' => '', 'icon' => 'fas fa-check'],
                                                ['title' => '', 'description' => '', 'icon' => 'fas fa-check'],
                                                ['title' => '', 'description' => '', 'icon' => 'fas fa-check']
                                            ];
                                        }
                                    @endphp
                                    
                                    @foreach($features as $index => $feature)
                                    <div class="feature-item card mb-3 p-3">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label class="form-label">Service {{ $index + 1 }} Title *</label>
                                                <input type="text" class="form-control" 
                                                       name="features[{{ $index }}][title]" 
                                                       value="{{ $feature['title'] ?? '' }}" required>
                                            </div>
                                            <div class="col-md-12 mt-2">
                                                <label class="form-label">Description *</label>
                                                <textarea class="form-control" 
                                                          name="features[{{ $index }}][description]" 
                                                          rows="2" required>{{ $feature['description'] ?? '' }}</textarea>
                                            </div>
                                            <div class="col-md-12 mt-2">
                                                <label class="form-label">Icon Class *</label>
                                                <input type="text" class="form-control" 
                                                       name="features[{{ $index }}][icon]" 
                                                       value="{{ $feature['icon'] ?? 'fas fa-check' }}" 
                                                       placeholder="fas fa-check" required>
                                                <small class="form-text">Use Font Awesome icon classes</small>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @error('features.*')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="why_work_button_text" class="form-label">Get Quote Button Text *</label>
                                <input type="text" class="form-control" id="why_work_button_text" name="why_work_button_text" 
                                       value="{{ old('why_work_button_text', $homePage->why_work_button_text) }}" required>
                                @error('why_work_button_text')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Same-Day Delivery Section -->
                        <div class="form-section">
                            <h4 class="section-title">Same-Day Delivery Section</h4>
                            
                            <div class="form-group">
                                <label for="warranty_title" class="form-label">Delivery Title *</label>
                                <input type="text" class="form-control" id="warranty_title" name="warranty_title" 
                                       value="{{ old('warranty_title', $homePage->warranty_title) }}" required>
                                @error('warranty_title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="warranty_content" class="form-label">Delivery Content *</label>
                                <textarea class="form-control" id="warranty_content" name="warranty_content" 
                                          rows="4" required>{{ old('warranty_content', $homePage->warranty_content) }}</textarea>
                                @error('warranty_content')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="warranty_badge_text" class="form-label">Badge Text *</label>
                                <input type="text" class="form-control" id="warranty_badge_text" name="warranty_badge_text" 
                                       value="{{ old('warranty_badge_text', $homePage->warranty_badge_text) }}" required>
                                @error('warranty_badge_text')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="warranty_background_image" class="form-label">Background Image</label>
                                <input type="file" class="form-control" id="warranty_background_image" name="warranty_background_image" 
                                       accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                @error('warranty_background_image')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                                @if($homePage->warranty_background_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('public/storage/' . $homePage->warranty_background_image) }}" 
                                             alt="Current delivery background" 
                                             class="img-thumbnail" 
                                             style="max-height: 150px;">
                                        <small class="d-block text-muted mt-1">Current background image</small>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Additional Information Section -->
                        <div class="form-section">
                            <h4 class="section-title">Additional Information Section</h4>
                            
                            <div class="form-group">
                                <label for="estimator_title" class="form-label">Information Title *</label>
                                <input type="text" class="form-control" id="estimator_title" name="estimator_title" 
                                       value="{{ old('estimator_title', $homePage->estimator_title) }}" required>
                                @error('estimator_title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="estimator_subtitle" class="form-label">Information Content *</label>
                                <textarea class="form-control" id="estimator_subtitle" name="estimator_subtitle" 
                                          rows="3" required>{{ old('estimator_subtitle', $homePage->estimator_subtitle) }}</textarea>
                                @error('estimator_subtitle')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="estimator_form_title" class="form-label">Form Title *</label>
                                <input type="text" class="form-control" id="estimator_form_title" name="estimator_form_title" 
                                       value="{{ old('estimator_form_title', $homePage->estimator_form_title) }}" required>
                                @error('estimator_form_title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="estimator_button_text" class="form-label">Button Text *</label>
                                <input type="text" class="form-control" id="estimator_button_text" name="estimator_button_text" 
                                       value="{{ old('estimator_button_text', $homePage->estimator_button_text) }}" required>
                                @error('estimator_button_text')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="estimator_image" class="form-label">Information Image</label>
                                <input type="file" class="form-control" id="estimator_image" name="estimator_image" 
                                       accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                @error('estimator_image')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                                @if($homePage->estimator_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('public/storage/' . $homePage->estimator_image) }}" 
                                             alt="Current information image" 
                                             class="img-thumbnail" 
                                             style="max-height: 150px;">
                                        <small class="d-block text-muted mt-1">Current information image</small>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Why Choose Us Section -->
                        <div class="form-section">
                            <h4 class="section-title">Why Choose Us Section</h4>
                            
                            <div class="form-group">
                                <label for="meta_title" class="form-label">Section Title</label>
                                <input type="text" class="form-control" id="meta_title" name="meta_title" 
                                       value="{{ old('meta_title', $homePage->meta_title) }}">
                                @error('meta_title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="meta_description" class="form-label">Section Description</label>
                                <textarea class="form-control" id="meta_description" name="meta_description" 
                                          rows="3">{{ old('meta_description', $homePage->meta_description) }}</textarea>
                                @error('meta_description')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="meta_keywords" class="form-label">Benefits List</label>
                                <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" 
                                       value="{{ old('meta_keywords', $homePage->meta_keywords) }}">
                                @error('meta_keywords')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Update Home Page
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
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

@media (max-width: 1024px) {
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
}

.error-message {
    display: block;
    margin-top: 0.25rem;
    font-size: 0.75rem;
    color: #ef4444;
}

.feature-item {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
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
    // Image preview functionality
    const imageInputs = ['hero_background_image', 'warranty_background_image', 'estimator_image'];
    
    imageInputs.forEach(inputId => {
        const input = document.getElementById(inputId);
        if (input) {
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        // Remove existing preview if any
                        const existingPreview = document.querySelector(`.${inputId}-preview`);
                        if (existingPreview) {
                            existingPreview.remove();
                        }
                        
                        // Create new preview
                        const previewDiv = document.createElement('div');
                        previewDiv.className = `mt-2 ${inputId}-preview`;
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
});
</script>
@endpush