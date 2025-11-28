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
                            <!-- Left Column - Ad Details -->
                            <div class="col-md-8 pe-md-4">
                                <div class="mb-4">
                                    <h5 class="mb-3 text-dark">Ad Information</h5>
                                    
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Ad Title</label>
                                        <input id="title" type="text" class="form-control @error('title') is-invalid @enderror" 
                                               name="title" value="{{ old('title', $ad->title ?? '') }}" required>
                                        @error('title')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea id="description" class="form-control @error('description') is-invalid @enderror" 
                                                  name="description" rows="4" required>{{ old('description', $ad->description ?? '') }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="target_url" class="form-label">Target URL</label>
                                        <input id="target_url" type="url" class="form-control @error('target_url') is-invalid @enderror" 
                                               name="target_url" value="{{ old('target_url', $ad->target_url ?? '') }}">
                                        <small class="text-muted">Where users will be directed when clicking the ad</small>
                                        @error('target_url')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="start_date" class="form-label">Start Date</label>
                                            <input id="start_date" type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                                   name="start_date" value="{{ old('start_date', isset($ad) ? $ad->start_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
                                            @error('start_date')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="end_date" class="form-label">End Date</label>
                                            <input id="end_date" type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                                   name="end_date" value="{{ old('end_date', isset($ad) ? $ad->end_date->format('Y-m-d') : now()->addMonth()->format('Y-m-d')) }}" required>
                                            @error('end_date')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="is_featured" 
                                                   name="is_featured" value="1" {{ old('is_featured', $ad->is_featured ?? false) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_featured">Featured Ad</label>
                                            <small class="text-muted d-block">Featured ads may be displayed more prominently (additional charges may apply)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Right Column - Ad Image -->
                            <div class="col-md-4 ps-md-4 border-start">
                                <div class="mb-4">
                                    <h5 class="mb-3 text-dark">Ad Image</h5>
                                    
                                    <div class="mb-3">
                                        @if(isset($ad) && $ad->image)
                                            <img src="{{ asset('public/storage/' . $ad->image) }}" 
                                                 alt="Current Ad Image" 
                                                 class="img-fluid rounded mb-3 border" 
                                                 style="max-height: 200px; width: 100%; object-fit: contain;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" 
                                                 style="height: 200px; width: 100%;">
                                                <i class="fas fa-ad fa-3x text-muted"></i>
                                            </div>
                                        @endif
                                        
                                        <label for="image" class="form-label">Upload Ad Image</label>
                                        <input id="image" type="file" 
                                               class="form-control @error('image') is-invalid @enderror" 
                                               name="image" accept="image/*" {{ !isset($ad) ? 'required' : '' }}>
                                        <small class="text-muted">Recommended size: 1200x630px, Max size: 2MB</small>
                                        @error('image')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                        
                                        @if(isset($ad) && $ad->image)
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" 
                                                       name="remove_image" id="remove_image">
                                                <label class="form-check-label text-muted" for="remove_image">
                                                    Remove current image
                                                </label>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="alert alert-info">
                                    <h6 class="alert-heading">Ad Guidelines</h6>
                                    <ul class="mb-0">
                                        <li>All ads require admin approval</li>
                                        <li>Ads must comply with our content policies</li>
                                        <li>Misleading or false ads will be rejected</li>
                                        <li>Approval typically takes 1-2 business days</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('user.ads.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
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
        document.getElementById('image')?.addEventListener('change', function(e) {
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
                        img.style.objectFit = 'contain';
                        preview.replaceWith(img);
                    } else {
                        preview.src = e.target.result;
                    }
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
        
        // Date validation
        const startDate = document.getElementById('start_date');
        const endDate = document.getElementById('end_date');
        
        startDate.addEventListener('change', function() {
            endDate.min = this.value;
            if (endDate.value && new Date(endDate.value) < new Date(this.value)) {
                endDate.value = this.value;
            }
        });
        
        // Set min dates
        const today = new Date().toISOString().split('T')[0];
        startDate.min = today;
        endDate.min = today;
    });
</script>
@endpush