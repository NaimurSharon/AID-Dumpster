@extends('layouts.app')

@section('title', 'Navigation Management')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Navigation Management</h1>
            <p class="welcome-message">Manage your website navigation menus</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Navigation</li>
            </ol>
        </nav>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="main-content">
        <!-- Navigation Settings -->
        <div class="luxury-card mb-4">
            <div class="card-header">
                <h3 class="card-title-text">Navigation Settings</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.navigation.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Brand Text *</label>
                                <input type="text" name="brand_text" class="form-control" 
                                       value="{{ old('brand_text', $settings->brand_text ?? 'AID Roofing') }}" required>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label class="form-label">Brand Text Color *</label>
                                <input type="color" name="brand_text_color" class="form-control form-control-color" 
                                       value="{{ old('brand_text_color', $settings->brand_text_color ?? '#ffffff') }}" required>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label class="form-label">Brand Highlight Text</label>
                                <input type="text" name="brand_highlight_text" class="form-control" 
                                       value="{{ old('brand_highlight_text', $settings->brand_highlight_text ?? 'Roofing') }}">
                            </div>
                            
                            <div class="form-group mb-3">
                                <label class="form-label">Brand Highlight Color *</label>
                                <input type="color" name="brand_highlight_color" class="form-control form-control-color" 
                                       value="{{ old('brand_highlight_color', $settings->brand_highlight_color ?? '#d4a63a') }}" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Background Color *</label>
                                <input type="color" name="background_color" class="form-control form-control-color" 
                                       value="{{ old('background_color', $settings->background_color ?? 'rgba(26, 54, 93, 0.95)') }}" required>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label class="form-label">Scrolled Background Color *</label>
                                <input type="color" name="scrolled_background_color" class="form-control form-control-color" 
                                       value="{{ old('scrolled_background_color', $settings->scrolled_background_color ?? '#1a365d') }}" required>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label class="form-label">Button Background Color *</label>
                                <input type="color" name="button_background_color" class="form-control form-control-color" 
                                       value="{{ old('button_background_color', $settings->button_background_color ?? '#E2EED1') }}" required>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label class="form-label">Button Text Color *</label>
                                <input type="color" name="button_text_color" class="form-control form-control-color" 
                                       value="{{ old('button_text_color', $settings->button_text_color ?? '#1a365d') }}" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" value="1" 
                                   class="form-check-input" id="is_active"
                                   {{ old('is_active', $settings->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Settings</button>
                </form>
            </div>
        </div>

        <!-- Header Navigation Items -->
        <div class="luxury-card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title-text">Header Navigation</h3>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNavItemModal" data-location="header">
                    <i class="fas fa-plus me-2"></i>Add Item
                </button>
            </div>
            <div class="card-body">
                @if($headerItems->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Type</th>
                                <th>URL/Route</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($headerItems as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->title }}</strong>
                                        @if($item->children->count() > 0)
                                            <br><small class="text-muted">{{ $item->children->count() }} child items</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $item->type === 'dropdown' ? 'info' : ($item->type === 'button' ? 'warning' : 'primary') }}">
                                            {{ ucfirst($item->type) }}
                                        </span>
                                    </td>
                                    <td>{{ $item->url ?? $item->route }}</td>
                                    <td>{{ $item->order }}</td>
                                    <td>
                                        <form action="{{ route('admin.navigation.items.toggle', $item) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-{{ $item->is_active ? 'success' : 'secondary' }}">
                                                {{ $item->is_active ? 'Active' : 'Inactive' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-warning" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editNavItemModal" 
                                                    data-item-id="{{ $item->id }}"
                                                    data-item-title="{{ $item->title }}"
                                                    data-item-type="{{ $item->type }}"
                                                    data-item-url="{{ $item->url }}"
                                                    data-item-route="{{ $item->route }}"
                                                    data-item-order="{{ $item->order }}"
                                                    data-item-location="{{ $item->location }}"
                                                    data-item-active="{{ $item->is_active }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.navigation.items.destroy', $item) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @foreach($item->children as $child)
                                    <tr>
                                        <td style="padding-left: 40px;">↳ {{ $child->title }}</td>
                                        <td>
                                            <span class="badge bg-secondary">Child Link</span>
                                        </td>
                                        <td>{{ $child->url ?? $child->route }}</td>
                                        <td>{{ $child->order }}</td>
                                        <td>
                                            <form action="{{ route('admin.navigation.items.toggle', $child) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-{{ $child->is_active ? 'success' : 'secondary' }}">
                                                    {{ $child->is_active ? 'Active' : 'Inactive' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-warning" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editNavItemModal" 
                                                        data-item-id="{{ $child->id }}"
                                                        data-item-title="{{ $child->title }}"
                                                        data-item-type="{{ $child->type }}"
                                                        data-item-url="{{ $child->url }}"
                                                        data-item-route="{{ $child->route }}"
                                                        data-item-order="{{ $child->order }}"
                                                        data-item-location="{{ $child->location }}"
                                                        data-item-active="{{ $child->is_active }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('admin.navigation.items.destroy', $child) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-bars fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No header navigation items found.</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Footer Navigation Items -->
        <div class="luxury-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title-text">Footer Navigation</h3>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNavItemModal" data-location="footer">
                    <i class="fas fa-plus me-2"></i>Add Item
                </button>
            </div>
            <div class="card-body">
                @if($footerItems->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>URL/Route</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($footerItems as $item)
                                <tr>
                                    <td>{{ $item->title }}</td>
                                    <td>{{ $item->url ?? $item->route }}</td>
                                    <td>{{ $item->order }}</td>
                                    <td>
                                        <form action="{{ route('admin.navigation.items.toggle', $item) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-{{ $item->is_active ? 'success' : 'secondary' }}">
                                                {{ $item->is_active ? 'Active' : 'Inactive' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-warning" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editNavItemModal" 
                                                    data-item-id="{{ $item->id }}"
                                                    data-item-title="{{ $item->title }}"
                                                    data-item-type="{{ $item->type }}"
                                                    data-item-url="{{ $item->url }}"
                                                    data-item-route="{{ $item->route }}"
                                                    data-item-order="{{ $item->order }}"
                                                    data-item-location="{{ $item->location }}"
                                                    data-item-active="{{ $item->is_active }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.navigation.items.destroy', $item) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?')">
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
                    <i class="fas fa-shoe-prints fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No footer navigation items found.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Add Navigation Item Modal -->
<div class="modal fade" id="addNavItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Navigation Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.navigation.items.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="location" id="modalLocation" value="header">
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                        @error('title')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Parent Item</label>
                        <select name="parent_id" class="form-control">
                            <option value="">None (Top Level)</option>
                            @foreach($headerItems->where('type', 'dropdown') as $dropdown)
                                <option value="{{ $dropdown->id }}" {{ old('parent_id') == $dropdown->id ? 'selected' : '' }}>
                                    {{ $dropdown->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Type *</label>
                        <select name="type" class="form-control" required>
                            <option value="link" {{ old('type') == 'link' ? 'selected' : '' }}>Link</option>
                            <option value="dropdown" {{ old('type') == 'dropdown' ? 'selected' : '' }}>Dropdown</option>
                            <option value="button" {{ old('type') == 'button' ? 'selected' : '' }}>Button</option>
                        </select>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">URL</label>
                        <input type="text" name="url" class="form-control" value="{{ old('url') }}" placeholder="/path or http://">
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Route Name</label>
                        <input type="text" name="route" class="form-control" value="{{ old('route') }}" placeholder="route.name">
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Order *</label>
                        <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}" required min="0">
                    </div>
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="addIsActive" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="addIsActive">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Navigation Item Modal -->
<div class="modal fade" id="editNavItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Navigation Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editNavItemForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" id="editItemTitle" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Type *</label>
                        <select name="type" class="form-control" id="editItemType" required>
                            <option value="link">Link</option>
                            <option value="dropdown">Dropdown</option>
                            <option value="button">Button</option>
                        </select>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">URL</label>
                        <input type="text" name="url" class="form-control" id="editItemUrl" placeholder="/path or http://">
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Route Name</label>
                        <input type="text" name="route" class="form-control" id="editItemRoute" placeholder="route.name">
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Order *</label>
                        <input type="number" name="order" class="form-control" id="editItemOrder" required min="0">
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">Location *</label>
                        <select name="location" class="form-control" id="editItemLocation" required>
                            <option value="header">Header</option>
                            <option value="footer">Footer</option>
                        </select>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="editItemActive">
                        <label class="form-check-label" for="editItemActive">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set location when adding new item
    const addNavItemModal = document.getElementById('addNavItemModal');
    if (addNavItemModal) {
        addNavItemModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const location = button.getAttribute('data-location');
            document.getElementById('modalLocation').value = location;
        });
    }

    // Populate edit modal
    const editNavItemModal = document.getElementById('editNavItemModal');
    if (editNavItemModal) {
        editNavItemModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const itemId = button.getAttribute('data-item-id');
            const itemTitle = button.getAttribute('data-item-title');
            const itemType = button.getAttribute('data-item-type');
            const itemUrl = button.getAttribute('data-item-url');
            const itemRoute = button.getAttribute('data-item-route');
            const itemOrder = button.getAttribute('data-item-order');
            const itemLocation = button.getAttribute('data-item-location');
            const itemActive = button.getAttribute('data-item-active') === '1';

            // Populate form fields
            document.getElementById('editItemTitle').value = itemTitle || '';
            document.getElementById('editItemType').value = itemType || 'link';
            document.getElementById('editItemUrl').value = itemUrl || '';
            document.getElementById('editItemRoute').value = itemRoute || '';
            document.getElementById('editItemOrder').value = itemOrder || '0';
            document.getElementById('editItemLocation').value = itemLocation || 'header';
            document.getElementById('editItemActive').checked = itemActive;

            // Update form action
            document.getElementById('editNavItemForm').action = `/admin/navigation/items/${itemId}`;
        });
    }
});
</script>

<style>
.form-control-color {
    height: 45px;
    padding: 0.375rem;
}

.badge {
    font-size: 0.75em;
}
</style>
@endsection