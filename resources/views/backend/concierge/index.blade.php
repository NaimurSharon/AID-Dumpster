@extends('layouts.app')

@section('title', 'Concierge Requests')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header px-4">
        <div class="header-content">
            <h1 class="page-title" style="font-family: 'Nunito Sans', sans-serif;">Concierge Requests</h1>
            <p class="welcome-message pb-2">Manage all concierge service requests</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Concierge Requests</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card px-3">
            <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-center align-items-md-center">
                <h3 class="mb-3 mb-md-0 card-title-text w-25" style="font-family: 'Nunito Sans', sans-serif;">All Requests</h3>
                <div class="d-flex flex-column flex-md-row gap-3 w-100 w-md-auto">
                    <div class="search-box w-100">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" placeholder="Search requests..." id="requestSearch" class="search-input w-75" value="{{ $search ?? '' }}">
                    </div>
                </div>
            </div>
            
            <!-- Filters Section -->
            <div class="card-body border-bottom">
                <form method="GET" action="{{ route('admin.concierge.index') }}" class="row g-3">
                    <!--<div class="col-md-3">-->
                    <!--    <label for="statusFilter" class="form-label">Status</label>-->
                    <!--    <select class="form-select" id="statusFilter" name="status">-->
                    <!--        <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Statuses</option>-->
                    <!--        <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>-->
                    <!--        <option value="confirmed" {{ $status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>-->
                    <!--        <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>-->
                    <!--        <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>-->
                    <!--    </select>-->
                    <!--</div>-->
                    <!--<div class="col-md-3">-->
                    <!--    <label for="budgetFilter" class="form-label">Budget</label>-->
                    <!--    <select class="form-select" id="budgetFilter" name="budget">-->
                    <!--        <option value="all" {{ $budget === 'all' ? 'selected' : '' }}>All Budgets</option>-->
                    <!--        <option value="flexible" {{ $budget === 'flexible' ? 'selected' : '' }}>Flexible</option>-->
                    <!--        <option value="500-1000" {{ $budget === '500-1000' ? 'selected' : '' }}>$500 - $1,000</option>-->
                    <!--        <option value="1000-2500" {{ $budget === '1000-2500' ? 'selected' : '' }}>$1,000 - $2,500</option>-->
                    <!--        <option value="2500-5000" {{ $budget === '2500-5000' ? 'selected' : '' }}>$2,500 - $5,000</option>-->
                    <!--        <option value="5000+" {{ $budget === '5000+' ? 'selected' : '' }}>$5,000+</option>-->
                    <!--    </select>-->
                    <!--</div>-->
                    <div class="col-md-6">
                        <label for="dateFrom" class="form-label">Date From</label>
                        <input type="date" class="form-control" id="dateFrom" name="date_from" value="{{ $date_from }}">
                    </div>
                    <div class="col-md-6">
                        <label for="dateTo" class="form-label">Date To</label>
                        <input type="date" class="form-control" id="dateTo" name="date_to" value="{{ $date_to }}">
                    </div>
                    <!--<div class="col-3 d-flex align-items-end">-->
                    <!--    <button type="submit" class="btn btn-primary">-->
                    <!--        <i class="fas fa-filter"></i> Apply Filters-->
                    <!--    </button>-->
                    <!--    <a href="{{ route('admin.concierge.index') }}" class="btn btn-outline-secondary">-->
                    <!--        <i class="fas fa-undo-alt me-1"></i> Reset-->
                    <!--    </a>-->
                    <!--</div>-->
                    <div class="col-12 d-flex justify-content-center align-items-center gap-2 py-2">
                        <a href="{{ route('admin.concierge.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-undo-alt me-1"></i> Reset
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-1"></i> Apply Filters
                        </button>
                    </div>
                </form>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="luxury-table w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="th-name">Name</th>
                                <th class="th-contact">Contact</th>
                                <th class="th-date">Preferred Date</th>
                                <!--<th class="th-guests">Guests</th>-->
                                <!--<th class="th-budget">Budget</th>-->
                                <th class="th-status">Status</th>
                                <th class="th-actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($requests as $request)
                            <tr class="request-row">
                                <td class="td-name" data-label="Name">
                                    <div class="member-info">
                                        <div class="avatar-placeholder">{{ strtoupper(substr($request->name, 0, 1)) }}</div>
                                        <div class="member-details">
                                            <strong class="member-name">{{ $request->name }}</strong>
                                            <small class="text-muted member-joined">Submitted: {{ $request->created_at->format('M d, Y') }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="td-contact" data-label="Contact">
                                    <div class="member-email">{{ $request->email }}</div>
                                    <div class="member-phone">{{ $request->phone }}</div>
                                </td>
                                <td class="td-date" data-label="Date">
                                    {{ $request->preferred_date ? \Carbon\Carbon::parse($request->preferred_date)->format('M d, Y') : 'Flexible' }}
                                </td>
                                <!--<td class="td-guests" data-label="Guests">-->
                                <!--    {{ $request->guest_count }} {{ $request->guest_count == 1 ? 'person' : 'people' }}-->
                                <!--</td>-->
                                <!--<td class="td-budget" data-label="Budget">-->
                                <!--    @isset($budgetRanges[$request->budget_range])-->
                                <!--        {{ $budgetRanges[$request->budget_range] }}-->
                                <!--    @else-->
                                <!--        {{ $request->budget_range }}-->
                                <!--    @endisset-->
                                <!--</td>-->
                                <td class="td-status" data-label="Status">
                                    <span class="status-badge status-{{ $request->status }}">
                                        {{ ucfirst($request->status) }}
                                    </span>
                                </td>
                                <td class="td-actions" data-label="Actions">
                                    <div class="action-buttons">
                                        <a href="#" class="action-btn view-btn" title="View" data-bs-toggle="modal" data-bs-target="#requestModal{{ $request->id }}">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="{{ route('admin.concierge.destroy', $request->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete-btn" title="Delete" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Request Details Modal -->
                            <div class="modal fade" id="requestModal{{ $request->id }}" tabindex="-1" aria-labelledby="requestModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="requestModalLabel">Request Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row mb-4">
                                                <div class="col-md-6">
                                                    <div class="detail-card">
                                                        <h6 class="detail-card-title">Client Information</h6>
                                                        <div class="detail-card-body">
                                                            <div class="detail-item">
                                                                <span class="detail-label">Name:</span>
                                                                <span class="detail-value">{{ $request->name }}</span>
                                                            </div>
                                                            <div class="detail-item">
                                                                <span class="detail-label">Email:</span>
                                                                <span class="detail-value">{{ $request->email }}</span>
                                                            </div>
                                                            <div class="detail-item">
                                                                <span class="detail-label">Phone:</span>
                                                                <span class="detail-value">{{ $request->phone }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="detail-card">
                                                        <h6 class="detail-card-title">Service Details</h6>
                                                        <div class="detail-card-body">
                                                            <div class="detail-item">
                                                                <span class="detail-label">Preferred Date:</span>
                                                                <span class="detail-value">{{ $request->preferred_date ? \Carbon\Carbon::parse($request->preferred_date)->format('M d, Y') : 'Flexible' }}</span>
                                                            </div>
                                                            <!--<div class="detail-item">-->
                                                            <!--    <span class="detail-label">Guests:</span>-->
                                                            <!--    <span class="detail-value">{{ $request->guest_count }}</span>-->
                                                            <!--</div>-->
                                                            <!--<div class="detail-item">-->
                                                            <!--    <span class="detail-label">Budget:</span>-->
                                                            <!--    <span class="detail-value">-->
                                                            <!--        @isset($budgetRanges[$request->budget_range])-->
                                                            <!--            {{ $budgetRanges[$request->budget_range] }}-->
                                                            <!--        @else-->
                                                            <!--            {{ $request->budget_range }}-->
                                                            <!--        @endisset-->
                                                            <!--    </span>-->
                                                            <!--</div>-->
                                                            <div class="detail-item">
                                                                <span class="detail-label">Status:</span>
                                                                <span class="detail-value status-badge status-{{ $request->status }}">{{ ucfirst($request->status) }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="detail-card">
                                                <h6 class="detail-card-title">Requirements</h6>
                                                <div class="detail-card-body">
                                                    <div class="requirements-content">
                                                        {!! nl2br(e($request->requirements)) !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            @if($request->status == 'pending')
                                            <!--<form  method="POST" class="d-inline">-->
                                            <!--    @csrf-->
                                            <!--    @method('PUT')-->
                                            <!--    <input type="hidden" name="status" value="confirmed">-->
                                            <!--    <button type="submit" class="btn btn-primary">Confirm Request</button>-->
                                            <!--</form>-->
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">No requests found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination-container mt-4">
                    <nav role="navigation" aria-label="Pagination Navigation" class="luxury-pagination">
                        <div class="pagination-info">
                            <p class="text-sm text-gray-600">
                                Showing <span class="font-medium text-gold">{{ $requests->firstItem() }}</span> to 
                                <span class="font-medium text-gold">{{ $requests->lastItem() }}</span> of 
                                <span class="font-medium text-gold">{{ $requests->total() }}</span> requests
                            </p>
                        </div>

                        <div class="pagination-controls mb-4">
                            <ul class="pagination-list">
                                <!-- Previous Page Link -->
                                @if ($requests->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="fas fa-chevron-left"></i>
                                        </span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a href="{{ $requests->previousPageUrl() }}" class="page-link" rel="prev">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                @endif

                                <!-- Pagination Elements -->
                                @foreach ($requests->getUrlRange(1, $requests->lastPage()) as $page => $url)
                                    @if ($page == $requests->currentPage())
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
                                @if ($requests->hasMorePages())
                                    <li class="page-item">
                                        <a href="{{ $requests->nextPageUrl() }}" class="page-link" rel="next">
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
 @import url('https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap');

.dashboard-container {
    margin-left:20px;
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

.card-header {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid rgba(182, 160, 138, 0.1);
}

.card-title-text {
    font-family: 'Nunito Sans', sans-serif;
    font-size: 1.25rem;
    color: #323232;
    margin: 0;
    font-weight: 600;
}

.search-box {
    position: relative;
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

.form-select, .form-control {
    border: 1px solid #e8e5de;
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.form-select:focus, .form-control:focus {
    border-color: #b6a08a;
    box-shadow: 0 0 0 0.2rem rgba(182, 160, 138, 0.25);
}

.btn {
    border-radius: 50px;
    padding: 0.5rem 1.5rem;
    font-size: 0.9rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary {
    background-color: #b6a08a;
    border-color: #b6a08a;
}

.btn-primary:hover {
    background-color: #9c8a75;
    border-color: #9c8a75;
}

.btn-secondary {
    background-color: #e8e5de;
    border-color: #e8e5de;
    color: #323232;
}

.btn-secondary:hover {
    background-color: #d1ccc3;
    border-color: #d1ccc3;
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

.member-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.avatar-placeholder {
    display: inline-flex;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #b6a08a;
    color: white;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 1rem;
    line-height: 1;
    flex-shrink: 0;
}

.member-details {
    display: flex;
    flex-direction: column;
}

.member-name {
    font-weight: 600;
    color: #323232;
    line-height: 1.2;
}

.member-joined {
    font-size: 0.8rem;
    color: #777;
}

.member-email, .member-phone {
    font-size: 0.85rem;
    color: #555;
    line-height: 1.4;
}

.status-badge {
    display: inline-block;
    padding: 0.3rem 0.6rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-pending {
    background-color: rgba(255, 193, 7, 0.15);
    color: #ffc107;
}

.status-confirmed {
    background-color: rgba(40, 167, 69, 0.15);
    color: #28a745;
}

.status-cancelled {
    background-color: rgba(220, 53, 69, 0.15);
    color: #dc3545;
}

.status-completed {
    background-color: rgba(13, 110, 253, 0.15);
    color: #0d6efd;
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

/* Add this to your styles section */
.filter-section .form-label {
    font-weight: 500;
    color: #555;
    font-size: 0.85rem;
    margin-bottom: 0.5rem;
}

.filter-section .form-select,
.filter-section .form-control {
    border: 1px solid #e8e5de;
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    height: 42px;
}

.filter-section .form-select:focus,
.filter-section .form-control:focus {
    border-color: #b6a08a;
    box-shadow: 0 0 0 0.2rem rgba(182, 160, 138, 0.15);
}

.filter-section .btn {
    border-radius: 8px;
    padding: 0.5rem 1.25rem;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 120px;
}

.filter-section .btn-primary {
    background-color: #b6a08a;
    border-color: #b6a08a;
}

.filter-section .btn-primary:hover {
    background-color: #9c8a75;
    border-color: #9c8a75;
}

.filter-section .btn-outline-secondary {
    border-color: #e8e5de;
    color: #555;
}

.filter-section .btn-outline-secondary:hover {
    background-color: #f8f9fa;
    border-color: #d1ccc3;
}


.delete-btn {
    background-color: rgba(220, 53, 69, 0.15);
    color: #dc3545;
    border: none;
}

.action-btn:hover {
    transform: translateY(-2px);
}

/* Modal Styles */
.modal-content {
    border-radius: 12px;
    border: none;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

.modal-header {
    border-bottom: 1px solid rgba(182, 160, 138, 0.1);
    padding: 1.5rem;
}

.modal-title {
    font-weight: 600;
    color: #323232;
}

.modal-body {
    padding: 1.5rem;
}

.modal-footer {
    border-top: 1px solid rgba(182, 160, 138, 0.1);
    padding: 1rem 1.5rem;
}

.detail-card {
    background-color: #f9f9f7;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.detail-card-title {
    font-size: 0.9rem;
    color: #b6a08a;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 0.75rem 1rem;
    margin: 0;
    border-bottom: 1px solid rgba(182, 160, 138, 0.1);
}

.detail-card-body {
    padding: 1rem;
}

.detail-item {
    display: flex;
    margin-bottom: 0.75rem;
}

.detail-item:last-child {
    margin-bottom: 0;
}

.detail-label {
    font-weight: 600;
    color: #323232;
    min-width: 120px;
    font-size: 0.85rem;
}

.detail-value {
    color: #555;
    font-size: 0.85rem;
}

.requirements-content {
    background-color: #f9f9f7;
    padding: 1rem;
    border-radius: 8px;
    line-height: 1.6;
    font-size: 0.9rem;
}

/* Pagination Styles */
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

    .luxury-table td .member-info,
    .luxury-table td .action-buttons {
        justify-content: flex-end;
    }

    .luxury-table td:last-child {
        border-bottom: none;
    }
}

@media (max-width: 768px) {
    .filter-section .col-12 {
        justify-content: center !important;
    }
    
    .filter-section .btn {
        width: 100%;
    }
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
        align-items: flex-start;
    }

    .search-box {
        width: 100%;
        margin-bottom: 1rem;
    }
    
    .modal-body .row {
        flex-direction: column;
    }
    
    .modal-body .col-md-6 {
        width: 100%;
        margin-bottom: 1rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('requestSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                if (searchTerm.length > 0) {
                    window.location.href = "{{ route('admin.concierge.index') }}?search=" + encodeURIComponent(searchTerm);
                } else {
                    window.location.href = "{{ route('admin.concierge.index') }}";
                }
            }
        });
    }

    // Responsive table adjustments
    const tableCells = document.querySelectorAll('.luxury-table td');
    // const headers = ['Name', 'Contact', 'Date', 'Guests', 'Budget', 'Status', 'Actions'];
    const headers = ['Name', 'Contact', 'Date', 'Status', 'Actions'];

    tableCells.forEach((cell, index) => {
        const headerIndex = index % headers.length;
        cell.setAttribute('data-label', headers[headerIndex]);
    });

    // Date range validation
    const dateFrom = document.getElementById('dateFrom');
    const dateTo = document.getElementById('dateTo');
    
    if (dateFrom && dateTo) {
        dateFrom.addEventListener('change', function() {
            if (dateTo.value && this.value > dateTo.value) {
                dateTo.value = this.value;
            }
        });
        
        dateTo.addEventListener('change', function() {
            if (dateFrom.value && this.value < dateFrom.value) {
                dateFrom.value = this.value;
            }
        });
    }
});
</script>
@endpush