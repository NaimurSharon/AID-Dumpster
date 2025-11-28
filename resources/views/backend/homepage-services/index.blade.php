@extends('layouts.app')

@section('title', 'Homepage Services')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Homepage Services Management</h1>
            <p class="welcome-message">Manage services displayed on the homepage</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Homepage Services</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="row">
            <!-- Add New Service Form -->
            <div class="col-md-4">
                <div class="luxury-card">
                    <div class="card-body">
                        <h3 class="card-title">Add New Service</h3>
                        <form action="{{ route('admin.homepage-services.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="form-label">Title *</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Description *</label>
                                <textarea name="description" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Image *</label>
                                <input type="file" name="image" class="form-control" accept="image/*" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Button Text</label>
                                        <input type="text" name="button_text" class="form-control" value="Read More">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Button Link</label>
                                        <input type="text" name="button_link" class="form-control" value="#">
                                    </div>
                                </div>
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
                            <button type="submit" class="btn btn-primary">Add Service</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Services List -->
            <div class="col-md-8">
                <div class="luxury-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Button</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($services as $service)
                                    <tr>
                                        <td>
                                            @if($service->image)
                                            <img src="{{ asset('public/storage/' . $service->image) }}" alt="{{ $service->title }}" style="max-height: 50px; max-width: 80px; object-fit: cover;">
                                            @else
                                            <span class="text-muted">No image</span>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $service->title }}</strong>
                                            <div class="text-muted small mt-1">{{ Str::limit($service->description, 80) }}</div>
                                        </td>
                                        <td>
                                            <small>{{ $service->button_text }}</small>
                                            <div class="text-muted small">{{ $service->button_link }}</div>
                                        </td>
                                        <td>{{ $service->order }}</td>
                                        <td>
                                            <span class="badge bg-{{ $service->is_active ? 'success' : 'secondary' }}">
                                                {{ $service->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary edit-service"
                                                data-id="{{ $service->id }}"
                                                data-title="{{ $service->title }}"
                                                data-description="{{ $service->description }}"
                                                data-button_text="{{ $service->button_text }}"
                                                data-button_link="{{ $service->button_link }}"
                                                data-order="{{ $service->order }}"
                                                data-is_active="{{ $service->is_active ? '1' : '0' }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.homepage-services.destroy', $service->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this service?')">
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
<div class="modal fade" id="editServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editServiceForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Description *</label>
                        <textarea name="description" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="form-text text-muted">Leave empty to keep current image</small>
                        <div id="currentImage" class="mt-2"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Button Text</label>
                                <input type="text" name="button_text" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Button Link</label>
                                <input type="text" name="button_link" class="form-control">
                            </div>
                        </div>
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
                    <button type="submit" class="btn btn-primary">Update Service</button>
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
    margin-bottom: 2rem;
}

.card-body {
    padding: 1.5rem;
}

.card-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 1rem 0;
}

.form-group {
    margin-bottom: 1rem;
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

.btn-outline-primary, .btn-outline-danger {
    padding: 0.375rem 0.75rem;
}

.table th {
    font-weight: 600;
    color: #374151;
    border-bottom: 2px solid #e5e7eb;
}

.table td {
    vertical-align: middle;
}

.badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}

@media (max-width: 768px) {
    .dashboard-container {
        padding: 1rem;
    }
    
    .row {
        flex-direction: column;
    }
    
    .col-md-4, .col-md-8 {
        width: 100%;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const editModal = new bootstrap.Modal(document.getElementById('editServiceModal'));
    
    document.querySelectorAll('.edit-service').forEach(button => {
        button.addEventListener('click', function() {
            const form = document.getElementById('editServiceForm');
            const isActive = this.getAttribute('data-is_active') === '1';
            const serviceId = this.getAttribute('data-id');
            
            // Populate form fields
            form.querySelector('input[name="title"]').value = this.getAttribute('data-title');
            form.querySelector('textarea[name="description"]').value = this.getAttribute('data-description');
            form.querySelector('input[name="button_text"]').value = this.getAttribute('data-button_text');
            form.querySelector('input[name="button_link"]').value = this.getAttribute('data-button_link');
            form.querySelector('input[name="order"]').value = this.getAttribute('data-order');
            
            // Set checkbox state
            const checkbox = form.querySelector('input[type="checkbox"][name="is_active"]');
            const hiddenInput = form.querySelector('input[type="hidden"][name="is_active"]');
            
            checkbox.checked = isActive;
            hiddenInput.value = isActive ? '1' : '0';
            
            // Show current image if exists
            const currentImageContainer = document.getElementById('currentImage');
            const currentImage = this.closest('tr').querySelector('img');
            if (currentImage && currentImage.src) {
                currentImageContainer.innerHTML = `
                    <strong>Current Image:</strong>
                    <div class="mt-1">
                        <img src="${currentImage.src}" alt="Current image" style="max-height: 80px; max-width: 120px; object-fit: cover;" class="border rounded">
                    </div>
                `;
            } else {
                currentImageContainer.innerHTML = '<span class="text-muted">No image uploaded</span>';
            }
            
            // Update form action
            form.action = `/admin/homepage-services/${serviceId}`;
            
            editModal.show();
        });
    });

    // Add event listener to update hidden field when checkbox changes
    document.getElementById('editServiceForm').addEventListener('change', function(e) {
        if (e.target.name === 'is_active' && e.target.type === 'checkbox') {
            const hiddenInput = this.querySelector('input[type="hidden"][name="is_active"]');
            hiddenInput.value = e.target.checked ? '1' : '0';
        }
    });
});
</script>
@endpush