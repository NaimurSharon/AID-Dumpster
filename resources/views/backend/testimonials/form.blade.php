@extends('layouts.app')

@section('title', isset($testimonial) ? 'Edit Testimonial' : 'Create Testimonial')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">{{ isset($testimonial) ? 'Edit Testimonial' : 'Create New Testimonial' }}</h1>
            <p class="welcome-message">{{ isset($testimonial) ? 'Update testimonial details' : 'Add a new customer testimonial' }}</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.testimonials.index') }}">Testimonials</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ isset($testimonial) ? 'Edit' : 'Create' }}</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-header">
                <h3 class="card-title-text">Testimonial Details</h3>
            </div>
            <div class="card-body">
                <form action="{{ isset($testimonial) ? route('admin.testimonials.update', $testimonial->id) : route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($testimonial))
                        @method('PUT')
                    @endif

                    <div class="form-grid">
                        <!-- Client Information Section -->
                        <div class="form-section">
                            <h4 class="section-title">Client Information</h4>
                            
                            <div class="form-group">
                                <label for="client_name" class="form-label">Client Name *</label>
                                <input type="text" class="form-control" id="client_name" name="client_name" 
                                       value="{{ old('client_name', $testimonial->client_name ?? '') }}" required>
                                @error('client_name')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="client_company" class="form-label">Company</label>
                                <input type="text" class="form-control" id="client_company" name="client_company" 
                                       value="{{ old('client_company', $testimonial->client_company ?? '') }}" 
                                       placeholder="e.g., ABC Corporation">
                                @error('client_company')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="client_position" class="form-label">Position</label>
                                <input type="text" class="form-control" id="client_position" name="client_position" 
                                       value="{{ old('client_position', $testimonial->client_position ?? '') }}" 
                                       placeholder="e.g., CEO, Homeowner">
                                @error('client_position')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="location" name="location" 
                                       value="{{ old('location', $testimonial->location ?? '') }}" 
                                       placeholder="e.g., Narragansett, RI">
                                @error('location')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="project_type" class="form-label">Project Type</label>
                                <input type="text" class="form-control" id="project_type" name="project_type" 
                                       value="{{ old('project_type', $testimonial->project_type ?? '') }}" 
                                       placeholder="e.g., Residential Roofing, Commercial Roofing">
                                @error('project_type')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Testimonial Content Section -->
                        <div class="form-section">
                            <h4 class="section-title">Testimonial Content</h4>
                            
                            <div class="form-group">
                                <label for="content" class="form-label">Testimonial Content *</label>
                                <textarea class="form-control" id="content" name="content" 
                                          rows="6" required>{{ old('content', $testimonial->content ?? '') }}</textarea>
                                @error('content')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="rating" class="form-label">Rating *</label>
                                <div class="rating-input">
                                    <div class="rating-stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" 
                                                   {{ old('rating', $testimonial->rating ?? '') == $i ? 'checked' : '' }}>
                                            <label for="star{{ $i }}" class="star-label">
                                                <i class="fas fa-star"></i>
                                            </label>
                                        @endfor
                                    </div>
                                    <div class="rating-text">
                                        <span id="rating-text">Select a rating</span>
                                    </div>
                                </div>
                                @error('rating')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="order" class="form-label">Display Order</label>
                                <input type="number" class="form-control" id="order" name="order" 
                                       value="{{ old('order', $testimonial->order ?? 0) }}" min="0">
                                <small class="form-text">Lower numbers appear first</small>
                                @error('order')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Media & Additional Information Section -->
                        <div class="form-section">
                            <h4 class="section-title">Media & Additional Information</h4>
                            
                            <!-- Featured Image -->
                            <div class="form-group">
                                <label for="featured_image" class="form-label">Client Photo</label>
                                <input type="file" class="form-control" id="featured_image" name="featured_image" 
                                       accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                <small class="form-text">Recommended size: 400x400px, Square format works best</small>
                                @error('featured_image')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                                @if(isset($testimonial) && $testimonial->featured_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $testimonial->featured_image) }}" 
                                             alt="Current client photo" 
                                             class="img-thumbnail" 
                                             style="max-height: 150px;">
                                        <small class="d-block text-muted mt-1">Current client photo</small>
                                    </div>
                                @endif
                            </div>

                            <!-- Video URL -->
                            <div class="form-group">
                                <label for="video_url" class="form-label">Video URL</label>
                                <input type="url" class="form-control" id="video_url" name="video_url" 
                                       value="{{ old('video_url', $testimonial->video_url ?? '') }}" 
                                       placeholder="https://www.youtube.com/watch?v=...">
                                <small class="form-text">Link to video testimonial (YouTube, Vimeo, etc.)</small>
                                @error('video_url')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            
                                @if(isset($testimonial) && $testimonial->video_url)
                                    <div class="mt-2">
                                        <small class="d-block text-muted mb-1">Current video URL:</small>
                                        <a href="{{ $testimonial->video_url }}" target="_blank" class="text-primary">
                                            {{ $testimonial->video_url }}
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Settings Section -->
                        <div class="form-section">
                            <h4 class="section-title">Settings</h4>
                            
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" 
                                           value="1" {{ old('is_featured', $testimonial->is_featured ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_featured">Featured Testimonial</label>
                                    <small class="form-text d-block">Featured testimonials are highlighted on the website</small>
                                </div>
                                @error('is_featured')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="is_approved" name="is_approved" 
                                           value="1" {{ old('is_approved', $testimonial->is_approved ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_approved">Approved</label>
                                    <small class="form-text d-block">Approved testimonials are visible on the website</small>
                                </div>
                                @error('is_approved')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Preview Card -->
                            <div class="form-group">
                                <label class="form-label">Preview</label>
                                <div class="testimonial-preview">
                                    <div class="preview-card">
                                        <div class="preview-header">
                                            @if(isset($testimonial) && $testimonial->featured_image)
                                                <img src="{{ asset('storage/' . $testimonial->featured_image) }}" 
                                                     alt="Preview" class="preview-avatar">
                                            @else
                                                <div class="preview-avatar placeholder">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                            @endif
                                            <div class="preview-client-info">
                                                <div class="preview-name" id="preview-name">
                                                    {{ $testimonial->client_name ?? 'Client Name' }}
                                                </div>
                                                <div class="preview-company" id="preview-company">
                                                    {{ $testimonial->client_company ?? 'Company' }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="preview-rating" id="preview-rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= ($testimonial->rating ?? 5) ? 'active' : '' }}"></i>
                                            @endfor
                                        </div>
                                        <div class="preview-content" id="preview-content">
                                            {{ $testimonial->content ?? 'Testimonial content will appear here...' }}
                                        </div>
                                        <div class="preview-footer">
                                            <span class="preview-project-type" id="preview-project-type">
                                                {{ $testimonial->project_type ?? 'Project Type' }}
                                            </span>
                                            @if(isset($testimonial) && $testimonial->is_featured)
                                                <span class="preview-badge featured">Featured</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            {{ isset($testimonial) ? 'Update Testimonial' : 'Create Testimonial' }}
                        </button>
                        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">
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

/* Rating Input Styles */
.rating-input {
    margin-top: 0.5rem;
}

.rating-stars {
    display: flex;
    gap: 0.25rem;
    margin-bottom: 0.5rem;
}

.rating-stars input[type="radio"] {
    display: none;
}

.star-label {
    cursor: pointer;
    color: #d1d5db;
    transition: color 0.2s;
    font-size: 1.5rem;
}

.star-label:hover,
.rating-stars input[type="radio"]:checked ~ .star-label,
.rating-stars input[type="radio"]:checked + .star-label {
    color: #f59e0b;
}

.rating-text {
    font-size: 0.875rem;
    color: #6b7280;
    font-style: italic;
}

/* Testimonial Preview Styles */
.testimonial-preview {
    margin-top: 0.5rem;
}

.preview-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.preview-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.preview-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e2e8f0;
}

.preview-avatar.placeholder {
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    font-size: 1.5rem;
}

.preview-client-info {
    flex: 1;
}

.preview-name {
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 0.25rem;
}

.preview-company {
    font-size: 0.875rem;
    color: #64748b;
}

.preview-rating {
    margin-bottom: 1rem;
}

.preview-rating .fa-star {
    color: #d1d5db;
    margin-right: 0.25rem;
}

.preview-rating .fa-star.active {
    color: #f59e0b;
}

.preview-content {
    color: #374151;
    line-height: 1.6;
    margin-bottom: 1rem;
    font-style: italic;
}

.preview-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.preview-project-type {
    font-size: 0.875rem;
    color: #64748b;
    background: #f1f5f9;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
}

.preview-badge {
    font-size: 0.75rem;
    font-weight: 500;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
}

.preview-badge.featured {
    background: rgba(234, 179, 8, 0.1);
    color: #ca8a04;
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
    
    .preview-header {
        flex-direction: column;
        text-align: center;
    }
    
    .preview-footer {
        flex-direction: column;
        gap: 0.5rem;
        align-items: flex-start;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Real-time preview updates
    const clientNameInput = document.getElementById('client_name');
    const clientCompanyInput = document.getElementById('client_company');
    const contentInput = document.getElementById('content');
    const projectTypeInput = document.getElementById('project_type');
    const ratingInputs = document.querySelectorAll('input[name="rating"]');
    const isFeaturedInput = document.getElementById('is_featured');

    // Update preview when inputs change
    if (clientNameInput) {
        clientNameInput.addEventListener('input', function() {
            document.getElementById('preview-name').textContent = this.value || 'Client Name';
        });
    }

    if (clientCompanyInput) {
        clientCompanyInput.addEventListener('input', function() {
            document.getElementById('preview-company').textContent = this.value || 'Company';
        });
    }

    if (contentInput) {
        contentInput.addEventListener('input', function() {
            document.getElementById('preview-content').textContent = this.value || 'Testimonial content will appear here...';
        });
    }

    if (projectTypeInput) {
        projectTypeInput.addEventListener('input', function() {
            document.getElementById('preview-project-type').textContent = this.value || 'Project Type';
        });
    }

    // Update rating preview
    ratingInputs.forEach(input => {
        input.addEventListener('change', function() {
            const rating = parseInt(this.value);
            const stars = document.querySelectorAll('#preview-rating .fa-star');
            
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.classList.add('active');
                } else {
                    star.classList.remove('active');
                }
            });

            // Update rating text
            const ratingText = document.getElementById('rating-text');
            const ratingTexts = {
                1: 'Poor',
                2: 'Fair',
                3: 'Good',
                4: 'Very Good',
                5: 'Excellent'
            };
            ratingText.textContent = ratingTexts[rating] || 'Select a rating';
        });
    });

    // Update featured badge preview
    if (isFeaturedInput) {
        isFeaturedInput.addEventListener('change', function() {
            const previewCard = document.querySelector('.preview-card');
            let badge = previewCard.querySelector('.preview-badge.featured');
            
            if (this.checked) {
                if (!badge) {
                    badge = document.createElement('span');
                    badge.className = 'preview-badge featured';
                    badge.textContent = 'Featured';
                    document.querySelector('.preview-footer').appendChild(badge);
                }
            } else {
                if (badge) {
                    badge.remove();
                }
            }
        });
    }

    // Image preview functionality
    const featuredImageInput = document.getElementById('featured_image');
    if (featuredImageInput) {
        featuredImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Update preview in the form
                    const existingPreview = document.querySelector('.featured_image-preview');
                    if (existingPreview) {
                        existingPreview.remove();
                    }
                    
                    const previewDiv = document.createElement('div');
                    previewDiv.className = 'mt-2 featured_image-preview';
                    previewDiv.innerHTML = `
                        <img src="${e.target.result}" alt="Preview" class="img-thumbnail" style="max-height: 150px;">
                        <small class="d-block text-muted mt-1">New image preview</small>
                    `;
                    featuredImageInput.parentNode.appendChild(previewDiv);

                    // Update preview card
                    const previewAvatar = document.querySelector('.preview-avatar');
                    if (previewAvatar.classList.contains('placeholder')) {
                        previewAvatar.remove();
                    }
                    
                    const newAvatar = document.createElement('img');
                    newAvatar.src = e.target.result;
                    newAvatar.alt = 'Preview';
                    newAvatar.className = 'preview-avatar';
                    document.querySelector('.preview-header').prepend(newAvatar);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Initialize rating text
    const initialRating = document.querySelector('input[name="rating"]:checked');
    if (initialRating) {
        initialRating.dispatchEvent(new Event('change'));
    }
});
</script>