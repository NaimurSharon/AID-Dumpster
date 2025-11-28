@extends('layouts.app')

@section('title', 'Edit FAQ')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Edit FAQ</h1>
            <p class="welcome-message">Update frequently asked question</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.home-page.edit') }}">Home Page</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit FAQ</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-header">
                <h3 class="card-title-text">FAQ Details</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.faqs.update', $faq) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="question" class="form-label">Question *</label>
                        <input type="text" class="form-control" id="question" name="question" 
                               value="{{ old('question', $faq->question) }}" required>
                        @error('question')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="answer" class="form-label">Answer *</label>
                        <textarea class="form-control" id="answer" name="answer" 
                                  rows="5" required>{{ old('answer', $faq->answer) }}</textarea>
                        @error('answer')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="order" class="form-label">Order</label>
                                <input type="number" class="form-control" id="order" name="order" 
                                       value="{{ old('order', $faq->order) }}" min="0">
                                @error('order')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="is_active" class="form-label">Status</label>
                                <select class="form-control" id="is_active" name="is_active">
                                    <option value="1" {{ old('is_active', $faq->is_active) ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ !old('is_active', $faq->is_active) ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('is_active')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Update FAQ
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