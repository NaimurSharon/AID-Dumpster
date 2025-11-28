@extends('layouts.app')

@section('title', 'Edit Blog Post')

@section('content')
<div class="dashboard-container" style="font-family: 'Nunito Sans', sans-serif;">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title" style="font-family: 'Nunito Sans', sans-serif;">Edit Blog Post</h1>
            <p class="welcome-message">Update blog content</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.blogs.index') }}">Blogs</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-body">
                <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('POST')

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group mb-3">
                                <label class="form-label">Title *</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $blog->title) }}" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label">Language *</label>
                                <select name="language" class="form-control" required>
                                    <option value="">Select Language</option>
                                    @foreach(['en', 'es'] as $lang)
                                        <option value="{{ $lang }}" {{ old('language', $blog->language) == $lang ? 'selected' : '' }}>
                                            {{ strtoupper($lang) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Excerpt</label>
                                <textarea name="excerpt" class="form-control" rows="3">{{ old('excerpt', $blog->excerpt) }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Author *</label>
                                <select name="author_id" class="form-control" required>
                                    <option value="">Select Author</option>
                                    @foreach($authors as $author)
                                        <option value="{{ $author->id }}" 
                                            {{ (old('author_id', $blog->author_id ?? '') == $author->id) ? 'selected' : '' }}>
                                            {{ $author->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Content *</label>
                                <textarea name="content" id="blogContentEditor" class="form-control" rows="10" required>{{ old('content', $blog->content) }}</textarea>
                            </div>
                            
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                
                                <label class="form-label">Featured Image</label>
                                <div class="alert alert-info mt-2 p-2" style="font-size: 0.8rem;">
                                    <i class="bi bi-info-circle-fill"></i> Recommendation: Upload images in WEBP format (under 100KB) for optimal performance
                                </div>
                                <input type="file" name="featured_image" class="form-control">
                                @if($blog->featured_image)
                                    <div class="mt-2">
                                        <small class="text-muted">Current image:</small>
                                        <a href="{{$blog->featured_image}}" target="_blank" class="d-block">View Image</a>
                                        <img src="{{ $blog->featured_image }}" alt="Current featured image" class="img-thumbnail mt-2" style="max-height: 100px;">
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Category *</label>
                                <select name="category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                            {{ (old('category_id', $blog->category_id) == $category->id) ? 'selected' : '' }}>
                                            {{ $category->name }}
                                            
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <!--<div class="col-md-6">-->
                        <!--    <div class="form-group mb-3">-->
                        <!--        <label class="form-label">Category *</label>-->
                        <!--        <select name="category" class="form-control" required>-->
                        <!--            <option value="">Select Category</option>-->
                        <!--            @foreach(['Mixology ', 'Events Planning','Catering','Mixología','Planificación de Eventos','Servicio de Catering '] as $category)-->
                        <!--                <option value="{{ $category }}" {{ (old('category', $blog->category) == $category) ? 'selected' : '' }}>-->
                        <!--                    {{ strtoupper($category) }}-->
                        <!--                </option>-->

                        <!--            @endforeach-->
                        <!--        </select>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Status *</label>
                                <select name="status" class="form-control" required>
                                    <option value="draft" {{ old('status', $blog->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ old('status', $blog->status) == 'published' ? 'selected' : '' }}>Published</option>
                                    <option value="archived" {{ old('status', $blog->status) == 'archived' ? 'selected' : '' }}>Archived</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Published Date</label>
                                <input type="datetime-local" name="published_at" class="form-control" 
                                    value="{{ old('published_at', $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : '') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Meta Title</label>
                                <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $blog->meta_title) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Meta Description</label>
                                <input type="text" name="meta_description" class="form-control" value="{{ old('meta_description', $blog->meta_description) }}">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Tags</label>
                                <input type="text" name="tags" class="form-control" value="{{ old('tags', $blog->tags) }}" placeholder="Comma separated tags">
                            </div>
                        </div>
                    </div>

                    <div class="form-footer mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update Post
                        </button>
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary">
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
#blogContentEditor {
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
    .create(document.querySelector('#blogContentEditor'), {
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