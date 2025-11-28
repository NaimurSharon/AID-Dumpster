@extends('layouts.app')

@section('title', 'Footer Management')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Footer Management</h1>
            <p class="welcome-message">Manage your website footer content</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Footer</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <!-- Footer Settings -->
        <div class="luxury-card mb-4">
            <div class="card-header">
                <h3 class="card-title-text">Footer Settings</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.footer.settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Background Image</label>
                                <input type="file" name="background_image" class="form-control" accept="image/*">
                                @if($settings && $settings->background_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('public/storage/' . $settings->background_image) }}" 
                                             class="img-thumbnail" style="max-height: 150px;">
                                        <small class="d-block text-muted">Current background image</small>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="form-group mb-3">
                                <label class="form-label">Background Color</label>
                                <input type="color" name="background_color" class="form-control form-control-color" 
                                       value="{{ old('background_color', $settings->background_color ?? '#1a365d') }}">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Text Color</label>
                                <input type="color" name="text_color" class="form-control form-control-color" 
                                       value="{{ old('text_color', $settings->text_color ?? '#ffffff') }}">
                            </div>
                            
                            <div class="form-group mb-3">
                                <label class="form-label">Link Color</label>
                                <input type="color" name="link_color" class="form-control form-control-color" 
                                       value="{{ old('link_color', $settings->link_color ?? '#ffffff') }}">
                            </div>
                            
                            <div class="form-group mb-3">
                                <label class="form-label">Link Hover Color</label>
                                <input type="color" name="link_hover_color" class="form-control form-control-color" 
                                       value="{{ old('link_hover_color', $settings->link_hover_color ?? '#d4a63a') }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Copyright Text</label>
                        <textarea name="copyright_text" class="form-control" rows="3">{{ old('copyright_text', $settings->copyright_text ?? '© [year] AID Roofing Website Design & Development by Xzito Marketing.') }}</textarea>
                        <small class="form-text text-muted">Use [year] for current year placeholder</small>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_active" value="1" 
                               class="form-check-input" id="footer_active"
                               {{ old('is_active', $settings->is_active ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="footer_active">Active</label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Settings</button>
                </form>
            </div>
        </div>

        <!-- Footer Sections -->
        <div class="luxury-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title-text">Footer Sections</h3>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSectionModal">
                    <i class="fas fa-plus me-2"></i>Add Section
                </button>
            </div>
            <div class="card-body">
                @if($sections->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sections as $section)
                                <tr>
                                    <td>
                                        <strong>{{ $section->title }}</strong>
                                        @if($section->links->count() > 0)
                                            <br><small class="text-muted">{{ $section->links->count() }} links</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-capitalize">{{ $section->type }}</span>
                                    </td>
                                    <td>{{ $section->order }}</td>
                                    <td>
                                        <form action="{{ route('admin.footer.sections.toggle', $section) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-{{ $section->is_active ? 'success' : 'secondary' }}">
                                                {{ $section->is_active ? 'Active' : 'Inactive' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-warning" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editSectionModal" 
                                                    data-section-id="{{ $section->id }}"
                                                    data-section-title="{{ $section->title }}"
                                                    data-section-type="{{ $section->type }}"
                                                    data-section-content="{{ $section->content }}"
                                                    data-section-order="{{ $section->order }}"
                                                    data-section-active="{{ $section->is_active }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            
                                            @if(in_array($section->type, ['links', 'logo']))
                                                <button type="button" class="btn btn-sm btn-info" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#manageLinksModal" 
                                                        data-section-id="{{ $section->id }}"
                                                        data-section-title="{{ $section->title }}">
                                                    <i class="fas fa-link"></i>
                                                </button>
                                            @endif
                                            
                                            <form action="{{ route('admin.footer.sections.destroy', $section) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this section?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No footer sections found. Create your first section to get started.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Add Section Modal -->
<div class="modal fade" id="addSectionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Footer Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.footer.sections.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Type *</label>
                        <select name="type" class="form-control" required>
                            <option value="logo">Logo & Social</option>
                            <option value="links">Quick Links</option>
                            <option value="contact">Contact Info</option>
                            <option value="custom">Custom Content</option>
                        </select>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Content</label>
                        <textarea name="content" class="form-control" rows="4" placeholder="Enter content for custom sections"></textarea>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Order *</label>
                        <input type="number" name="order" class="form-control" value="0" required min="0">
                    </div>
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" checked>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Section</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Section Modal -->
<div class="modal fade" id="editSectionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Footer Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editSectionForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" id="editSectionTitle" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Type *</label>
                        <select name="type" class="form-control" id="editSectionType" required>
                            <option value="logo">Logo & Social</option>
                            <option value="links">Quick Links</option>
                            <option value="contact">Contact Info</option>
                            <option value="custom">Custom Content</option>
                        </select>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Content</label>
                        <textarea name="content" class="form-control" rows="4" id="editSectionContent"></textarea>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Order *</label>
                        <input type="number" name="order" class="form-control" id="editSectionOrder" required min="0">
                    </div>
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="editSectionActive">
                        <label class="form-check-label">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Section</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Manage Links Modal -->
<div class="modal fade" id="manageLinksModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Manage Links - <span id="currentSectionTitle"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="linksContainer">
                    <div class="text-center py-3">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading links...</p>
                    </div>
                </div>
                
                <button type="button" class="btn btn-primary mt-3" onclick="addNewLink()">
                    <i class="fas fa-plus me-2"></i>Add New Link
                </button>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit Section Modal
    const editSectionModal = document.getElementById('editSectionModal');
    if (editSectionModal) {
        editSectionModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const sectionId = button.getAttribute('data-section-id');
            const sectionTitle = button.getAttribute('data-section-title');
            const sectionType = button.getAttribute('data-section-type');
            const sectionContent = button.getAttribute('data-section-content');
            const sectionOrder = button.getAttribute('data-section-order');
            const sectionActive = button.getAttribute('data-section-active') === '1';

            // Populate form fields
            document.getElementById('editSectionTitle').value = sectionTitle || '';
            document.getElementById('editSectionType').value = sectionType || 'links';
            document.getElementById('editSectionContent').value = sectionContent || '';
            document.getElementById('editSectionOrder').value = sectionOrder || '0';
            document.getElementById('editSectionActive').checked = sectionActive;

            // Update form action
            document.getElementById('editSectionForm').action = `/admin/footer/sections/${sectionId}`;
        });
    }

    // Manage Links Modal
    const manageLinksModal = document.getElementById('manageLinksModal');
    if (manageLinksModal) {
        manageLinksModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const sectionId = button.getAttribute('data-section-id');
            const sectionTitle = button.getAttribute('data-section-title');

            // Set current section title
            document.getElementById('currentSectionTitle').textContent = sectionTitle;

            // Store section ID for later use
            manageLinksModal.setAttribute('data-section-id', sectionId);

            // Load existing links
            loadLinks(sectionId);
        });
    }
});

function loadLinks(sectionId) {
    const container = document.getElementById('linksContainer');
    container.innerHTML = `
        <div class="text-center py-3">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Loading links...</p>
        </div>
    `;

    fetch(`/admin/footer/sections/${sectionId}/links`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(links => {
            const container = document.getElementById('linksContainer');
            container.innerHTML = '';

            if (links.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-4">
                        <i class="fas fa-link fa-2x text-muted mb-3"></i>
                        <p class="text-muted">No links found for this section.</p>
                    </div>
                `;
            } else {
                links.forEach(link => {
                    container.appendChild(createLinkForm(link, sectionId));
                });
            }
        })
        .catch(error => {
            console.error('Error loading links:', error);
            const container = document.getElementById('linksContainer');
            container.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error loading links. Please try again.
                </div>
            `;
        });
}

function createLinkForm(link = null, sectionId = null) {
    const isEdit = link !== null;
    const form = document.createElement('div');
    form.className = 'link-form border p-3 mb-3 rounded';
    form.setAttribute('data-link-id', isEdit ? link.id : 'new');

    form.innerHTML = `
        <div class="row align-items-center">
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" value="${isEdit ? link.title : ''}" required>
                </div>
            </div>
            <div class="col-md-5">
                <div class="form-group">
                    <label class="form-label">URL *</label>
                    <input type="text" name="url" class="form-control" value="${isEdit ? link.url : ''}" required>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label class="form-label">Order</label>
                    <input type="number" name="order" class="form-control" value="${isEdit ? link.order : '0'}" min="0">
                </div>
            </div>
            <div class="col-md-1">
                <div class="form-group">
                    <div class="form-check form-switch">
                        <input type="checkbox" name="is_active" class="form-check-input" 
                               ${isEdit && link.is_active ? 'checked' : 'checked'}>
                        <label class="form-check-label small">Active</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-between mt-2">
            <button type="button" class="btn btn-sm ${isEdit ? 'btn-warning' : 'btn-success'}" 
                    onclick="saveLink(this, ${sectionId}, ${isEdit ? link.id : 'null'})">
                <i class="fas ${isEdit ? 'fa-save' : 'fa-plus'} me-1"></i>
                ${isEdit ? 'Update' : 'Save'}
            </button>
            <button type="button" class="btn btn-sm btn-danger" onclick="deleteLink(this, ${isEdit ? link.id : 'null'})">
                <i class="fas fa-trash me-1"></i>Delete
            </button>
        </div>
    `;

    return form;
}

function addNewLink() {
    const container = document.getElementById('linksContainer');
    const modal = document.getElementById('manageLinksModal');
    const sectionId = modal.getAttribute('data-section-id');

    if (!sectionId) {
        showToast('Error: Section ID not found', 'error');
        return;
    }

    // Remove "no links" message if present
    if (container.innerHTML.includes('No links found')) {
        container.innerHTML = '';
    }

    container.appendChild(createLinkForm(null, sectionId));
}

function saveLink(button, sectionId, linkId = null) {
    const form = button.closest('.link-form');
    
    // Check if form exists
    if (!form) {
        showToast('Error: Could not find link form', 'error');
        return;
    }

    const titleInput = form.querySelector('input[name="title"]');
    const urlInput = form.querySelector('input[name="url"]');
    const orderInput = form.querySelector('input[name="order"]');
    const activeInput = form.querySelector('input[name="is_active"]');

    // Check if all required elements exist
    if (!titleInput || !urlInput || !orderInput || !activeInput) {
        showToast('Error: Could not find required form fields', 'error');
        return;
    }

    const title = titleInput.value.trim();
    const url = urlInput.value.trim();
    const order = orderInput.value;
    const isActive = activeInput.checked;

    if (!title || !url) {
        showToast('Please fill in all required fields', 'error');
        return;
    }

    // Show loading state
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...';
    button.disabled = true;

    const data = {
        title: title,
        url: url,
        order: parseInt(order) || 0,
        is_active: isActive,
        footer_section_id: sectionId,
        _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    };

    const urlEndpoint = linkId ? `/admin/footer/links/${linkId}` : '/admin/footer/links';
    const method = linkId ? 'PUT' : 'POST';

    fetch(urlEndpoint, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': data._token,
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast(data.message || 'Link saved successfully!', 'success');
            const modal = document.getElementById('manageLinksModal');
            if (modal) {
                const currentSectionId = modal.getAttribute('data-section-id');
                if (currentSectionId) {
                    loadLinks(currentSectionId);
                }
            }
        } else {
            throw new Error(data.message || 'Unknown error occurred');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error saving link: ' + error.message, 'error');
        
        // Restore button state
        button.innerHTML = originalText;
        button.disabled = false;
    });
}

function deleteLink(button, linkId) {
    if (!linkId) {
        // If it's a new unsaved link, just remove the form
        button.closest('.link-form').remove();
        showToast('Link removed', 'info');
        return;
    }

    if (!confirm('Are you sure you want to delete this link?')) {
        return;
    }

    // Show loading state
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Deleting...';
    button.disabled = true;

    fetch(`/admin/footer/links/${linkId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast(data.message || 'Link deleted successfully!', 'success');
            const modal = document.getElementById('manageLinksModal');
            const sectionId = modal.getAttribute('data-section-id');
            loadLinks(sectionId);
        } else {
            throw new Error(data.message || 'Unknown error occurred');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error deleting link: ' + error.message, 'error');
        
        // Restore button state
        button.innerHTML = originalText;
        button.disabled = false;
    });
}


</script>

<style>
.form-control-color {
    height: 45px;
    padding: 0.375rem;
}

.link-form {
    background-color: #f8f9fa;
    transition: all 0.3s ease;
}

.link-form:hover {
    background-color: #e9ecef;
}


</style>
@endsection