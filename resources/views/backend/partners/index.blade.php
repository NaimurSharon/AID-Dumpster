@extends('layouts.app')

@section('title', 'Partners')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Partners Management</h1>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Partners</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="row">
            <!-- Add New Partner Form -->
            <div class="col-md-4">
                <div class="luxury-card">
                    <div class="card-body">
                        <h3 class="card-title">Add New Partner</h3>
                        <form action="{{ route('admin.partners.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="form-label">Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Logo *</label>
                                <input type="file" name="logo" class="form-control" accept="image/*" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Website URL</label>
                                <input type="url" name="url" class="form-control" placeholder="https://example.com">
                            </div>
                            <button type="submit" class="btn btn-primary">Add Partner</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Partners List -->
            <div class="col-md-8">
                <div class="luxury-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Logo</th>
                                        <th>Name</th>
                                        <th>Website</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($partners as $partner)
                                    <tr>
                                        <td>
                                            <img src="{{ asset('public/storage/' . $partner->logo) }}" alt="{{ $partner->name }}" style="max-height: 50px;">
                                        </td>
                                        <td>
                                            <strong>{{ $partner->name }}</strong>
                                        </td>
                                        <td>
                                            @if($partner->url)
                                                <a href="{{ $partner->url }}" target="_blank">{{ $partner->url }}</a>
                                            @else
                                                <span class="text-muted">No URL</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary edit-partner"
                                                data-id="{{ $partner->id }}"
                                                data-name="{{ $partner->name }}"
                                                data-url="{{ $partner->url }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST" class="d-inline">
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
<div class="modal fade" id="editPartnerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Partner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editPartnerForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Logo</label>
                        <input type="file" name="logo" class="form-control" accept="image/*">
                        <small class="form-text text-muted">Leave empty to keep current logo</small>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Website URL</label>
                        <input type="url" name="url" class="form-control" placeholder="https://example.com">
                    </div>
                    <button type="submit" class="btn btn-primary">Update Partner</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const editModal = new bootstrap.Modal(document.getElementById('editPartnerModal'));
    
    document.querySelectorAll('.edit-partner').forEach(button => {
        button.addEventListener('click', function() {
            const form = document.getElementById('editPartnerForm');
            
            form.querySelector('input[name="name"]').value = this.getAttribute('data-name');
            form.querySelector('input[name="url"]').value = this.getAttribute('data-url');
            
            // Update form action
            form.action = `/admin/partners/${this.getAttribute('data-id')}`;
            
            editModal.show();
        });
    });
});
</script>
@endpush