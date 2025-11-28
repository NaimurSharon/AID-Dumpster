@extends('layouts.app')

@section('title', 'Areas We Serve')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Areas We Serve Management</h1>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Areas We Serve</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="row">
            <!-- Add New Area Form -->
            <div class="col-md-4">
                <div class="luxury-card">
                    <div class="card-body">
                        <h3 class="card-title">Add New Area</h3>
                        <form action="{{ route('admin.areas.store') }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="form-label">Name *</label>
                                <input type="text" name="name" class="form-control" required>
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
                            <button type="submit" class="btn btn-primary">Add Area</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Areas List -->
            <div class="col-md-8">
                <div class="luxury-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($areas as $area)
                                    <tr>
                                        <td>
                                            <strong>{{ $area->name }}</strong>
                                        </td>
                                        <td>{{ $area->order }}</td>
                                        <td>
                                            <span class="badge bg-{{ $area->is_active ? 'success' : 'secondary' }}">
                                                {{ $area->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary edit-area"
                                                data-id="{{ $area->id }}"
                                                data-name="{{ $area->name }}"
                                                data-order="{{ $area->order }}"
                                                data-is_active="{{ $area->is_active ? '1' : '0' }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.areas.destroy', $area->id) }}" method="POST" class="d-inline">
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
<div class="modal fade" id="editAreaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Area</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editAreaForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" class="form-control" required>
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
                    <button type="submit" class="btn btn-primary">Update Area</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const editModal = new bootstrap.Modal(document.getElementById('editAreaModal'));
    
    document.querySelectorAll('.edit-area').forEach(button => {
        button.addEventListener('click', function() {
            const form = document.getElementById('editAreaForm');
            const isActive = this.getAttribute('data-is_active') === '1';
            
            form.querySelector('input[name="name"]').value = this.getAttribute('data-name');
            form.querySelector('input[name="order"]').value = this.getAttribute('data-order');
            
            // Set checkbox state
            const checkbox = form.querySelector('input[type="checkbox"][name="is_active"]');
            const hiddenInput = form.querySelector('input[type="hidden"][name="is_active"]');
            
            checkbox.checked = isActive;
            hiddenInput.value = isActive ? '1' : '0';
            
            // Update form action
            form.action = `/admin/areas/${this.getAttribute('data-id')}`;
            
            editModal.show();
        });
    });

    // Add event listener to update hidden field when checkbox changes
    document.getElementById('editAreaForm').addEventListener('change', function(e) {
        if (e.target.name === 'is_active' && e.target.type === 'checkbox') {
            const hiddenInput = this.querySelector('input[type="hidden"][name="is_active"]');
            hiddenInput.value = e.target.checked ? '1' : '0';
        }
    });
});
</script>
@endpush