@extends('layouts.app')

@section('title', 'FAQs')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Frequently Asked Questions About Services</h1>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">FAQs</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="row">
            <!-- Add New FAQ Form -->
            <div class="col-md-4">
                <div class="luxury-card">
                    <div class="card-body">
                        <h3 class="card-title">Add New FAQ</h3>
                        <form action="{{ route('admin.faqs.store') }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="form-label">Question *</label>
                                <input type="text" name="question" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Answer *</label>
                                <textarea name="answer" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Order</label>
                                <input type="number" name="order" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Add FAQ</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- FAQs List -->
            <div class="col-md-8">
                <div class="luxury-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Question</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($faqs as $faq)
                                    <tr>
                                        <td>
                                            <strong>{{ $faq->question }}</strong>
                                            <div class="text-muted small mt-1">{{ Str::limit($faq->answer, 100) }}</div>
                                        </td>
                                        <td>{{ $faq->order }}</td>
                                        <td>
                                            <span class="badge bg-{{ $faq->is_active ? 'success' : 'secondary' }}">
                                                {{ $faq->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary edit-faq"
                                                data-id="{{ $faq->id }}"
                                                data-question="{{ $faq->question }}"
                                                data-answer="{{ $faq->answer }}"
                                                data-order="{{ $faq->order }}"
                                                data-is_active="{{ $faq->is_active ? '1' : '0' }}"> <!-- Important change here -->
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST" class="d-inline">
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
<div class="modal fade" id="editFaqModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit FAQ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editFaqForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-3">
                        <label class="form-label">Question *</label>
                        <input type="text" name="question" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Answer *</label>
                        <textarea name="answer" class="form-control" rows="3" required></textarea>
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
                    <button type="submit" class="btn btn-primary">Update FAQ</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


<style>
    .dashboard-container{
        margin-left:40px;
    }
    
    @media (max-width: 991px) {
    .dashboard-container {
        margin-left: 0;
    }
</style>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const editModal = new bootstrap.Modal(document.getElementById('editFaqModal'));
    
    document.querySelectorAll('.edit-faq').forEach(button => {
        button.addEventListener('click', function() {
            const form = document.getElementById('editFaqForm');
            const isActive = this.getAttribute('data-is_active') === '1';
            
            form.querySelector('input[name="question"]').value = this.getAttribute('data-question');
            form.querySelector('textarea[name="answer"]').value = this.getAttribute('data-answer');
            form.querySelector('input[name="order"]').value = this.getAttribute('data-order');
            
            // Set checkbox state
            const checkbox = form.querySelector('input[type="checkbox"][name="is_active"]');
            const hiddenInput = form.querySelector('input[type="hidden"][name="is_active"]');
            
            checkbox.checked = isActive;
            hiddenInput.value = isActive ? '1' : '0';
            
            // Update form action
            form.action = `/admin/faqs/${this.getAttribute('data-id')}`;
            
            editModal.show();
        });
    });

    // Add event listener to update hidden field when checkbox changes
    document.getElementById('editFaqForm').addEventListener('change', function(e) {
        if (e.target.name === 'is_active' && e.target.type === 'checkbox') {
            const hiddenInput = this.querySelector('input[type="hidden"][name="is_active"]');
            hiddenInput.value = e.target.checked ? '1' : '0';
        }
    });
});
</script>
@endpush