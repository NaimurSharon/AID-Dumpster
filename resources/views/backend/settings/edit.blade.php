@extends('layouts.app')

@section('title', 'Application Settings')

@section('content')
<div class="dashboard-container" style="font-family: 'Nunito Sans', sans-serif;">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title" style="font-family: 'Nunito Sans', sans-serif;">Application Settings</h1>
            <p class="welcome-message">Configure system-wide settings</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Settings</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-body">
                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Application Name *</label>
                                <input type="text" name="app_name" class="form-control" value="{{ old('app_name', setting('app_name', config('app.name'))) }}" required>
                            </div>
                        </div>
                        <!--<div class="col-md-6">-->
                        <!--    <div class="form-group mb-3">-->
                        <!--        <label class="form-label">Primary Color</label>-->
                        <!--        <input type="color" name="primary_color" class="form-control p-1" style="height: 38px; width: 60px;" value="{{ old('primary_color', setting('primary_color', '#b6a08a')) }}">-->
                        <!--    </div>-->
                        <!--</div>-->
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Application Logo</label>
                                <input type="file" name="app_logo" class="form-control">
                                @if(setting('app_logo'))
                                    <div class="mt-2">
                                        <small class="text-muted">Current logo:</small>
                                        <img src="{{asset('public/storage/' . setting('app_logo')) }}" alt="App Logo" style="max-height: 50px;" class="d-block mt-1">
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Footer Logo</label>
                                <input type="file" name="footer_logo" class="form-control">
                                @if(setting('footer_logo'))
                                    <div class="mt-2">
                                        <small class="text-muted">Current footer logo:</small>
                                        <img src="{{asset('public/storage/' . setting('footer_logo')) }}" alt="Footer Logo" style="max-height: 50px;" class="d-block mt-1">
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Favicon</label>
                                <input type="file" name="favicon" class="form-control">
                                @if(setting('favicon'))
                                    <div class="mt-2">
                                        <small class="text-muted">Current favicon:</small>
                                        <img src="{{ asset('public/storage/' . setting('favicon')) }}" alt="Favicon" style="max-height: 30px;" class="d-block mt-1">
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Contact Email</label>
                                <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', setting('contact_email')) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Contact Phone</label>
                                <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', setting('phone_number')) }}">
                            </div>
                        </div>
                        <!--<div class="col-md-6">-->
                        <!--    <div class="form-group mb-3">-->
                        <!--        <label class="form-label">Background-image</label>-->
                        <!--        <input type="file" name="background-image" class="form-control">-->
                        <!--        @if(setting('background-image'))-->
                        <!--            <div class="mt-2">-->
                        <!--                <small class="text-muted">Current Background Image:</small>-->
                        <!--                <img src="{{ asset('public/storage/' . setting('background-image')) }}" alt="Background Image" style="max-height: 30px;" class="d-block mt-1">-->
                        <!--            </div>-->
                        <!--        @endif-->
                        <!--    </div>-->
                        <!--</div>-->
                        
                        <!--<div class="col-md-6">-->
                        <!--    <div class="form-group mb-3">-->
                        <!--        <label class="form-label">Estimator Cost Background image</label>-->
                        <!--        <input type="file" name="roof-cost" class="form-control">-->
                        <!--        @if(setting('roof-cost'))-->
                        <!--            <div class="mt-2">-->
                        <!--                <small class="text-muted">Current Roof Cost Background Image:</small>-->
                        <!--                <img src="{{ asset('public/storage/' . setting('roof-cost')) }}" alt="Roof Cost" style="max-height: 30px;" class="d-block mt-1">-->
                        <!--            </div>-->
                        <!--        @endif-->
                        <!--    </div>-->
                        <!--</div>-->
                        
                        <!--<div class="col-md-12">-->
                        <!--    <div class="form-group mb-3">-->
                        <!--        <label class="form-label">Footer Text</label>-->
                        <!--        <textarea name="footer_text" class="form-control" rows="2">{{ old('footer_text', setting('footer_text')) }}</textarea>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="2">{{ old('address', setting('address')) }}</textarea>
                            </div>
                        </div>
                        <!--<div class="col-md-12">-->
                        <!--    <div class="form-group mb-3">-->
                        <!--        <label class="form-label">Footer Text(Spanish)</label>-->
                        <!--        <input type="text" name="footer_esp_text" class="form-control" value="{{ old('footer_esp_text', setting('footer_esp_text')) }}">-->
                        <!--    </div>-->
                        <!--</div>-->
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="form-label">Meta Description</label>
                                <textarea name="meta_description" class="form-control" rows="2">{{ old('meta_description', setting('meta_description')) }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Facebook URL</label>
                                <input type="url" name="facebook_url" class="form-control" value="{{ old('facebook_url', setting('facebook_url')) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Twitter URL</label>
                                <input type="url" name="twitter_url" class="form-control" value="{{ old('twitter_url', setting('twitter_url')) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Instagram URL</label>
                                <input type="url" name="instagram_url" class="form-control" value="{{ old('instagram_url', setting('instagram_url')) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">LinkedIn URL</label>
                                <input type="url" name="linkedin_url" class="form-control" value="{{ old('linkedin_url', setting('linkedin_url')) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Pinterest URL</label>
                                <input type="url" name="pinterest_url" class="form-control" value="{{ old('pinterest_url', setting('pinterest_url')) }}">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">YouTube URL</label>
                                <input type="url" name="youtube_url" class="form-control" value="{{ old('youtube_url', setting('youtube_url')) }}">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">TikTok URL</label>
                                <input type="url" name="tiktok_url" class="form-control" value="{{ old('tiktok_url', setting('tiktok_url')) }}">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">WhatsApp Number</label>
                                <input type="text" name="whatsapp_number" class="form-control" value="{{ old('whatsapp_number', setting('whatsapp_number')) }}" placeholder="Include country code (e.g. 525648421678)">
                            </div>
                        </div>
                    </div>

                    <!-- Schema.org Settings Section -->
                    <div class="row mt-5">
                        <div class="col-12">
                            <h4 class="mb-4" style="border-bottom: 2px solid #b6a08a; padding-bottom: 10px;">SEO Schema Settings</h4>
                            
                            <!-- Schema Toggle Switches -->
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="schema_local_business_enabled" id="schema_local_business_enabled" value="1" {{ setting('schema_local_business_enabled', 1) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="schema_local_business_enabled">Enable Local Business Schema</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="schema_service_enabled" id="schema_service_enabled" value="1" {{ setting('schema_service_enabled', 1) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="schema_service_enabled">Enable Service Schema</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Local Business Schema -->
                            <div class="form-group mb-4">
                                <label class="form-label">Local Business Schema (JSON-LD)</label>
                                <textarea name="schema_local_business" class="form-control" rows="8" placeholder="Enter Local Business Schema JSON-LD code">{{ old('schema_local_business', setting('schema_local_business')) }}</textarea>
                                <small class="form-text text-muted">
                                    Schema for your business information (address, phone, hours, etc.)
                                </small>
                            </div>

                            <!-- Service Schema -->
                            <div class="form-group mb-4">
                                <label class="form-label">Service Schema (JSON-LD)</label>
                                <textarea name="schema_service" class="form-control" rows="8" placeholder="Enter Service Schema JSON-LD code">{{ old('schema_service', setting('schema_service')) }}</textarea>
                                <small class="form-text text-muted">
                                    Schema for your Dumpster services
                                </small>
                            </div>

                            <!-- Schema Instructions -->
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle me-2"></i>Schema Markup Instructions</h6>
                                <ul class="mb-0">
                                    <li>These JSON-LD schemas help search engines understand your business better</li>
                                    <li>Local Business Schema appears on all pages</li>
                                    <li>Service Schema appears on service pages</li>
                                    <li>FAQ Schema is automatically generated from your FAQs</li>
                                    <li>Make sure to update placeholders with your actual business information</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-footer mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.dashboard-container{
    margin-left:50px;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    font-weight: 600;
    color: #323232;
    margin-bottom: 0.5rem;
    display: block;
}

.form-control {
    border: 1px solid #e8e5de;
    border-radius: 6px;
    padding: 0.75rem;
    width: 100%;
    transition: border-color 0.3s;
}

.form-control:focus {
    border-color: #b6a08a;
    box-shadow: 0 0 0 0.2rem rgba(182, 160, 138, 0.25);
}

textarea.form-control {
    min-height: 120px;
}

.form-footer {
    display: flex;
    gap: 1rem;
    padding-top: 1rem;
    border-top: 1px solid #e8e5de;
}

.btn-primary {
    background-color: #b6a08a;
    border-color: #b6a08a;
}

.btn-primary:hover {
    background-color: #9c8a75;
    border-color: #9c8a75;
}

.form-check-input:checked {
    background-color: #b6a08a;
    border-color: #b6a08a;
}

.alert-info {
    background-color: #f8f6f2;
    border-color: #b6a08a;
    color: #323232;
}

@media (max-width: 992px) {
    .dashboard-container {
        margin-left: 0;
    }
}
</style>
@endpush