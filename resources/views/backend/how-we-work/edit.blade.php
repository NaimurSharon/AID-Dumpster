@extends('layouts.app')

@section('title', 'Edit How We Work Item')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Edit How We Work Item</h1>
            <p class="welcome-message">Update process step details</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.home-page.edit') }}">Home Page</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit How We Work</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-header">
                <h3 class="card-title-text">How We Work Details</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.how-we-work.update', $howWeWork) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="title" class="form-label">Title *</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="{{ old('title', $howWeWork->title) }}" required>
                                @error('title')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="icon" class="form-label">Icon Class *</label>
                                <input type="text" class="form-control" id="icon" name="icon" 
                                       value="{{ old('icon', $howWeWork->icon) }}" required 
                                       placeholder="fas fa-check">
                                <small class="form-text">Use Font Awesome icon classes (e.g., fas fa-check, far fa-clock)</small>
                                @error('icon')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="order" class="form-label">Order</label>
                                <input type="number" class="form-control" id="order" name="order" 
                                       value="{{ old('order', $howWeWork->order) }}" min="0">
                                @error('order')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="is_active" class="form-label">Status</label>
                                <select class="form-control" id="is_active" name="is_active">
                                    <option value="1" {{ old('is_active', $howWeWork->is_active) ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ !old('is_active', $howWeWork->is_active) ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('is_active')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control" id="description" name="description" 
                                  rows="4" required>{{ old('description', $howWeWork->description) }}</textarea>
                        @error('description')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Update Process Step
                        </button>
                        <a href="{{ route('admin.home-page.edit') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection