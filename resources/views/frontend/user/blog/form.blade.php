@extends('frontend.layout.user-app')

@section('title', $title)

@section('content')
<div class="dashboard-container container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-lg-12 m-0 p-0 w-100">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">{{ $title }}</h4>
                        <span class="badge bg-primary">Contractor</span>
                    </div>
                </div>

                <div class="card-body p-4">
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
                        @csrf
                        @if($method ?? false)
                            @method($method)
                        @endif

                        <div class="row">
                            <!-- Left Column - Post Content -->
                            <div class="col-md-8 pe-md-4">
                                <div class="mb-4">
                                    <h5 class="mb-3 text-dark">Post Content</h5>
                                    
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Post Title</label>
                                        <input id="title" type="text" class="form-control @error('title') is-invalid @enderror" 
                                               name="title" value="{{ old('title', $post->title ?? '') }}" required>
                                        @error('title')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="excerpt" class="form-label">Excerpt</label>
                                        <textarea id="excerpt" class="form-control @error('excerpt') is-invalid @enderror" 
                                                  name="excerpt" rows="3" required>{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
                                        <small class="text-muted">A short summary of your post (max 500 characters)</small>
                                        @error('excerpt')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="content" class="form-label">Content</label>
                                        <textarea id="content" class="form-control @error('content') is-invalid @enderror" 
                                                  name="content" rows="10" required>{{ old('content', $post->content ?? '') }}</textarea>
                                        @error('content')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="tags" class="form-label">Tags</label>
                                        <input id="tags" type="text" class="form-control @error('tags') is-invalid @enderror" 
                                               name="tags" value="{{ old('tags', $post->tags ?? '') }}">
                                        <small class="text-muted">Comma separated list of keywords</small>
                                        @error('tags')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <h5 class="mb-3 text-dark">SEO Settings</h5>
                                    
                                    <div class="mb-3">
                                        <label for="meta_title" class="form-label">Meta Title</label>
                                        <input id="meta_title" type="text" class="form-control @error('meta_title') is-invalid @enderror" 
                                               name="meta_title" value="{{ old('meta_title', $post->meta_title ?? '') }}">
                                        <small class="text-muted">Title for search engines (leave blank to use post title)</small>
                                        @error('meta_title')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="meta_description" class="form-label">Meta Description</label>
                                        <textarea id="meta_description" class="form-control @error('meta_description') is-invalid @enderror" 
                                                  name="meta_description" rows="3">{{ old('meta_description', $post->meta_description ?? '') }}</textarea>
                                        <small class="text-muted">Description for search engines (leave blank to use excerpt)</small>
                                        @error('meta_description')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Right Column - Post Settings -->
                            <div class="col-md-4 ps-md-4 border-start">
                                <div class="mb-4">
                                    <h5 class="mb-3 text-dark">Featured Image</h5>
                                    
                                    <div class="mb-3">
                                        @if(isset($post) && $post->featured_image)
                                            <img src="{{ asset('storage/' . $post->featured_image) }}" 
                                                 alt="Current Featured Image" 
                                                 class="img-fluid rounded mb-3 border" 
                                                 style="max-height: 200px; width: 100%; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" 
                                                 style="height: 200px; width: 100%;">
                                                <i class="fas fa-image fa-3x text-muted"></i>
                                            </div>
                                        @endif
                                        
                                        <label for="featured_image" class="form-label">Upload Image</label>
                                        <input id="featured_image" type="file" 
                                               class="form-control @error('featured_image') is-invalid @enderror" 
                                               name="featured_image" accept="image/*" {{ !isset($post) ? 'required' : '' }}>
                                        <small class="text-muted">Recommended size: 1200x630px, Max size: 2MB</small>
                                        @error('featured_image')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                        
                                        @if(isset($post) && $post->featured_image)
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" 
                                                       name="remove_featured_image" id="remove_featured_image">
                                                <label class="form-check-label text-muted" for="remove_featured_image">
                                                    Remove current image
                                                </label>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <h5 class="mb-3 text-dark">Post Settings</h5>
                                    
                                    <div class="mb-3">
                                        <label for="category_id" class="form-label">Category</label>
                                        <select id="category_id" class="form-select @error('category_id') is-invalid @enderror" 
                                                name="category_id">
                                            <option value="">-- Select Category --</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" 
                                                    {{ old('category_id', $post->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select id="status" class="form-select @error('status') is-invalid @enderror" 
                                                name="status" required>
                                            <option value="draft" {{ old('status', $post->status ?? 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                                            <option value="published" {{ old('status', $post->status ?? '') == 'published' ? 'selected' : '' }}>Publish</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="language" class="form-label">Language</label>
                                        <select id="language" class="form-select @error('language') is-invalid @enderror" 
                                                name="language">
                                            <option value="en" {{ old('language', $post->language ?? 'en') == 'en' ? 'selected' : '' }}>English</option>
                                            <option value="es" {{ old('language', $post->language ?? '') == 'es' ? 'selected' : '' }}>Spanish</option>
                                        </select>
                                        @error('language')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="alert alert-info">
                                    <h6 class="alert-heading">Post Guidelines</h6>
                                    <ul class="mb-0">
                                        <li>Published posts require admin approval</li>
                                        <li>Content must be original and relevant</li>
                                        <li>No promotional or spam content</li>
                                        <li>Approval typically takes 1-2 business days</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('user.blog.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i> {{ $buttonText }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Preview image before upload
        document.getElementById('featured_image')?.addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                const preview = document.querySelector('.img-fluid') || document.querySelector('.bg-light');
                
                reader.onload = function(e) {
                    if (preview.classList.contains('bg-light')) {
                        // Replace placeholder with image
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'img-fluid rounded mb-3 border';
                        img.style.maxHeight = '200px';
                        img.style.width = '100%';
                        img.style.objectFit = 'cover';
                        preview.replaceWith(img);
                    } else {
                        preview.src = e.target.result;
                    }
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
        
        // Initialize text editor for content
        if (document.getElementById('content')) {
            // You can initialize a WYSIWYG editor here like CKEditor or TinyMCE
            // Example with simple textarea enhancement:
            // ClassicEditor.create(document.querySelector('#content'));
        }
    });
</script>
@endpush