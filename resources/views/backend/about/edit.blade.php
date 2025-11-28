@extends('layouts.app')

@section('title', 'Edit About Page')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Edit About Page</h1>
            <p class="welcome-message">Update your company's about page content</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active" aria-current="page">About</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-body">
                <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Images Section -->
                        <div class="col-md-12">
                            <h4 class="section-title">Main Images</h4>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Hero Image</label>
                                <input type="file" name="hero_image" class="form-control" accept="image/*">
                                @if($about->hero_image)
                                    <img src="{{ asset('public/storage/' . $about->hero_image) }}" class="img-thumbnail mt-2" style="max-height: 150px;">
                                @endif
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Mission Image</label>
                                <input type="file" name="mission_image" class="form-control" accept="image/*">
                                @if($about->mission_image)
                                    <img src="{{ asset('public/storage/' . $about->mission_image) }}" class="img-thumbnail mt-2" style="max-height: 150px;">
                                @endif
                            </div>
                        </div>

                        <!-- Header Section -->
                        <div class="col-md-12">
                            <h4 class="section-title">Header Section</h4>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Page Title *</label>
                                <input type="text" name="title" class="form-control" value="{{ $about->title }}" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Introduction Text *</label>
                                <textarea name="intro" class="form-control" rows="3" required>{{ $about->intro }}</textarea>
                            </div>
                        </div>

                        <!-- Main Content Section -->
                        <div class="col-md-12">
                            <h4 class="section-title">About AID Roofing</h4>
                            <div class="form-group mb-3">
                                <label class="form-label">Content *</label>
                                <textarea name="content" id="mainContentEditor" class="form-control" rows="10" required>{!! $about->content !!}</textarea>
                            </div>
                        </div>

                        <!-- Who We Are Section -->
                        <div class="col-md-12">
                            <h4 class="section-title">Who We Are</h4>
                            <div class="form-group mb-3">
                                <label class="form-label">Section Title *</label>
                                <input type="text" name="who_we_are_title" class="form-control" value="{{ $about->who_we_are['title'] ?? '' }}" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Section Content *</label>
                                <textarea name="who_we_are_content" id="whoWeAreEditor" class="form-control" rows="5" required>{{ $about->who_we_are['content'] ?? '' }}</textarea>
                            </div>
                        </div>

                        <!-- Our Vision Section -->
                        <div class="col-md-12">
                            <h4 class="section-title">Our Vision</h4>
                            <div id="vision-sections">
                                @foreach($about->our_vision as $index => $item)
                                <div class="vision-section border p-3 mb-3 position-relative">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Vision Title *</label>
                                        <input type="text" name="our_vision[{{ $index }}][title]" class="form-control" value="{{ $item['title'] }}" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="form-label">Vision Content *</label>
                                        <textarea name="our_vision[{{ $index }}][content]" class="form-control" rows="3" required>{{ $item['content'] }}</textarea>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="form-label">Vision Image</label>
                                        <input type="file" name="our_vision[{{ $index }}][image]" class="form-control" accept="image/*">
                                        @if($item['image'] ?? false)
                                            <img src="{{ asset('public/storage/' . $item['image']) }}" class="img-thumbnail mt-2" style="max-height: 150px;">
                                            <input type="hidden" name="our_vision[{{ $index }}][existing_image]" value="{{ $item['image'] }}">
                                        @endif
                                    </div>
                                    @if($index > 0)
                                    <button type="button" class="btn btn-sm btn-danger remove-vision-section position-absolute" style="right: 15px; top: 15px;">×</button>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-primary" id="add-vision-section">Add Vision Item</button>
                        </div>

                        <!-- Our Values Section -->
                        <div class="col-md-12">
                            <h4 class="section-title">Our Values</h4>
                            <div id="values-sections">
                                @foreach($about->our_values as $index => $item)
                                <div class="values-section border p-3 mb-3 position-relative">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Value Title *</label>
                                        <input type="text" name="our_values[{{ $index }}][title]" class="form-control" value="{{ $item['title'] }}" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="form-label">Value Content *</label>
                                        <textarea name="our_values[{{ $index }}][content]" class="form-control" rows="3" required>{{ $item['content'] }}</textarea>
                                    </div>
                                    @if($index > 0)
                                    <button type="button" class="btn btn-sm btn-danger remove-values-section position-absolute" style="right: 15px; top: 15px;">×</button>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-primary" id="add-values-section">Add Value</button>
                        </div>

                        <!-- Our Experience Section -->
                        <div class="col-md-12">
                            <h4 class="section-title">Our Experience</h4>
                            <div id="experience-sections">
                                @foreach($about->our_experience as $index => $item)
                                <div class="experience-section border p-3 mb-3 position-relative">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Experience Title *</label>
                                        <input type="text" name="our_experience[{{ $index }}][title]" class="form-control" value="{{ $item['title'] }}" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="form-label">Experience Description *</label>
                                        <textarea name="our_experience[{{ $index }}][desc]" class="form-control" rows="3" required>{{ $item['desc'] }}</textarea>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="form-label">Experience Image</label>
                                        <input type="file" name="our_experience[{{ $index }}][image]" class="form-control" accept="image/*">
                                        @if($item['image'] ?? false)
                                            <img src="{{ asset('public/storage/' . $item['image']) }}" class="img-thumbnail mt-2" style="max-height: 150px;">
                                            <input type="hidden" name="our_experience[{{ $index }}][existing_image]" value="{{ $item['image'] }}">
                                        @endif
                                    </div>
                                    @if($index > 0)
                                    <button type="button" class="btn btn-sm btn-danger remove-experience-section position-absolute" style="right: 15px; top: 15px;">×</button>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-primary" id="add-experience-section">Add Experience Item</button>
                        </div>
                    </div>

                    <div class="form-footer mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update About Page
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Cancel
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
/* Styles remain the same as before */
</style>
@endpush

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize CKEditor for content fields
    const editors = [];
    
    // Basic configuration
    const editorConfig = {
        toolbar: {
            items: [
                'heading', '|',
                'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
                'blockQuote', 'undo', 'redo'
            ]
        },
        language: 'en'
    };

    // Initialize Main Content Editor
    const mainContentEditor = document.querySelector('#mainContentEditor');
    if (mainContentEditor) {
        ClassicEditor
            .create(mainContentEditor, editorConfig)
            .then(editor => {
                editors.push(editor);
            })
            .catch(error => {
                console.error('Main Content Editor initialization error:', error);
            });
    }

    // Initialize Who We Are Editor
    const whoWeAreEditor = document.querySelector('#whoWeAreEditor');
    if (whoWeAreEditor) {
        ClassicEditor
            .create(whoWeAreEditor, editorConfig)
            .then(editor => {
                editors.push(editor);
            })
            .catch(error => {
                console.error('Who We Are Editor initialization error:', error);
            });
    }

    // Vision sections
    let visionSectionCount = {{ count($about->our_vision) }};
    const addVisionSectionBtn = document.getElementById('add-vision-section');
    
    if (addVisionSectionBtn) {
        addVisionSectionBtn.addEventListener('click', function() {
            const newSection = document.createElement('div');
            newSection.className = 'vision-section border p-3 mb-3 position-relative';
            newSection.innerHTML = `
                <div class="form-group mb-3">
                    <label class="form-label">Vision Title *</label>
                    <input type="text" name="our_vision[${visionSectionCount}][title]" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Vision Content *</label>
                    <textarea name="our_vision[${visionSectionCount}][content]" class="form-control" rows="3" required></textarea>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Vision Image</label>
                    <input type="file" name="our_vision[${visionSectionCount}][image]" class="form-control" accept="image/*">
                </div>
                <button type="button" class="btn btn-sm btn-danger remove-vision-section position-absolute" style="right: 15px; top: 15px;">×</button>
            `;
            document.getElementById('vision-sections').appendChild(newSection);
            visionSectionCount++;
        });
    }

    // Values sections
    let valuesSectionCount = {{ count($about->our_values) }};
    const addValuesSectionBtn = document.getElementById('add-values-section');
    
    if (addValuesSectionBtn) {
        addValuesSectionBtn.addEventListener('click', function() {
            const newSection = document.createElement('div');
            newSection.className = 'values-section border p-3 mb-3 position-relative';
            newSection.innerHTML = `
                <div class="form-group mb-3">
                    <label class="form-label">Value Title *</label>
                    <input type="text" name="our_values[${valuesSectionCount}][title]" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Value Content *</label>
                    <textarea name="our_values[${valuesSectionCount}][content]" class="form-control" rows="3" required></textarea>
                </div>
                <button type="button" class="btn btn-sm btn-danger remove-values-section position-absolute" style="right: 15px; top: 15px;">×</button>
            `;
            document.getElementById('values-sections').appendChild(newSection);
            valuesSectionCount++;
        });
    }

    // Experience sections
    let experienceSectionCount = {{ count($about->our_experience) }};
    const addExperienceSectionBtn = document.getElementById('add-experience-section');
    
    if (addExperienceSectionBtn) {
        addExperienceSectionBtn.addEventListener('click', function() {
            const newSection = document.createElement('div');
            newSection.className = 'experience-section border p-3 mb-3 position-relative';
            newSection.innerHTML = `
                <div class="form-group mb-3">
                    <label class="form-label">Experience Title *</label>
                    <input type="text" name="our_experience[${experienceSectionCount}][title]" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Experience Description *</label>
                    <textarea name="our_experience[${experienceSectionCount}][desc]" class="form-control" rows="3" required></textarea>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Experience Image</label>
                    <input type="file" name="our_experience[${experienceSectionCount}][image]" class="form-control" accept="image/*">
                </div>
                <button type="button" class="btn btn-sm btn-danger remove-experience-section position-absolute" style="right: 15px; top: 15px;">×</button>
            `;
            document.getElementById('experience-sections').appendChild(newSection);
            experienceSectionCount++;
        });
    }

    // Remove handlers for all section types
    document.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('remove-vision-section')) {
            e.target.closest('.vision-section').remove();
            visionSectionCount--;
        }
        
        if (e.target && e.target.classList.contains('remove-values-section')) {
            e.target.closest('.values-section').remove();
            valuesSectionCount--;
        }
        
        if (e.target && e.target.classList.contains('remove-experience-section')) {
            e.target.closest('.experience-section').remove();
            experienceSectionCount--;
        }
    });
});
</script>
@endpush