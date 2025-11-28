@extends('layouts.app')

@section('title', 'Edit Partner')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Edit Partner</h1>
            <p class="welcome-message">Update partner details and logo</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.home-page.edit') }}">Home Page</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Partner</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-header">
                <h3 class="card-title-text">Partner Details</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.partners.update', $partner) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="name" class="form-label">Name *</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="{{ old('name', $partner->name) }}" required>
                                @error('name')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="url" class="form-label">Website URL</label>
                                <input type="url" class="form-control" id="url" name="url" 
                                       value="{{ old('url', $partner->url) }}" placeholder="https://example.com">
                                @error('url')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="logo" class="form-label">Logo</label>
                                <input type="file" class="form-control" id="logo" name="logo" 
                                       accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                @error('logo')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                                
                                @if($partner->logo)
                                    <div class="mt-3">
                                        <img src="{{ asset('storage/' . $partner->logo) }}" 
                                             alt="{{ $partner->name }} logo" 
                                             class="img-thumbnail" 
                                             style="max-height: 150px;">
                                        <small class="d-block text-muted mt-1">Current logo</small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Update Partner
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