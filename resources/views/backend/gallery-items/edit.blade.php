@extends('layouts.app')

@section('title', 'Gallery Items')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Gallery Items Management</h1>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Gallery Items</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="row">
            <!-- Add New Gallery Item Form -->
            <div class="col-md-4">
                <div class="luxury-card">
                    <div class="card-body">
                        <h3 class="card-title">Add New Gallery Item</h3>
                        <form action="{{ route('admin.gallery-items.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="form-label">Title *</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Image *</label>
                                <input type="file" name="image" class="form-control" accept="image/*" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Category</label>
                                <input type="text" name="category" class="form-control">
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Order</label>
                                <input type="number" name="order" class="form-control" value="0">
                            </div>
                            <div class="form-group mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Gallery Item</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Gallery Items List -->
            <div class="col-md-8">
                <div class="luxury-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($galleryItems as $item)
                                    <tr>
                                        <td>
                                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" style="max-height: 50px;">
                                        </td>
                                        <td>
                                            <strong>{{ $item->title }}</strong>
                                            <div class="text-muted small mt-1">{{ Str::limit($item->description, 50) }}</div>
                                        </td>
                                        <td>{{ $item->category }}</td>
                                        <td>{{ $item->order }}</td>
                                        <td>
                                            <span class="badge bg-{{ $item->is_active ? 'success' : 'secondary' }}">
                                                {{ $item->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary edit-gallery-item"
                                                data-id="{{ $item->id }}"
                                                data-title="{{ $item->title }}"
                                                data-description="{{ $item->description }}"
                                                data-category="{{ $item->category }}"
                                                data-order="{{ $item->order }}"
                                                data-is_active="{{ $item->is_active ? '1' : '0' }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.home-page.gallery-items.destroy', $item->id) }}" method="POST" class="d-inline">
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
<div class="modal fade" id="editGalleryItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Gallery Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editGalleryItemForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="form-text text-muted">Leave empty to keep current image</small>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Order</label>
                        <input type="number" name="order" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <div class="form-check">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active" value="1">
                            <label class="form-check-label" for="edit_is_active">Active</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Gallery Item</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const editModal = new bootstrap.Modal(document.getElementById('editGalleryItemModal'));
    
    document.querySelectorAll('.edit-gallery-item').forEach(button => {
        button.addEventListener('click', function() {
            const form = document.getElementById('editGalleryItemForm');
            const isActive = this.getAttribute('data-is_active') === '1';
            
            form.querySelector('input[name="title"]').value = this.getAttribute('data-title');
            form.querySelector('textarea[name="description"]').value = this.getAttribute('data-description');
            form.querySelector('input[name="category"]').value = this.getAttribute('data-category');
            form.querySelector('input[name="order"]').value = this.getAttribute('data-order');
            
            // Set checkbox state
            const checkbox = form.querySelector('input[type="checkbox"][name="is_active"]');
            const hiddenInput = form.querySelector('input[type="hidden"][name="is_active"]');
            
            checkbox.checked = isActive;
            hiddenInput.value = isActive ? '1' : '0';
            
            // Update form action
            form.action = `/admin/home-page/gallery-items/${this.getAttribute('data-id')}`;
            
            editModal.show();
        });
    });

    // Add event listener to update hidden field when checkbox changes
    document.getElementById('editGalleryItemForm').addEventListener('change', function(e) {
        if (e.target.name === 'is_active' && e.target.type === 'checkbox') {
            const hiddenInput = this.querySelector('input[type="hidden"][name="is_active"]');
            hiddenInput.value = e.target.checked ? '1' : '0';
        }
    });
});
</script>
@endpush