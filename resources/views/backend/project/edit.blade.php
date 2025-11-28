@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
<div class="dashboard-container" style="font-family: 'Nunito Sans', sans-serif;">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title" style="font-family: 'Nunito Sans', sans-serif;">Edit Project</h1>
            <p class="welcome-message">Update project details and specifications</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.project.index') }}">Projects</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-header">
                <h3 class="card-title-text" style="font-family: 'Nunito Sans', sans-serif;">Edit Project: {{ $project->title }}</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.project.update', $project) }}">
                    @csrf
                    @method('PUT')

                    <div class="row my-3">
                        <div class="col-md-6">
                            <h5 class="section-title mb-3">Basic Information</h5>
                            
                            <div class="form-group mb-3">
                                <label for="title" class="form-label">Project Title *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" 
                                    value="{{ old('title', $project->title) }}" required>
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="category_id" class="form-label">Category *</label>
                                <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                                    <option value="">Select a category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $project->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="draft" {{ old('status', $project->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="posted" {{ old('status', $project->status) == 'posted' ? 'selected' : '' }}>Posted</option>
                                    <option value="assigned" {{ old('status', $project->status) == 'assigned' ? 'selected' : '' }}>Assigned</option>
                                    <option value="completed" {{ old('status', $project->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ old('status', $project->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                @error('status')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="visibility" class="form-label">Visibility *</label>
                                <select class="form-select @error('visibility') is-invalid @enderror" id="visibility" name="visibility" required>
                                    <option value="public" {{ old('visibility', $project->visibility) == 'public' ? 'selected' : '' }}>Public</option>
                                    <option value="private" {{ old('visibility', $project->visibility) == 'private' ? 'selected' : '' }}>Private</option>
                                </select>
                                @error('visibility')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h5 class="section-title mb-3">Project Details</h5>
                            
                            <div class="form-group mb-3">
                                <label for="project_type" class="form-label">Project Type *</label>
                                <select class="form-select @error('project_type') is-invalid @enderror" id="project_type" name="project_type" required>
                                    <option value="one_time" {{ old('project_type', $project->project_type) == 'one_time' ? 'selected' : '' }}>One Time</option>
                                    <option value="ongoing" {{ old('project_type', $project->project_type) == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                                </select>
                                @error('project_type')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="experience_level" class="form-label">Experience Level *</label>
                                <select class="form-select @error('experience_level') is-invalid @enderror" id="experience_level" name="experience_level" required>
                                    <option value="entry" {{ old('experience_level', $project->experience_level) == 'entry' ? 'selected' : '' }}>Entry Level</option>
                                    <option value="intermediate" {{ old('experience_level', $project->experience_level) == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                                    <option value="expert" {{ old('experience_level', $project->experience_level) == 'expert' ? 'selected' : '' }}>Expert</option>
                                </select>
                                @error('experience_level')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="location_type" class="form-label">Location Type *</label>
                                <select class="form-select @error('location_type') is-invalid @enderror" id="location_type" name="location_type" required>
                                    <option value="remote" {{ old('location_type', $project->location_type) == 'remote' ? 'selected' : '' }}>Remote</option>
                                    <option value="onsite" {{ old('location_type', $project->location_type) == 'onsite' ? 'selected' : '' }}>Onsite</option>
                                    <option value="hybrid" {{ old('location_type', $project->location_type) == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                </select>
                                @error('location_type')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="budget" class="form-label">Budget ($)</label>
                                <input type="number" step="0.01" class="form-control @error('budget') is-invalid @enderror" id="budget" name="budget" 
                                    value="{{ old('budget', $project->budget) }}">
                                @error('budget')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="section-title mb-3">Description</h5>
                            
                            <div class="form-group mb-3">
                                <label for="description" class="form-label">Project Description *</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="6" required>{{ old('description', $project->description) }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="section-title mb-3">Timeline</h5>
                            
                            <div class="form-group mb-3">
                                <label for="timeline" class="form-label">Estimated Timeline</label>
                                <input type="text" class="form-control @error('timeline') is-invalid @enderror" id="timeline" name="timeline" 
                                    value="{{ old('timeline', $project->timeline) }}">
                                @error('timeline')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h5 class="section-title mb-3">Location Details</h5>
                            
                            <div class="form-group mb-3">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" 
                                    value="{{ old('address', $project->address) }}">
                                @error('address')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="city" class="form-label">City</label>
                                        <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" 
                                            value="{{ old('city', $project->city) }}">
                                        @error('city')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-3">
                                        <label for="state" class="form-label">State</label>
                                        <input type="text" class="form-control @error('state') is-invalid @enderror" id="state" name="state" 
                                            value="{{ old('state', $project->state) }}">
                                        @error('state')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-3">
                                        <label for="zip_code" class="form-label">Zip Code</label>
                                        <input type="text" class="form-control @error('zip_code') is-invalid @enderror" id="zip_code" name="zip_code" 
                                            value="{{ old('zip_code', $project->zip_code) }}">
                                        @error('zip_code')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary">Update Project</button>
                        <a href="{{ route('projects.show', $project) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Main Container & Layout */
.dashboard-container {
    padding: 2rem;
    font-family: 'Nunito Sans', sans-serif;
    background-color: #f8f9fa;
    min-height: 100vh;
    transition: all 0.3s ease;
}

@media (max-width: 992px) {
    .dashboard-container {
        margin-left: 0;
        padding: 1.5rem;
    }
}

/* Header & Breadcrumb */
.dashboard-header {
    margin-bottom: 2rem;
}

.header-content {
    margin-bottom: 1.5rem;
}

.page-title {
    font-size: 2rem;
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.welcome-message {
    color: #7f8c8d;
    font-size: 1rem;
}

.luxury-breadcrumb {
    background-color: #fff;
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    display: inline-block;
}

.breadcrumb {
    margin: 0;
    padding: 0;
    list-style: none;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: ">";
    padding: 0 0.75rem;
    color: #b6a08a;
    font-weight: 600;
}

.breadcrumb-item a {
    color: #7f8c8d;
    text-decoration: none;
    transition: color 0.3s;
}

.breadcrumb-item a:hover {
    color: #b6a08a;
}

.breadcrumb-item.active {
    color: #2c3e50;
    font-weight: 600;
}

/* Card Styling */
.luxury-card {
    padding: 2rem;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    border: none;
    margin-bottom: 1.5rem;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.luxury-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
}

.card-header {
    padding: 1.25rem 1.5rem;
    background-color: #fff;
    border-bottom: 1px solid rgba(182, 160, 138, 0.1);
    border-radius: 12px 12px 0 0 !important;
}

.card-header h3 {
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
    font-size: 1.5rem;
}

.card-body {
    padding: 1.5rem;
}

/* Form Elements */
.section-title {
    font-size: 1.1rem;
    color: #b6a08a;
    border-bottom: 1px solid #e8e5de;
    padding-bottom: 0.5rem;
    margin-bottom: 1.5rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    font-weight: 600;
    color: #34495e;
    margin-bottom: 0.5rem;
    display: block;
    font-size: 0.9rem;
}

.form-control, .form-select {
    height: calc(2.5rem + 2px);
    padding: 0.5rem 1rem;
    border: 1px solid rgba(182, 160, 138, 0.3);
    border-radius: 6px;
    color: #34495e;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #b6a08a;
    box-shadow: 0 0 0 0.25rem rgba(182, 160, 138, 0.25);
    outline: none;
}

textarea.form-control {
    min-height: 120px;
    resize: vertical;
}

/* Form Footer */
.form-footer {
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e8e5de;
    margin-top: 1.5rem;
}

.btn {
    padding: 0.5rem 1.25rem;
    border-radius: 6px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary {
    background-color: #b6a08a;
    border-color: #b6a08a;
    color: #fff;
}

.btn-primary:hover {
    background-color: #9c8a75;
    border-color: #9c8a75;
}

.btn-outline-secondary {
    border-color: #95a5a6;
    color: #95a5a6;
}

.btn-outline-secondary:hover {
    background-color: #95a5a6;
    color: #fff;
}

/* Error Styling */
.is-invalid {
    border-color: #e74c3c !important;
}

.invalid-feedback {
    color: #e74c3c;
    font-size: 0.85rem;
    margin-top: 0.25rem;
}

.text-muted {
    color: #95a5a6 !important;
    font-size: 0.85rem;
}
</style>
@endpush