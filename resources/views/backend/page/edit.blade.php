@extends('layouts.app')

@section('title', 'Edit Page')

@section('content')
<div class="dashboard-container" style="font-family: 'Nunito Sans', sans-serif;">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title" style="font-family: 'Nunito Sans', sans-serif;">Edit Page</h1>
            <p class="welcome-message">Update page content</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.page.index') }}">Pages</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-body">
                <form action="{{ route('admin.page.update', $page->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    @if(isset($page) && $page->type == 'about-us')
                        <div class="alert alert-warning mb-4">
                            <i class="fas fa-exclamation-triangle me-2"></i> 
                            <strong>Important:</strong> This is the About Us page. Don't change the page type.
                        </div>
                    @else
                        <div class="alert alert-warning mb-4">
                            <i class="fas fa-exclamation-triangle me-2"></i> 
                            <strong>Important:</strong> Do not create more than 1 About Us page.
                        </div>
                    @endif

                    <div class="row">
                        @if(in_array($page->type ?? '', array_keys($pageTypes)))
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Page Type *</label>
                                <select name="type" class="form-control" required>
                                    <option value="">Select Page Type</option>
                                    @foreach($pageTypes as $key => $value)
                                        <option value="{{ $key }}" {{ old('type', $page->type ?? '') == $key ? 'selected' : '' }}>
                                            {{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @endif
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Title *</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $page->title) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Content *</label>
                                <textarea name="content" id="pageContentEditor" class="form-control" rows="10" required>{{ old('content', $page->content) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Meta Title</label>
                                <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $page->meta_title) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Meta Description</label>
                                <textarea name="meta_description" class="form-control" rows="2">{{ old('meta_description', $page->meta_description) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Keywords</label>
                                <input type="text" name="keywords" class="form-control" value="{{ old('keywords', $page->keywords) }}" placeholder="Comma separated keywords">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Meta Image</label>
                                <div class="alert alert-info mt-2 p-2" style="font-size: 0.8rem;">
                            <i class="bi bi-info-circle-fill"></i> Recommendation: Upload images in WEBP format (under 100KB) for optimal performance
                        </div>
                                <input type="file" name="meta_image" class="form-control">
                                @if($page->meta_image)
                                    <div class="mt-2">
                                        <small class="text-muted">Current image:</small>
                                        <img src="{{ asset('public/storage/' . $page->meta_image) }}" alt="Current meta image" class="img-thumbnail mt-2" style="max-height: 100px;">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="form-footer mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update Page
                        </button>
                        <a href="{{ route('admin.page.index') }}" class="btn btn-outline-secondary">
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
.dashboard-container {
    margin-left: 50px;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    font-weight: 600;
    color: #323232;
    margin-bottom: 0.5rem;
    display: block;
}

.form-control {
    border: 1px solid #e8e5de;
    border-radius: 6px;
    padding: 0.75rem;
    width: 100%;
    transition: border-color 0.3s;
}

.form-control:focus {
    border-color: #b6a08a;
    box-shadow: 0 0 0 0.2rem rgba(182, 160, 138, 0.25);
}

textarea.form-control {
    min-height: 120px;
}

.form-footer {
    display: flex;
    gap: 1rem;
    padding-top: 1rem;
    border-top: 1px solid #e8e5de;
}

.btn-primary {
    background-color: #b6a08a;
    border-color: #b6a08a;
}

.btn-primary:hover {
    background-color: #9c8a75;
    border-color: #9c8a75;
}

/* Editor styling */
#pageContentEditor {
    min-height: 300px;
}

.img-thumbnail {
    max-width: 100%;
    height: auto;
    border: 1px solid #e8e5de;
    border-radius: 4px;
    padding: 4px;
}

@media (max-width: 992px) {
    .dashboard-container {
        margin-left: 0;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/35.3.2/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    ClassicEditor
    .create(document.querySelector('#pageContentEditor'), {
        toolbar: [
            'heading', '|',
            'bold', 'italic', 'underline', 'strikethrough',
            '|',
            'link', 'imageUpload', 'mediaEmbed',
            '|',
            'bulletedList', 'numberedList', 'blockQuote',
            '|',
            'alignment', 'indent', 'outdent',
            '|',
            'insertTable', 'codeBlock',
            '|',
            'undo', 'redo'
        ],
        ckfinder: {
            uploadUrl: '{{ route("ckeditor.upload")."?_token=".csrf_token() }}'
        }
    })
    .catch(error => {
        console.error(error);
    });
});
</script>
@endpush