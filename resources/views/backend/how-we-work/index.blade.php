@extends('layouts.app')

@section('title', 'How We Work')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">How We Work Management</h1>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">How We Work</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="row">
            <!-- Add New How We Work Item Form -->
            <div class="col-md-4">
                <div class="luxury-card">
                    <div class="card-body">
                        <h3 class="card-title">Add New Process Step</h3>
                        <form action="{{ route('admin.how-we-work.store') }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="form-label">Icon Class *</label>
                                <input type="text" name="icon" class="form-control" required placeholder="fas fa-check">
                                <small class="form-text text-muted">Use Font Awesome icon classes (e.g., fas fa-check, far fa-clock)</small>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Title *</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3"></textarea>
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
                            <button type="submit" class="btn btn-primary">Add Process Step</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- How We Work List -->
            <div class="col-md-8">
                <div class="luxury-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Icon</th>
                                        <th>Title</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($howWeWorkItems as $item)
                                    <tr>
                                        <td>
                                            <i class="{{ $item->icon }} fa-lg"></i>
                                        </td>
                                        <td>
                                            <strong>{{ $item->title }}</strong>
                                            <div class="text-muted small mt-1">{{ Str::limit($item->description, 50) }}</div>
                                        </td>
                                        <td>{{ $item->order }}</td>
                                        <td>
                                            <span class="badge bg-{{ $item->is_active ? 'success' : 'secondary' }}">
                                                {{ $item->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary edit-how-we-work"
                                                data-id="{{ $item->id }}"
                                                data-icon="{{ $item->icon }}"
                                                data-title="{{ $item->title }}"
                                                data-description="{{ $item->description }}"
                                                data-order="{{ $item->order }}"
                                                data-is_active="{{ $item->is_active ? '1' : '0' }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.how-we-work.destroy', $item->id) }}" method="POST" class="d-inline">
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
<div class="modal fade" id="editHowWeWorkModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Process Step</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editHowWeWorkForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-3">
                        <label class="form-label">Icon Class *</label>
                        <input type="text" name="icon" class="form-control" required placeholder="fas fa-check">
                        <small class="form-text text-muted">Use Font Awesome icon classes (e.g., fas fa-check, far fa-clock)</small>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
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
                    <button type="submit" class="btn btn-primary">Update Process Step</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const editModal = new bootstrap.Modal(document.getElementById('editHowWeWorkModal'));
    
    document.querySelectorAll('.edit-how-we-work').forEach(button => {
        button.addEventListener('click', function() {
            const form = document.getElementById('editHowWeWorkForm');
            const isActive = this.getAttribute('data-is_active') === '1';
            
            form.querySelector('input[name="icon"]').value = this.getAttribute('data-icon');
            form.querySelector('input[name="title"]').value = this.getAttribute('data-title');
            form.querySelector('textarea[name="description"]').value = this.getAttribute('data-description');
            form.querySelector('input[name="order"]').value = this.getAttribute('data-order');
            
            // Set checkbox state
            const checkbox = form.querySelector('input[type="checkbox"][name="is_active"]');
            const hiddenInput = form.querySelector('input[type="hidden"][name="is_active"]');
            
            checkbox.checked = isActive;
            hiddenInput.value = isActive ? '1' : '0';
            
            // Update form action
            form.action = `/admin/how-we-work/${this.getAttribute('data-id')}`;
            
            editModal.show();
        });
    });

    // Add event listener to update hidden field when checkbox changes
    document.getElementById('editHowWeWorkForm').addEventListener('change', function(e) {
        if (e.target.name === 'is_active' && e.target.type === 'checkbox') {
            const hiddenInput = this.querySelector('input[type="hidden"][name="is_active"]');
            hiddenInput.value = e.target.checked ? '1' : '0';
        }
    });
});
</script>
@endpush