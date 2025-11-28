@extends('layouts.app')

@section('title', isset($service) ? 'Edit Service' : 'Create Service')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">{{ isset($service) ? 'Edit Service' : 'Create New Service' }}</h1>
            <p class="welcome-message">{{ isset($service) ? 'Update service details' : 'Add a new service to your offerings' }}</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ isset($service) ? 'Edit' : 'Create' }}</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-header">
                <h3 class="card-title-text">Service Details</h3>
            </div>
            <div class="card-body">
                <form action="{{ isset($service) ? route('admin.services.update', $service->id) : route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($service))
                        @method('PUT')
                    @endif

                    <div class="form-grid">
                        <!-- Basic Information Section -->
                        <div class="form-section">
                            <h4 class="section-title">Basic Information</h4>
                            
                            <div class="form-group">
                                <label for="title" class="form-label">Service Title *</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="{{ old('title', $service->title ?? '') }}" required>
                                @error('title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="slug" class="form-label">Slug</label>
                                <input type="text" class="form-control" id="slug" name="slug" 
                                       value="{{ old('slug', $service->slug ?? '') }}" placeholder="Will be generated automatically">
                                @error('slug')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="parent_id" class="form-label">Parent Service</label>
                                <select class="form-control" id="parent_id" name="parent_id">
                                    <option value="">None (Parent Service)</option>
                                    @foreach($parentServices as $id => $title)
                                        <option value="{{ $id }}" {{ old('parent_id', $service->parent_id ?? '') == $id ? 'selected' : '' }}>
                                            {{ $title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('parent_id')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="order" class="form-label">Display Order</label>
                                <input type="number" class="form-control" id="order" name="order" 
                                       value="{{ old('order', $service->order ?? 0) }}" min="0">
                                @error('order')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                                           value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active Service</label>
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
                                <label for="full_description" class="form-label">Full Description</label>
                                <textarea class="form-control rich-text" id="full_description" name="full_description" 
                                          rows="6">{{ old('full_description', $service->full_description ?? '') }}</textarea>
                                @error('full_description')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="featured_image" class="form-label">Featured Image</label>
                                <input type="file" class="form-control" id="featured_image" name="featured_image" 
                                       accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                @error('featured_image')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                                @if(isset($service) && $service->featured_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('public/storage/' . $service->featured_image) }}" 
                                             alt="Current featured image" 
                                             class="img-thumbnail" 
                                             style="max-height: 150px;">
                                        <small class="d-block text-muted mt-1">Current featured image</small>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Services Section - Dynamic -->
                        <div class="form-section">
                            <h4 class="section-title">Services Section</h4>
                            
                            <div class="form-group">
                                <label for="services_section_title" class="form-label">Services Section Title</label>
                                <input type="text" class="form-control" id="services_section_title" name="services_section_title" 
                                       value="{{ old('services_section_title', $service->services_section_title ?? '') }}">
                                @error('services_section_title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Services</label>
                                <div id="services-container">
                                    @php
                                        $services = $service->services ?? [];
                                        $services = is_array($services) ? $services : [];
                                    @endphp
                                    
                                    @foreach($services as $index => $serviceItem)
                                    <div class="service-item border p-3 mb-3 position-relative">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Service Title *</label>
                                            <input type="text" name="services[{{ $index }}][title]" class="form-control" 
                                                   value="{{ $serviceItem['title'] ?? '' }}" placeholder="e.g., Roof Replacement" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Service Description *</label>
                                            <textarea name="services[{{ $index }}][description]" class="form-control" rows="3" 
                                                      placeholder="Describe the service..." required>{{ $serviceItem['description'] ?? '' }}</textarea>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Service Image</label>
                                            <input type="file" name="services[{{ $index }}][image]" class="form-control" accept="image/*">
                                            @if(isset($serviceItem['image']) && $serviceItem['image'])
                                                <div class="mt-2">
                                                    <img src="{{ asset('public/storage/' . $serviceItem['image']) }}" 
                                                         class="img-thumbnail" style="max-height: 150px;">
                                                    <input type="hidden" name="services[{{ $index }}][existing_image]" value="{{ $serviceItem['image'] }}">
                                                    <small class="d-block text-muted mt-1">Current image</small>
                                                </div>
                                            @endif
                                        </div>
                                        @if($index > 0)
                                        <button type="button" class="btn btn-sm btn-danger remove-service position-absolute" 
                                                style="right: 15px; top: 15px;">×</button>
                                        @endif
                                    </div>
                                    @endforeach
                                    
                                    @if(empty($services))
                                    <div class="service-item border p-3 mb-3 position-relative">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Service Title *</label>
                                            <input type="text" name="services[0][title]" class="form-control" 
                                                   placeholder="e.g., Roof Replacement" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Service Description *</label>
                                            <textarea name="services[0][description]" class="form-control" rows="3" 
                                                      placeholder="Describe the service..." required></textarea>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Service Image</label>
                                            <input type="file" name="services[0][image]" class="form-control" accept="image/*">
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <button type="button" id="add-service" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="fas fa-plus me-1"></i> Add Service
                                </button>
                                @error('services')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Roofing Options Section - Dynamic -->
                        <div class="form-section">
                            <h4 class="section-title">Roofing Options</h4>
                            
                            <div class="form-group">
                                <label for="options_section_title" class="form-label">Options Section Title</label>
                                <input type="text" class="form-control" id="options_section_title" name="options_section_title" 
                                       value="{{ old('options_section_title', $service->options_section_title ?? '') }}">
                                @error('options_section_title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Roofing Options</label>
                                <div id="roofing-options-container">
                                    @php
                                        $roofingOptions = $service->roofing_options ?? [];
                                        $roofingOptions = is_array($roofingOptions) ? $roofingOptions : [];
                                    @endphp
                                    
                                    @foreach($roofingOptions as $index => $option)
                                    <div class="roofing-option-item border p-3 mb-3 position-relative">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Option Title *</label>
                                            <input type="text" name="roofing_options[{{ $index }}][title]" class="form-control" 
                                                   value="{{ $option['title'] ?? '' }}" placeholder="e.g., Asphalt Shingles" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Option Description *</label>
                                            <textarea name="roofing_options[{{ $index }}][description]" class="form-control" rows="3" 
                                                      placeholder="Describe the roofing option..." required>{{ $option['description'] ?? '' }}</textarea>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Option Image</label>
                                            <input type="file" name="roofing_options[{{ $index }}][image]" class="form-control" accept="image/*">
                                            @if(isset($option['image']) && $option['image'])
                                                <div class="mt-2">
                                                    <img src="{{ asset('public/storage/' . $option['image']) }}" 
                                                         class="img-thumbnail" style="max-height: 150px;">
                                                    <input type="hidden" name="roofing_options[{{ $index }}][existing_image]" value="{{ $option['image'] }}">
                                                    <small class="d-block text-muted mt-1">Current image</small>
                                                </div>
                                            @endif
                                        </div>
                                        @if($index > 0)
                                        <button type="button" class="btn btn-sm btn-danger remove-roofing-option position-absolute" 
                                                style="right: 15px; top: 15px;">×</button>
                                        @endif
                                    </div>
                                    @endforeach
                                    
                                    @if(empty($roofingOptions))
                                    <div class="roofing-option-item border p-3 mb-3 position-relative">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Option Title *</label>
                                            <input type="text" name="roofing_options[0][title]" class="form-control" 
                                                   placeholder="e.g., Asphalt Shingles" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Option Description *</label>
                                            <textarea name="roofing_options[0][description]" class="form-control" rows="3" 
                                                      placeholder="Describe the roofing option..." required></textarea>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Option Image</label>
                                            <input type="file" name="roofing_options[0][image]" class="form-control" accept="image/*">
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <button type="button" id="add-roofing-option" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="fas fa-plus me-1"></i> Add Roofing Option
                                </button>
                                @error('roofing_options')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Process Section - Dynamic -->
                        <div class="form-section">
                            <h4 class="section-title">Process Section</h4>
                            
                            <div class="form-group">
                                <label for="process_section_title" class="form-label">Process Section Title</label>
                                <input type="text" class="form-control" id="process_section_title" name="process_section_title" 
                                       value="{{ old('process_section_title', $service->process_section_title ?? '') }}">
                                @error('process_section_title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="process_content" class="form-label">Process Content</label>
                                <textarea class="form-control rich-text" id="process_content" name="process_content" 
                                          rows="3">{{ old('process_content', $service->process_content ?? '') }}</textarea>
                                @error('process_content')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Process Steps</label>
                                <div id="process-steps-container">
                                    @php
                                        $processSteps = $service->process_steps ?? [];
                                        $processSteps = is_array($processSteps) ? $processSteps : [];
                                    @endphp
                                    
                                    @foreach($processSteps as $index => $step)
                                    <div class="process-step-item border p-3 mb-3 position-relative">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Step Title *</label>
                                            <input type="text" name="process_steps[{{ $index }}][title]" class="form-control" 
                                                   value="{{ $step['title'] ?? '' }}" placeholder="e.g., Roof Inspection" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Step Description *</label>
                                            <textarea name="process_steps[{{ $index }}][description]" class="form-control" rows="3" 
                                                      placeholder="Describe the process step..." required>{{ $step['description'] ?? '' }}</textarea>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Step Icon (Font Awesome class)</label>
                                            <input type="text" name="process_steps[{{ $index }}][icon]" class="form-control" 
                                                   value="{{ $step['icon'] ?? '' }}" placeholder="e.g., fas fa-clipboard-check">
                                        </div>
                                        @if($index > 0)
                                        <button type="button" class="btn btn-sm btn-danger remove-process-step position-absolute" 
                                                style="right: 15px; top: 15px;">×</button>
                                        @endif
                                    </div>
                                    @endforeach
                                    
                                    @if(empty($processSteps))
                                    <div class="process-step-item border p-3 mb-3 position-relative">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Step Title *</label>
                                            <input type="text" name="process_steps[0][title]" class="form-control" 
                                                   placeholder="e.g., Roof Inspection" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Step Description *</label>
                                            <textarea name="process_steps[0][description]" class="form-control" rows="3" 
                                                      placeholder="Describe the process step..." required></textarea>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Step Icon (Font Awesome class)</label>
                                            <input type="text" name="process_steps[0][icon]" class="form-control" 
                                                   placeholder="e.g., fas fa-clipboard-check">
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <button type="button" id="add-process-step" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="fas fa-plus me-1"></i> Add Process Step
                                </button>
                                @error('process_steps')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Why Work With Us Section - Dynamic -->
                        <div class="form-section">
                            <h4 class="section-title">Why Work With Us</h4>
                            
                            <div class="form-group">
                                <label class="form-label">Why Work With Us Items</label>
                                <div id="why-work-with-us-container">
                                    @php
                                        $whyWorkWithUs = $service->why_work_with_us ?? [];
                                        $whyWorkWithUs = is_array($whyWorkWithUs) ? $whyWorkWithUs : [];
                                    @endphp
                                    
                                    @foreach($whyWorkWithUs as $index => $item)
                                    <div class="why-work-with-us-item border p-3 mb-3 position-relative">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Item Title *</label>
                                            <input type="text" name="why_work_with_us[{{ $index }}][title]" class="form-control" 
                                                   value="{{ $item['title'] ?? '' }}" placeholder="e.g., Quality Craftsmanship" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Item Description *</label>
                                            <textarea name="why_work_with_us[{{ $index }}][description]" class="form-control" rows="3" 
                                                      placeholder="Describe why customers should choose you..." required>{{ $item['description'] ?? '' }}</textarea>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Item Icon (Font Awesome class)</label>
                                            <input type="text" name="why_work_with_us[{{ $index }}][icon]" class="form-control" 
                                                   value="{{ $item['icon'] ?? '' }}" placeholder="e.g., fas fa-award">
                                        </div>
                                        @if($index > 0)
                                        <button type="button" class="btn btn-sm btn-danger remove-why-work-with-us position-absolute" 
                                                style="right: 15px; top: 15px;">×</button>
                                        @endif
                                    </div>
                                    @endforeach
                                    
                                    @if(empty($whyWorkWithUs))
                                    <div class="why-work-with-us-item border p-3 mb-3 position-relative">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Item Title *</label>
                                            <input type="text" name="why_work_with_us[0][title]" class="form-control" 
                                                   placeholder="e.g., Quality Craftsmanship" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Item Description *</label>
                                            <textarea name="why_work_with_us[0][description]" class="form-control" rows="3" 
                                                      placeholder="Describe why customers should choose you..." required></textarea>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="form-label">Item Icon (Font Awesome class)</label>
                                            <input type="text" name="why_work_with_us[0][icon]" class="form-control" 
                                                   placeholder="e.g., fas fa-award">
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <button type="button" id="add-why-work-with-us" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="fas fa-plus me-1"></i> Add Item
                                </button>
                                @error('why_work_with_us')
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
                                       value="{{ old('meta_title', $service->meta_title ?? '') }}">
                                @error('meta_title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="meta_description" class="form-label">Meta Description</label>
                                <textarea class="form-control" id="meta_description" name="meta_description" 
                                          rows="3">{{ old('meta_description', $service->meta_description ?? '') }}</textarea>
                                @error('meta_description')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" 
                                       value="{{ old('meta_keywords', $service->meta_keywords ?? '') }}">
                                @error('meta_keywords')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            {{ isset($service) ? 'Update Service' : 'Create Service' }}
                        </button>
                        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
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
/* Your existing CSS styles remain the same */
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

.btn-outline-primary {
    background: transparent;
    border: 1px solid #4361ee;
    color: #4361ee;
}

.btn-outline-primary:hover {
    background: #4361ee;
    color: white;
}

.btn-sm {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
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

.service-item,
.roofing-option-item,
.process-step-item,
.why-work-with-us-item {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1rem;
    position: relative;
    background: white;
}

.remove-service,
.remove-roofing-option,
.remove-process-step,
.remove-why-work-with-us {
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
@endpush

@push('scripts')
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

    // Dynamic Fields Setup
    function setupDynamicFields(containerId, addButtonId, itemClass, removeClass) {
        const container = document.getElementById(containerId);
        const addButton = document.getElementById(addButtonId);
        
        // Count existing items to determine next index
        let itemCount = container.querySelectorAll('.' + itemClass).length;
        
        addButton.addEventListener('click', function() {
            const newItem = document.createElement('div');
            newItem.className = itemClass + ' border p-3 mb-3 position-relative';
            
            // Determine the field names based on container type
            let fieldName = '';
            let fieldsHtml = '';
            
            if (containerId === 'services-container') {
                fieldName = 'services';
                fieldsHtml = `
                    <div class="form-group mb-3">
                        <label class="form-label">Service Title *</label>
                        <input type="text" name="${fieldName}[${itemCount}][title]" class="form-control" placeholder="e.g., Roof Replacement" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Service Description *</label>
                        <textarea name="${fieldName}[${itemCount}][description]" class="form-control" rows="3" placeholder="Describe the service..." required></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Service Image</label>
                        <input type="file" name="${fieldName}[${itemCount}][image]" class="form-control" accept="image/*">
                    </div>
                `;
            } else if (containerId === 'roofing-options-container') {
                fieldName = 'roofing_options';
                fieldsHtml = `
                    <div class="form-group mb-3">
                        <label class="form-label">Option Title *</label>
                        <input type="text" name="${fieldName}[${itemCount}][title]" class="form-control" placeholder="e.g., Asphalt Shingles" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Option Description *</label>
                        <textarea name="${fieldName}[${itemCount}][description]" class="form-control" rows="3" placeholder="Describe the roofing option..." required></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Option Image</label>
                        <input type="file" name="${fieldName}[${itemCount}][image]" class="form-control" accept="image/*">
                    </div>
                `;
            } else if (containerId === 'process-steps-container') {
                fieldName = 'process_steps';
                fieldsHtml = `
                    <div class="form-group mb-3">
                        <label class="form-label">Step Title *</label>
                        <input type="text" name="${fieldName}[${itemCount}][title]" class="form-control" placeholder="e.g., Roof Inspection" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Step Description *</label>
                        <textarea name="${fieldName}[${itemCount}][description]" class="form-control" rows="3" placeholder="Describe the process step..." required></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Step Icon (Font Awesome class)</label>
                        <input type="text" name="${fieldName}[${itemCount}][icon]" class="form-control" placeholder="e.g., fas fa-clipboard-check">
                    </div>
                `;
            } else if (containerId === 'why-work-with-us-container') {
                fieldName = 'why_work_with_us';
                fieldsHtml = `
                    <div class="form-group mb-3">
                        <label class="form-label">Item Title *</label>
                        <input type="text" name="${fieldName}[${itemCount}][title]" class="form-control" placeholder="e.g., Quality Craftsmanship" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Item Description *</label>
                        <textarea name="${fieldName}[${itemCount}][description]" class="form-control" rows="3" placeholder="Describe why customers should choose you..." required></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Item Icon (Font Awesome class)</label>
                        <input type="text" name="${fieldName}[${itemCount}][icon]" class="form-control" placeholder="e.g., fas fa-award">
                    </div>
                `;
            }
            
            newItem.innerHTML = fieldsHtml + `
                <button type="button" class="btn btn-sm btn-danger ${removeClass} position-absolute" style="right: 15px; top: 15px;">×</button>
            `;
            
            container.appendChild(newItem);
            itemCount++;
            
            // Add event to new remove button
            newItem.querySelector('.' + removeClass).addEventListener('click', function() {
                container.removeChild(newItem);
                itemCount--;
            });
        });
        
        // Add events to existing remove buttons
        document.querySelectorAll('.' + removeClass).forEach(button => {
            button.addEventListener('click', function() {
                this.closest('.' + itemClass).remove();
                itemCount--;
            });
        });
    }
    
    // Setup all dynamic fields
    setupDynamicFields('services-container', 'add-service', 'service-item', 'remove-service');
    setupDynamicFields('roofing-options-container', 'add-roofing-option', 'roofing-option-item', 'remove-roofing-option');
    setupDynamicFields('process-steps-container', 'add-process-step', 'process-step-item', 'remove-process-step');
    setupDynamicFields('why-work-with-us-container', 'add-why-work-with-us', 'why-work-with-us-item', 'remove-why-work-with-us');

    // Featured image preview
    const featuredImageInput = document.getElementById('featured_image');
    if (featuredImageInput) {
        featuredImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Remove existing preview if any
                    const existingPreview = document.querySelector('.featured-image-preview');
                    if (existingPreview) {
                        existingPreview.remove();
                    }
                    
                    // Create new preview
                    const previewDiv = document.createElement('div');
                    previewDiv.className = 'mt-2 featured-image-preview';
                    previewDiv.innerHTML = `
                        <img src="${e.target.result}" alt="Preview" class="img-thumbnail" style="max-height: 150px;">
                        <small class="d-block text-muted mt-1">New image preview</small>
                    `;
                    featuredImageInput.parentNode.appendChild(previewDiv);
                };
                reader.readAsDataURL(file);
            }
        });
    }
});
</script>
@endpush