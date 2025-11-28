@extends('layouts.app')

@section('title', 'Users Management')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header px-4">
        <div class="header-content">
            <h1 class="page-title" style="font-family: 'Nunito Sans', sans-serif;">Users</h1>
            <p class="welcome-message pb-2">Manage all registered users</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Users</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                <div class="d-flex flex-column flex-md-row gap-3 w-100 w-md-auto">
                    <div class="search-box">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" placeholder="Search users..." id="userSearch" class="search-input w-100" value="{{ request('search') }}">
                    </div>
                    <div class="filter-container w-100 w-md-auto">
                        <div class="filter-group d-flex flex-column flex-md-row gap-2">
                            <select class="form-select" id="roleFilter">
                                <option value="">All Roles</option>
                                <option value="consumer" {{ request('role') == 'consumer' ? 'selected' : '' }}>Consumer</option>
                                <option value="contractor" {{ request('role') == 'contractor' ? 'selected' : '' }}>Contractor</option>
                                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            <select class="form-select" id="statusFilter">
                                <option value="">All Statuses</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                <option value="deleted" {{ request('status') == 'deleted' ? 'selected' : '' }}>Deleted</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="luxury-table w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="th-user">User</th>
                                <th class="th-email">Email</th>
                                <th class="th-role">Role</th>
                                <th class="th-status">Status</th>
                                <th class="th-joined">Joined</th>
                                <th class="th-actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr class="user-row">
                                <td class="td-user" data-label="User">
                                    <div class="user-info">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $user->profile->profile_picture ?? asset('images/default-avatar.png') }}" 
                                                alt="{{ $user->name }}" class="avatar rounded-circle me-2">
                                            <div>
                                                <div class="user-name">{{ $user->name }}</div>
                                                @if($user->role === 'contractor' && $user->contractorProfile)
                                                    <small class="text-muted">{{ $user->contractorProfile->company_name }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="td-email" data-label="Email">
                                    {{ $user->email }}
                                </td>
                                <td class="td-role" data-label="Role">
                                    <span class="status-badge role-{{ $user->role }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="td-status" data-label="Status">
                                    
                                </td>
                                <td class="td-joined" data-label="Joined">
                                    <div class="date-info">
                                        <div>{{ $user->created_at->format('M d, Y') }}</div>
                                        <small class="text-muted">{{ $user->created_at->format('h:i A') }}</small>
                                    </div>
                                </td>
                                <td class="td-actions" data-label="Actions">
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.user.show', $user->id) }}" class="action-btn view-btn" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.user.edit', $user->id) }}" class="action-btn edit-btn" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete-btn" title="Delete" onclick="return confirm('Are you sure?')">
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

                <div class="pagination-container mt-4">
                    <nav role="navigation" aria-label="Pagination Navigation" class="luxury-pagination">
                        <div class="pagination-info">
                            <p class="text-sm text-gray-600">
                                Showing <span class="font-medium text-gold">{{ $users->firstItem() }}</span> to 
                                <span class="font-medium text-gold">{{ $users->lastItem() }}</span> of 
                                <span class="font-medium text-gold">{{ $users->total() }}</span> users
                            </p>
                        </div>

                        <div class="pagination-controls mb-4">
                            <ul class="pagination-list">
                                <!-- Previous Page Link -->
                                @if ($users->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="fas fa-chevron-left"></i>
                                        </span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a href="{{ $users->previousPageUrl() }}" class="page-link" rel="prev">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                @endif

                                <!-- Pagination Elements -->
                                @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                                    @if ($page == $users->currentPage())
                                        <li class="page-item active">
                                            <span class="page-link">{{ $page }}</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                                        </li>
                                    @endif
                                @endforeach

                                <!-- Next Page Link -->
                                @if ($users->hasMorePages())
                                    <li class="page-item">
                                        <a href="{{ $users->nextPageUrl() }}" class="page-link" rel="next">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="fas fa-chevron-right"></i>
                                        </span>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Avatar styles */
    .avatar {
        width: 40px;
        height: 40px;
        object-fit: cover;
    }
    
    /* User info styles */
    .user-info {
        display: flex;
        flex-direction: column;
    }
    
    .user-name {
        font-weight: 500;
        color: #323232;
    }
    
    /* Status badge colors */
    .status-active {
        background-color: rgba(40, 167, 69, 0.15);
        color: #28a745;
    }
    
    .status-pending {
        background-color: rgba(255, 193, 7, 0.15);
        color: #ffc107;
    }
    
    .status-suspended {
        background-color: rgba(220, 53, 69, 0.15);
        color: #dc3545;
    }
    
    .status-deleted {
        background-color: rgba(108, 117, 125, 0.15);
        color: #6c757d;
    }
    
    /* Role badge colors */
    .role-admin {
        background-color: rgba(111, 66, 193, 0.15);
        color: #6f42c1;
    }
    
    .role-contractor {
        background-color: rgba(13, 110, 253, 0.15);
        color: #0d6efd;
    }
    
    .role-consumer {
        background-color: rgba(23, 162, 184, 0.15);
        color: #17a2b8;
    }
    
    /* Badge base styles */
    .status-badge {
        display: inline-block;
        padding: 0.3rem 0.6rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        white-space: nowrap;
    }
    
    /* Date info */
    .date-info {
        display: flex;
        flex-direction: column;
    }
    
    /* Action buttons */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }
    
    .action-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        font-size: 0.8rem;
    }
    
    .view-btn {
        background-color: rgba(13, 110, 253, 0.15);
        color: #0d6efd;
    }
    
    .edit-btn {
        background-color: rgba(255, 193, 7, 0.15);
        color: #ffc107;
    }
    
    .delete-btn {
        background-color: rgba(220, 53, 69, 0.15);
        color: #dc3545;
        border: none;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
    }
    /* Dashboard container styles */
    .dashboard-container {
        padding: 1.5rem 1rem;
        min-height: 100vh;
        transition: margin-left 0.3s;
        font-family: 'Nunito Sans', sans-serif;
    }

    .dashboard-header {
        margin-bottom: 1.5rem;
    }

    .main-content {
        padding: 0 1.5rem;
    }

    .page-title {
        font-size: 1.75rem;
        color: #323232;
        margin: 0;
        font-weight: 700;
    }

    .welcome-message {
        color: #b6a08a;
        margin: 0.5rem 0 0;
        font-size: 0.9rem;
        font-weight: 400;
    }

    .luxury-breadcrumb {
        background-color: #FFFFFF;
        padding: 0.6rem 1.2rem;
        border-radius: 50px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        font-size: 0.85rem;
    }

    .breadcrumb {
        margin: 0;
        padding: 0;
        display: flex;
        flex-wrap: wrap;
        list-style: none;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        content: ">";
        padding: 0 0.6rem;
        color: #b6a08a;
    }

    .breadcrumb-item a {
        color: #777;
        text-decoration: none;
    }

    .breadcrumb-item a:hover {
        color: #555;
    }

    .breadcrumb-item.active {
        color: #323232;
    }

    .luxury-card {
        background-color: #FFFFFF;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
        border: 1px solid rgba(182, 160, 138, 0.15);
    }

    /* Add these styles to your existing CSS */
.card-header {
    gap: 1rem;
    padding: 1.5rem;
}

.search-box {
    flex: 1;
    width:75%;
}

.filter-container {
    flex: 2;
    min-width: 0; /* Prevent flex item from growing beyond container */
}

.filter-group {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}

.filter-group .form-select {
    flex: 1;
    min-width: 150px;
    max-width: 200px;
}



    .search-icon {
        position: absolute;
        left: 1rem;
        top: 47%;
        transform: translateY(-50%);
        color: #b6a08a;
        font-size: 0.9rem;
    }

    .search-input {
        padding-left: 2.5rem;
        border: 1px solid #e8e5de;
        border-radius: 50px;
        height: 38px;
        min-width: 200px;
        transition: border-color 0.3s ease;
        font-size: 0.9rem;
    }

    .search-input:focus {
        border-color: #b6a08a;
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(182, 160, 138, 0.25);
    }

    .luxury-table {
        width: 100%;
        border-collapse: collapse;
    }

    .luxury-table thead th {
        font-weight: 600;
        color: #b6a08a;
        text-align: left;
        padding: 1rem;
        border-bottom: 1px solid rgba(182, 160, 138, 0.2);
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.7px;
    }

    .luxury-table tbody td {
        padding: 1rem;
        border-bottom: 1px solid rgba(182, 160, 138, 0.1);
        color: #323232;
        vertical-align: middle;
        font-size: 0.9rem;
    }

    .luxury-table tbody tr:last-child td {
        border-bottom: none;
    }

    .luxury-table tbody tr:hover {
        background-color: rgba(182, 160, 138, 0.03);
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .action-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.2s ease-in-out, color 0.2s ease-in-out, transform 0.2s ease-in-out;
        font-size: 0.8rem;
    }

    .view-btn {
        background-color: rgba(13, 110, 253, 0.15);
        color: #0d6efd;
    }

    .action-btn:hover {
        transform: translateY(-2px);
    }

    /* Luxury Pagination Styles */
    .luxury-pagination {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
    }

    .pagination-info {
        font-family: 'Nunito Sans', sans-serif;
        color: #b6a08a;
        font-size: 0.85rem;
    }

    .text-gold {
        color: #b6a08a;
    }

    .pagination-controls {
        display: flex;
        justify-content: center;
    }

    .pagination-list {
        display: flex;
        list-style: none;
        padding: 0;
        margin: 0;
        gap: 0.5rem;
    }

    .page-item {
        margin: 0;
    }

    .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 50%;
        background-color: transparent;
        border: 1px solid #e8e5de;
        color: #b6a08a;
        font-family: 'Nunito Sans', sans-serif;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .page-link:hover {
        background-color: rgba(182, 160, 138, 0.1);
        border-color: #b6a08a;
        transform: translateY(-1px);
    }

    .page-item.active .page-link {
        background-color: #b6a08a;
        border-color: #b6a08a;
        color: white;
        box-shadow: 0 2px 8px rgba(182, 160, 138, 0.3);
    }

    .page-item.disabled .page-link {
        color: #e8e5de;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .page-link i {
        font-size: 0.8rem;
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
        .dashboard-container {
            margin-left: 0;
            padding: 0;
        }
        
        .main-content {
            padding: 0;
        }

        .luxury-table thead {
            display: none;
        }

        .luxury-table, .luxury-table tbody, .luxury-table tr, .luxury-table td {
            display: block;
            width: 100%;
        }

        .luxury-table tr {
            margin-bottom: 1rem;
            border: 1px solid rgba(182, 160, 138, 0.2);
            border-radius: 8px;
            overflow: hidden;
        }

        .luxury-table td {
            padding: 0.75rem;
            text-align: right;
            position: relative;
            border-bottom: 1px solid rgba(182, 160, 138, 0.1);
        }

        .luxury-table td::before {
            content: attr(data-label);
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            font-weight: 600;
            color: #b6a08a;
            font-size: 0.8rem;
        }

        .luxury-table td .transaction-info,
        .luxury-table td .user-info,
        .luxury-table td .date-info,
        .luxury-table td .action-buttons {
            justify-content: flex-end;
            text-align: right;
        }

        .luxury-table td:last-child {
            border-bottom: none;
        }
    }

    @media (max-width: 768px) {
        .luxury-pagination {
            flex-direction: column;
            gap: 1rem;
        }
        
        .pagination-list {
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .page-link {
            width: 2.2rem;
            height: 2.2rem;
            font-size: 0.8rem;
        }

    .card-header {
        flex-direction: column;
    }
    
    .search-box {
        width: 100%;
        max-width: 100%;
    }
    
    .filter-group {
        width: 100%;
    }
    
    .filter-group .form-select {
        width: 100%;
        max-width: 100%;
    }

        .search-box {
            width: 100%;
            margin-bottom: 1rem;
        }

        .filter-group {
            width: 100%;
        }

        .filter-group .form-select {
            width: 100%;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('userSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                applyFilters();
            }
        });
    }
    
    // Filter functionality
    const roleFilter = document.getElementById('roleFilter');
    const statusFilter = document.getElementById('statusFilter');
    
    if (roleFilter) {
        roleFilter.addEventListener('change', applyFilters);
    }
    
    if (statusFilter) {
        statusFilter.addEventListener('change', applyFilters);
    }
    
    function applyFilters() {
        const search = searchInput ? searchInput.value.trim() : '';
        const role = roleFilter ? roleFilter.value : '';
        const status = statusFilter ? statusFilter.value : '';
        
        let url = "{{ route('admin.user.index') }}?";
        
        if (search) url += `search=${encodeURIComponent(search)}&`;
        if (role) url += `role=${encodeURIComponent(role)}&`;
        if (status) url += `status=${encodeURIComponent(status)}&`;
        
        // Remove trailing & if exists
        if (url.endsWith('&')) {
            url = url.slice(0, -1);
        }
        
        window.location.href = url;
    }

    // Responsive table adjustments
    const tableCells = document.querySelectorAll('.luxury-table td');
    const headers = ['User', 'Email', 'Role', 'Status', 'Joined', 'Actions'];

    tableCells.forEach((cell, index) => {
        const headerIndex = index % headers.length;
        cell.setAttribute('data-label', headers[headerIndex]);
    });
});
</script>
@endpush