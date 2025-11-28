@extends('layouts.app')

@section('title', 'Authors')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Authors</h1>
            <p class="welcome-message">Manage your blog authors</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.blogs.index') }}">Blogs</a></li>
                <li class="breadcrumb-item active" aria-current="page">Authors</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="row">
            <!-- Add New Author Form -->
            <div class="col-md-4">
                <div class="luxury-card">
                    <div class="card-body">
                        <h3 class="card-title">Add New Author</h3>
                        <form action="{{ route('admin.author.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="form-label">Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Slug *</label>
                                <input type="text" name="slug" class="form-control" required>
                                <small class="text-muted">The "slug" is the URL-friendly version of the name.</small>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Bio</label>
                                <textarea name="bio" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Avatar</label>
                                <input type="file" name="avatar" class="form-control">
                                <div class="alert alert-info mt-2 p-2" style="font-size: 0.8rem;">
                                    <i class="bi bi-info-circle-fill"></i> Recommendation: Upload images in WEBP format (under 100KB) for optimal performance
                                </div>
                            </div>
                            <!--<div class="form-group mb-3">-->
                            <!--    <label class="form-label">Website</label>-->
                            <!--    <input type="url" name="website" class="form-control" placeholder="https://">-->
                            <!--</div>-->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Twitter</label>
                                        <input type="url" name="twitter" class="form-control" placeholder="https://">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">LinkedIn</label>
                                        <input type="url" name="linkedin" class="form-control" placeholder="https://">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Instagram</label>
                                        <input type="url" name="instagram" class="form-control" placeholder="https://">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Facebook</label>
                                        <input type="url" name="facebook" class="form-control" placeholder="https://">
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Add New Author</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Authors List -->
            <div class="col-md-8">
                <div class="luxury-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Posts</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($authors as $author)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $author->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($author->name).'&background=random' }}" 
                                                     alt="{{ $author->name }}" class="rounded-circle me-2" width="40" height="40">
                                                <div>
                                                    <strong>{{ $author->name }}</strong>
                                                    <div class="text-muted small">{{ $author->slug }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $author->email ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $author->posts_count ?? 0 }}</span>
                                        </td>
                                        <td class="author-actions">
                                            <button class="btn btn-sm btn-outline-primary edit-author" 
                                                    data-id="{{ $author->id }}"
                                                    data-name="{{ $author->name }}"
                                                    data-slug="{{ $author->slug }}"
                                                    data-email="{{ $author->email }}"
                                                    data-bio="{{ $author->bio }}"
                                                    data-twitter="{{ $author->twitter }}"
                                                    data-linkedin="{{ $author->linkedin }}"
                                                    data-instagram="{{ $author->instagram }}"
                                                    data-facebook="{{ $author->facebook }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.author.destroy', $author->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editAuthorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Author</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editAuthorForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Slug *</label>
                        <input type="text" name="slug" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Bio</label>
                        <textarea name="bio" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Avatar</label>
                        <div class="alert alert-info mt-2 p-2" style="font-size: 0.8rem;">
                            <i class="bi bi-info-circle-fill"></i> Recommendation: Upload images in WEBP format (under 100KB) for optimal performance
                        </div>
                        <input type="file" name="avatar" class="form-control">
                        <div class="mt-2" id="currentAvatarContainer">
                            <small class="text-muted">Current avatar:</small>
                            <img src="" id="currentAvatar" class="img-thumbnail mt-2" style="max-height: 100px; display: none;">
                        </div>
                    </div>
                    <!--<div class="form-group mb-3">-->
                    <!--    <label class="form-label">Website</label>-->
                    <!--    <input type="url" name="website" class="form-control" placeholder="https://">-->
                    <!--</div>-->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Twitter</label>
                                <input type="url" name="twitter" class="form-control" placeholder="https://">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">LinkedIn</label>
                                <input type="url" name="linkedin" class="form-control" placeholder="https://">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Instagram</label>
                                <input type="url" name="instagram" class="form-control" placeholder="https://">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Facebook</label>
                                <input type="url" name="facebook" class="form-control" placeholder="https://">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Author</button>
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

.author-actions {
    white-space: nowrap;
}

.author-actions .btn {
    margin-right: 5px;
}

@media (max-width: 991px) {
    .dashboard-container {
        margin-left: 0;
    }
    
    .luxury-card {
        margin-bottom: 20px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle edit modal
    const editModal = new bootstrap.Modal(document.getElementById('editAuthorModal'));
    
    document.querySelectorAll('.edit-author').forEach(button => {
        button.addEventListener('click', function() {
            const form = document.getElementById('editAuthorForm');
            const authorId = this.getAttribute('data-id');
            form.action = `/admin/author/${authorId}`;
            
            // Set form values
            form.querySelector('input[name="name"]').value = this.getAttribute('data-name');
            form.querySelector('input[name="slug"]').value = this.getAttribute('data-slug');
            form.querySelector('input[name="email"]').value = this.getAttribute('data-email') || '';
            form.querySelector('textarea[name="bio"]').value = this.getAttribute('data-bio') || '';
            // form.querySelector('input[name="website"]').value = this.getAttribute('data-website') || '';
            form.querySelector('input[name="twitter"]').value = this.getAttribute('data-twitter') || '';
            form.querySelector('input[name="linkedin"]').value = this.getAttribute('data-linkedin') || '';
            form.querySelector('input[name="instagram"]').value = this.getAttribute('data-instagram') || '';
            form.querySelector('input[name="facebook"]').value = this.getAttribute('data-facebook') || '';
            
            // Handle avatar display
            const avatar = this.closest('tr').querySelector('img').src;
            const currentAvatar = document.getElementById('currentAvatar');
            currentAvatar.src = avatar;
            currentAvatar.style.display = 'block';
            
            editModal.show();
        });
    });
    
    // Auto-generate slug from name
    document.querySelector('input[name="name"]').addEventListener('input', function() {
        const slugInput = document.querySelector('input[name="slug"]');
        if (!slugInput.value) {
            const slug = this.value
                .toLowerCase()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
            slugInput.value = slug;
        }
    });
});
</script>
@endpush