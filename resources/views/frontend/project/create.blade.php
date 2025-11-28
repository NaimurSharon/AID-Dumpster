@extends('frontend.layout.app')

@section('title', 'Browse Projects | Service Billboard')

@section('content')
<!-- Project Creation Container -->
<div class="project-creation-container">
    <!-- Progress Steps -->
    <div class="creation-progress">
        <div class="progress-steps">
            <div class="step active" data-step="1">
                <div class="step-number">1</div>
                <div class="step-label">Project Details</div>
            </div>
            <div class="step" data-step="2">
                <div class="step-number">2</div>
                <div class="step-label">Scope & Budget</div>
            </div>
            <div class="step" data-step="3">
                <div class="step-number">3</div>
                <div class="step-label">Location</div>
            </div>
            <div class="step" data-step="4">
                <div class="step-number">4</div>
                <div class="step-label">Preferences</div>
            </div>
            <div class="step" data-step="5">
                <div class="step-number">5</div>
                <div class="step-label">Review & Post</div>
            </div>
        </div>
        <div class="progress-bar">
            <div class="progress-fill" style="width: 20%;"></div>
        </div>
    </div>

    <!-- Creation Form -->
    <div class="creation-form-container">
        <form id="projectCreationForm" class='d-flex justify-content-center w-100' action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Step 1: Project Details -->
            <div class="form-step active" data-step="1">
                <div class="step-header">
                    <h2>Tell us about your project</h2>
                    <p>Start with a title and description that clearly explains what you need</p>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="projectTitle">Project Title*</label>
                        <input type="text" id="projectTitle" name="title" required placeholder="e.g. Build a responsive website for my business">
                        <small class="form-text">Keep it concise but descriptive</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="projectCategory">Category*</label>
                        <select id="projectCategory" name="category_id" required>
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group" style="grid-column: span 2;">
                        <label for="projectDescription">Project Description*</label>
                        <textarea id="projectDescription" name="description" rows="8" required placeholder="Describe your project in detail. What needs to be done? What are your specific requirements?"></textarea>
                        <small class="form-text">Minimum 100 characters. Be as detailed as possible to get better proposals.</small>
                        <div class="character-count"><span id="descriptionCount">0</span>/5000 characters</div>
                    </div>
                    
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Project Files (Optional)</label>
                        <div class="file-upload-container">
                            <input type="file" id="projectFiles" name="attachments[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.zip">
                            <label for="projectFiles" class="upload-label">
                                <i class="fas fa-cloud-upload-alt"></i> 
                                <span>Upload Files</span>
                                <small>Drag & drop files here or click to browse</small>
                            </label>
                            <div class="file-preview" id="filePreview"></div>
                        </div>
                        <small class="form-text">Max 5 files (10MB each). Supported formats: PDF, DOC, XLS, JPG, PNG, ZIP</small>
                    </div>
                </div>
                
                <div class="step-actions">
                    <button type="button" class="btn-next">Continue <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
            
            <!-- Step 2: Scope & Budget -->
            <div class="form-step" data-step="2">
                <div class="step-header">
                    <h2>Define the scope and budget</h2>
                    <p>Help contractors understand the size and complexity of your project</p>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="projectTimeline">Estimated Timeline*</label>
                        <select id="projectTimeline" name="timeline" required>
                            <option value="">Select timeline</option>
                            <option value="Less than 1 week">Less than 1 week</option>
                            <option value="1 to 2 weeks">1 to 2 weeks</option>
                            <option value="2 to 4 weeks">2 to 4 weeks</option>
                            <option value="1 to 3 months">1 to 3 months</option>
                            <option value="3 to 6 months">3 to 6 months</option>
                            <option value="More than 6 months">More than 6 months</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="projectBudget">Budget (USD)*</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" id="projectBudget" name="budget" min="0" class='dollar-field' step="0.01" placeholder="e.g. 1000.00">
                        </div>
                        <small class="form-text">Leave blank if you're not sure</small>
                    </div>
                    
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Project Type</label>
                        <div class="project-type-options">
                            <div class="type-option">
                                <input type="radio" id="typeOneTime" name="project_type" value="one_time" checked>
                                <label for="typeOneTime">
                                    <i class="fas fa-calendar-day"></i>
                                    <span>One-time Project</span>
                                    <small>A single task or deliverable</small>
                                </label>
                            </div>
                            <div class="type-option">
                                <input type="radio" id="typeOngoing" name="project_type" value="ongoing">
                                <label for="typeOngoing">
                                    <i class="fas fa-sync-alt"></i>
                                    <span>Ongoing Work</span>
                                    <small>Regular or recurring work</small>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Experience Level Needed</label>
                        <div class="experience-options">
                            <div class="exp-option">
                                <input type="radio" id="expEntry" name="experience_level" value="entry" checked>
                                <label for="expEntry">
                                    <span>Entry Level</span>
                                    <small>Basic skills, lower budget</small>
                                </label>
                            </div>
                            <div class="exp-option">
                                <input type="radio" id="expIntermediate" name="experience_level" value="intermediate">
                                <label for="expIntermediate">
                                    <span>Intermediate</span>
                                    <small>Some experience, moderate budget</small>
                                </label>
                            </div>
                            <div class="exp-option">
                                <input type="radio" id="expExpert" name="experience_level" value="expert">
                                <label for="expExpert">
                                    <span>Expert</span>
                                    <small>Highly skilled, higher budget</small>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="step-actions">
                    <button type="button" class="btn-prev"><i class="fas fa-arrow-left"></i> Back</button>
                    <button type="button" class="btn-next">Continue <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
            
            <!-- Step 3: Location -->
            <div class="form-step" data-step="3">
                <div class="step-header">
                    <h2>Project Location</h2>
                    <p>Where will the work take place?</p>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="projectAddress">Street Address*</label>
                        <input type="text" id="projectAddress" name="address" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="projectCity">City*</label>
                        <input type="text" id="projectCity" name="city" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="projectState">State/Province*</label>
                        <input type="text" id="projectState" name="state" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="projectZipCode">Zip/Postal Code*</label>
                        <input type="text" id="projectZipCode" name="zip_code" required>
                    </div>
                    
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Location Type</label>
                        <div class="location-options">
                            <div class="loc-option">
                                <input type="radio" id="locRemote" name="location_type" value="remote" checked>
                                <label for="locRemote">
                                    <i class="fas fa-laptop-house"></i>
                                    <span>Remote</span>
                                    <small>Work can be done from anywhere</small>
                                </label>
                            </div>
                            <div class="loc-option">
                                <input type="radio" id="locOnsite" name="location_type" value="onsite">
                                <label for="locOnsite">
                                    <i class="fas fa-building"></i>
                                    <span>On-site</span>
                                    <small>Work must be done at your location</small>
                                </label>
                            </div>
                            <div class="loc-option">
                                <input type="radio" id="locHybrid" name="location_type" value="hybrid">
                                <label for="locHybrid">
                                    <i class="fas fa-random"></i>
                                    <span>Hybrid</span>
                                    <small>Combination of remote and on-site</small>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="step-actions">
                    <button type="button" class="btn-prev"><i class="fas fa-arrow-left"></i> Back</button>
                    <button type="button" class="btn-next">Continue <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
            
            <!-- Step 4: Preferences -->
            <div class="form-step" data-step="4">
                <div class="step-header">
                    <h2>Communication Preferences</h2>
                    <p>How would you like to be contacted about this project?</p>
                </div>
                
                <div class="form-grid">
                    <div class="form-group" style="grid-column: span 2;">
                        <div class="checkbox-container">
                            <input type="checkbox" id="acceptEmails" name="accept_emails" checked>
                            <label for="acceptEmails">Accept emails about this project</label>
                        </div>
                    </div>
                    
                    <div class="form-group" style="grid-column: span 2;">
                        <div class="checkbox-container">
                            <input type="checkbox" id="acceptPhoneCalls" name="accept_phone_calls">
                            <label for="acceptPhoneCalls">Accept phone calls about this project</label>
                        </div>
                    </div>
                    
                    <!--<div class="form-group" style="grid-column: span 2;">-->
                    <!--    <div class="checkbox-container">-->
                    <!--        <input type="checkbox" id="acceptTextMessages" name="accept_text_messages">-->
                    <!--        <label for="acceptTextMessages">Accept text messages about this project</label>-->
                    <!--    </div>-->
                    <!--</div>-->
                    
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Visibility Settings</label>
                        <div class="visibility-options">
                            <div class="vis-option">
                                <input type="radio" id="visPublic" name="visibility" value="public" checked>
                                <label for="visPublic">
                                    <i class="fas fa-globe"></i>
                                    <span>Public</span>
                                    <small>Visible to all contractors</small>
                                </label>
                            </div>
                            <div class="vis-option">
                                <input type="radio" id="visPrivate" name="visibility" value="private">
                                <label for="visPrivate">
                                    <i class="fas fa-lock"></i>
                                    <span>Private</span>
                                    <small>Only visible to invited contractors</small>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="step-actions">
                    <button type="button" class="btn-prev"><i class="fas fa-arrow-left"></i> Back</button>
                    <button type="button" class="btn-next">Continue <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
            
            <!-- Step 5: Review & Post -->
            <div class="form-step" data-step="5">
                <div class="step-header">
                    <h2>Review Your Project</h2>
                    <p>Make sure everything looks good before posting</p>
                </div>
                
                <div class="review-summary">
                    <div class="review-section">
                        <h3><i class="fas fa-info-circle"></i> Project Details</h3>
                        <div class="review-item">
                            <span class="review-label">Title:</span>
                            <span class="review-value" id="reviewTitle"></span>
                        </div>
                        <div class="review-item">
                            <span class="review-label">Category:</span>
                            <span class="review-value" id="reviewCategory"></span>
                        </div>
                        <div class="review-item">
                            <span class="review-label">Description:</span>
                            <span class="review-value" id="reviewDescription"></span>
                        </div>
                    </div>
                    
                    <div class="review-section">
                        <h3><i class="fas fa-chart-line"></i> Scope & Budget</h3>
                        <div class="review-item">
                            <span class="review-label">Timeline:</span>
                            <span class="review-value" id="reviewTimeline"></span>
                        </div>
                        <div class="review-item">
                            <span class="review-label">Budget:</span>
                            <span class="review-value" id="reviewBudget"></span>
                        </div>
                        <div class="review-item">
                            <span class="review-label">Project Type:</span>
                            <span class="review-value" id="reviewProjectType"></span>
                        </div>
                        <div class="review-item">
                            <span class="review-label">Experience Level:</span>
                            <span class="review-value" id="reviewExperience"></span>
                        </div>
                    </div>
                    
                    <div class="review-section">
                        <h3><i class="fas fa-map-marker-alt"></i> Location</h3>
                        <div class="review-item">
                            <span class="review-label">Address:</span>
                            <span class="review-value" id="reviewAddress"></span>
                        </div>
                        <div class="review-item">
                            <span class="review-label">City:</span>
                            <span class="review-value" id="reviewCity"></span>
                        </div>
                        <div class="review-item">
                            <span class="review-label">State:</span>
                            <span class="review-value" id="reviewState"></span>
                        </div>
                        <div class="review-item">
                            <span class="review-label">Zip Code:</span>
                            <span class="review-value" id="reviewZipCode"></span>
                        </div>
                        <div class="review-item">
                            <span class="review-label">Location Type:</span>
                            <span class="review-value" id="reviewLocationType"></span>
                        </div>
                    </div>
                    
                    <div class="review-section">
                        <h3><i class="fas fa-comments"></i> Preferences</h3>
                        <div class="review-item">
                            <span class="review-label">Accept Emails:</span>
                            <span class="review-value" id="reviewAcceptEmails"></span>
                        </div>
                        <div class="review-item">
                            <span class="review-label">Accept Phone Calls:</span>
                            <span class="review-value" id="reviewAcceptPhoneCalls"></span>
                        </div>
                        <div class="review-item">
                            <span class="review-label">Accept Text Messages:</span>
                            <span class="review-value" id="reviewAcceptTextMessages"></span>
                        </div>
                        <div class="review-item">
                            <span class="review-label">Visibility:</span>
                            <span class="review-value" id="reviewVisibility"></span>
                        </div>
                    </div>
                </div>
                
                <div class="step-actions">
                    <button type="button" class="btn-prev"><i class="fas fa-arrow-left"></i> Back</button>
                    <button type="submit" class="btn-submit">Post Project</button>
                </div>
            </div>
        </form>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    /* Color Variables */
    :root {
        --primary: #14a800;
        --primary-light: #e8f5e9;
        --primary-dark: #0d7e00;
        --secondary: #2d5f8b;
        --dark: #222;
        --gray: #6c757d;
        --light-gray: #f8f9fa;
        --white: #fff;
        --success: #28a745;
        --warning: #ffc107;
        --danger: #dc3545;
    }
    
    /* Base Styles */
    .project-creation-container {
        padding: 40px 20px;
        font-family: 'Nunito Sans', sans-serif;
    }
    
    /* Progress Steps */
    .creation-progress {
        margin-bottom: 50px;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .progress-steps {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin-bottom: 15px;
    }
    
    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 2;
        flex: 1;
    }
    
    .step-number {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: var(--light-gray);
        color: var(--gray);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        margin-bottom: 8px;
        border: 2px solid var(--light-gray);
        transition: all 0.3s ease;
    }
    
    .step-label {
        color: var(--gray);
        font-size: 0.9rem;
        text-align: center;
    }
    
    .step.active .step-number {
        background-color: var(--primary);
        color: var(--white);
        border-color: var(--primary);
    }
    
    .step.active .step-label {
        color: var(--primary);
        font-weight: 600;
    }
    
    .progress-bar {
        height: 4px;
        background-color: var(--light-gray);
        position: relative;
        z-index: 1;
        margin: 0 20px;
    }
    
    .progress-fill {
        height: 100%;
        background-color: var(--primary);
        transition: width 0.5s ease;
    }
    
    /* Form Styles */
    .creation-form-container {
        background-color: var(--white);
        border-radius: 10px;
        box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
        padding: 40px;
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        min-height: 600px;
        overflow: hidden;
    }
    
    .step-header {
        margin-bottom: 30px;
        text-align: center;
    }
    
    .step-header h2 {
        font-size: 1.8rem;
        color: var(--primary);
        margin-bottom: 10px;
    }
    
    .step-header p {
        color: var(--gray);
        font-size: 1rem;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: var(--dark);
    }
    
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(20, 168, 0, 0.2);
        outline: none;
    }
    
    .form-text {
        font-size: 0.85rem;
        color: var(--gray);
        display: block;
        margin-top: 5px;
    }
    
    .character-count {
        font-size: 0.85rem;
        color: var(--gray);
        text-align: right;
        margin-top: 5px;
    }
    
    /* File Upload */
    .file-upload-container {
        border: 2px dashed #ddd;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
    }
    
    .file-upload-container:hover {
        border-color: var(--primary);
    }
    
    .file-upload-container input[type="file"] {
        display: none;
    }
    
    .upload-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: pointer;
        color: var(--gray);
    }
    
    .upload-label i {
        font-size: 2.5rem;
        color: var(--primary);
        margin-bottom: 10px;
    }
    
    .upload-label span {
        font-weight: 600;
        margin-bottom: 5px;
        color: var(--dark);
    }
    
    .upload-label small {
        font-size: 0.85rem;
    }
    
    .file-preview {
        margin-top: 15px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .file-preview-item {
        background-color: var(--light-gray);
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
    }
    
    .dollar-field{
         padding:10px 15px!important;
         width:80%!important;
    }
    
    .file-preview-item i {
        margin-right: 8px;
        color: var(--gray);
    }
    
    /* Radio and Checkbox Options */
    .project-type-options,
    .experience-options,
    .location-options,
    .visibility-options {
        display: grid;
        gap: 15px;
        margin-top: 10px;
    }
    
    .project-type-options {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .experience-options {
        grid-template-columns: repeat(3, 1fr);
    }
    
    .location-options,
    .visibility-options {
        grid-template-columns: repeat(3, 1fr);
    }
    
    .type-option,
    .exp-option,
    .loc-option,
    .vis-option {
        position: relative;
    }
    
    .type-option input,
    .exp-option input,
    .loc-option input,
    .vis-option input {
        position: absolute;
        opacity: 0;
    }
    
    .type-option label,
    .exp-option label,
    .loc-option label,
    .vis-option label {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        height: 100%;
    }
    
    .type-option label i,
    .loc-option label i,
    .vis-option label i {
        font-size: 1.5rem;
        color: var(--gray);
        margin-bottom: 10px;
    }
    
    .type-option label span,
    .exp-option label span,
    .loc-option label span,
    .vis-option label span {
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .type-option label small,
    .exp-option label small,
    .loc-option label small,
    .vis-option label small {
        font-size: 0.85rem;
        color: var(--gray);
    }
    
    .type-option input:checked + label,
    .exp-option input:checked + label,
    .loc-option input:checked + label,
    .vis-option input:checked + label {
        border-color: var(--primary);
        background-color: rgba(20, 168, 0, 0.05);
    }
    
    .type-option input:checked + label i,
    .loc-option input:checked + label i,
    .vis-option input:checked + label i {
        color: var(--primary);
    }
    
    /* Checkbox */
    .checkbox-container {
        display: flex;
        align-items: center;
    }
    
    .checkbox-container input {
        width: auto;
        margin-right: 10px;
    }
    
    .checkbox-container label {
        font-weight: normal;
        margin-bottom: 0;
    }
    
    /* Input Group */
    .input-group {
        display: flex;
        align-items: center;
    }
    
    .input-group-text {
        padding: 0 12px;
        background-color: var(--light-gray);
        border: 1px solid #ddd;
        border-right: none;
        border-radius: 6px 0 0 6px;
        height: 46px;
        display: flex;
        align-items: center;
    }
    
    .input-group input {
        border-radius: 0 6px 6px 0 !important;
    }
    
    /* Review Summary */
    .review-summary {
        background-color: var(--light-gray);
        border-radius: 8px;
        padding: 20px;
    }
    
    .review-section {
        margin-bottom: 25px;
    }
    
    .review-section h3 {
        font-size: 1.2rem;
        color: var(--primary);
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }
    
    .review-section h3 i {
        margin-right: 10px;
    }
    
    .review-item {
        display: flex;
        margin-bottom: 10px;
    }
    
    .review-label {
        font-weight: 600;
        min-width: 150px;
        color: var(--gray);
    }
    
    .review-value {
        flex: 1;
    }
    
    /* Step Actions */
    .step-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 30px;
    }
    
    .btn-prev, .btn-next, .btn-submit {
        padding: 12px 25px;
        border-radius: 30px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        font-size: 1rem;
    }
    
    .btn-prev {
        background-color: transparent;
        color: var(--primary);
        border: 1px solid var(--primary);
    }
    
    .btn-prev:hover {
        background-color: var(--primary-light);
    }
    
    .btn-next, .btn-submit {
        background-color: var(--primary);
        color: var(--white);
    }
    
    .btn-next:hover, .btn-submit:hover {
        background-color: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(20, 168, 0, 0.3);
    }
    
    /* Form Steps */
    .form-step {
        display: none;
        opacity: 0;
        transform: translateX(20px);
        transition: opacity 0.3s ease, transform 0.3s ease;
        width: 100%;
    }
    
    .form-step.active {
        display: block;
        opacity: 1;
        transform: translateX(0);
        position: relative;
    }
    
    /* Responsive Styles */
    /* Mobile Responsive Fixes */
@media (max-width: 767px) {
    .dollar-field{
         width:100%;
    }
    .project-creation-container {
        padding: 20px 10px;
    }
    
    .creation-form-container {
        padding: 20px;
    }
    
    .progress-steps {
        flex-wrap: nowrap;
        overflow-x: auto;
        padding-bottom: 15px;
        -webkit-overflow-scrolling: touch;
    }
    
    .step {
        flex: 0 0 auto;
        min-width: 80px;
        margin-right: 10px;
    }
    
    .step-label {
        font-size: 0.75rem;
        white-space: nowrap;
    }
    
    .step-header h2 {
        font-size: 1.4rem;
        margin-bottom: 5px;
    }
    
    .step-header p {
        font-size: 0.9rem;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .form-group[style*="grid-column: span 2"] {
        grid-column: span 1 !important;
    }
    
    .project-type-options,
    .experience-options,
    .location-options,
    .visibility-options {
        grid-template-columns: 1fr;
    }
    
    .type-option label,
    .exp-option label,
    .loc-option label,
    .vis-option label {
        padding: 15px;
    }
    
    .review-summary {
        padding: 15px;
    }
    
    .review-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .review-label {
        min-width: auto;
        margin-bottom: 5px;
    }
    
    .step-actions {
        flex-direction: column-reverse;
        gap: 10px;
    }
    
    .btn-prev,
    .btn-next,
    .btn-submit {
        width: 100%;
        text-align: center;
    }
    
    .file-upload-container {
        padding: 15px;
    }
    
    .upload-label i {
        font-size: 2rem;
    }
    
    .upload-label span {
        font-size: 0.9rem;
    }
    
    .upload-label small {
        font-size: 0.75rem;
    }
}

@media (max-width: 480px) {
    .step-number {
        width: 30px;
        height: 30px;
        font-size: 0.9rem;
    }
    
    .step-header h2 {
        font-size: 1.3rem;
    }
    
    .form-group input,
    .form-group select,
    .form-group textarea {
        padding: 10px 12px;
        font-size: 0.9rem;
    }
    
    .input-group-text {
        height: 42px;
        padding: 0 10px;
    }
    
    .review-section h3 {
        font-size: 1.1rem;
    }
    
    .review-item {
        font-size: 0.9rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form Steps Navigation
    const steps = document.querySelectorAll('.form-step');
    const progressSteps = document.querySelectorAll('.step');
    const progressFill = document.querySelector('.progress-fill');
    const nextButtons = document.querySelectorAll('.btn-next');
    const prevButtons = document.querySelectorAll('.btn-prev');
    const form = document.getElementById('projectCreationForm');
    
    let currentStep = 1;
    const totalSteps = 5;
    
    // Initialize first step
    showStep(currentStep);
    
    // Next button click handler
    nextButtons.forEach(button => {
        button.addEventListener('click', function() {
            if (validateStep(currentStep)) {
                currentStep++;
                updateProgress();
                showStep(currentStep);
                
                // Update review section if we're on the last step
                if (currentStep === 5) {
                    updateReviewSection();
                }
            }
        });
    });
    
    // Previous button click handler
    prevButtons.forEach(button => {
        button.addEventListener('click', function() {
            currentStep--;
            updateProgress();
            showStep(currentStep);
        });
    });
    
    // Show specific step
    function showStep(step) {
        // Get current and next steps
        const currentActive = document.querySelector('.form-step.active');
        const nextStep = document.querySelector(`.form-step[data-step="${step}"]`);
        
        if (currentActive) {
            // Fade out current step
            currentActive.style.opacity = '0';
            currentActive.style.transform = 'translateX(-20px)';
            
            setTimeout(() => {
                currentActive.classList.remove('active');
                
                // Show next step after a short delay
                nextStep.classList.add('active');
                nextStep.style.opacity = '0';
                nextStep.style.transform = 'translateX(20px)';
                
                // Force reflow to enable transition
                void nextStep.offsetWidth;
                
                nextStep.style.opacity = '1';
                nextStep.style.transform = 'translateX(0)';
                
                // Scroll to top of form
                document.querySelector('.creation-form-container').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 200);
        } else {
            // Initial state
            nextStep.classList.add('active');
            nextStep.style.opacity = '1';
            nextStep.style.transform = 'translateX(0)';
        }
    }
    
    // Update progress bar
    function updateProgress() {
        const progressPercentage = ((currentStep - 1) / (totalSteps - 1)) * 100;
        progressFill.style.width = `${progressPercentage}%`;
        
        // Update step indicators
        progressSteps.forEach((step, index) => {
            if (index + 1 <= currentStep) {
                step.classList.add('active');
            } else {
                step.classList.remove('active');
            }
        });
    }
    
    // Validate current step before proceeding
    function validateStep(step) {
        let isValid = true;
        const currentStepElement = document.querySelector(`.form-step[data-step="${step}"]`);
        const inputs = currentStepElement.querySelectorAll('input[required], select[required], textarea[required]');
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.classList.add('error');
                isValid = false;
                
                // Add error styling
                input.style.borderColor = 'var(--danger)';
                input.style.boxShadow = '0 0 0 3px rgba(220, 53, 69, 0.2)';
                
                // Add error message
                if (!input.nextElementSibling || !input.nextElementSibling.classList.contains('error-message')) {
                    const errorMessage = document.createElement('small');
                    errorMessage.classList.add('error-message');
                    errorMessage.style.color = 'var(--danger)';
                    errorMessage.style.display = 'block';
                    errorMessage.textContent = 'This field is required';
                    input.insertAdjacentElement('afterend', errorMessage);
                }
            } else {
                input.classList.remove('error');
                input.style.borderColor = '';
                input.style.boxShadow = '';
                
                // Remove error message if exists
                if (input.nextElementSibling && input.nextElementSibling.classList.contains('error-message')) {
                    input.nextElementSibling.remove();
                }
            }
        });
        
        // Special validation for description length
        if (step === 1) {
            const description = document.getElementById('projectDescription');
            if (description.value.length < 100) {
                description.classList.add('error');
                description.style.borderColor = 'var(--danger)';
                description.style.boxShadow = '0 0 0 3px rgba(220, 53, 69, 0.2)';
                
                if (!description.nextElementSibling || !description.nextElementSibling.classList.contains('error-message')) {
                    const errorMessage = document.createElement('small');
                    errorMessage.classList.add('error-message');
                    errorMessage.style.color = 'var(--danger)';
                    errorMessage.style.display = 'block';
                    errorMessage.textContent = 'Description must be at least 100 characters';
                    description.insertAdjacentElement('afterend', errorMessage);
                }
                
                isValid = false;
            }
        }
        
        return isValid;
    }
    
    // Update character count for description
    const descriptionInput = document.getElementById('projectDescription');
    const descriptionCount = document.getElementById('descriptionCount');
    
    if (descriptionInput && descriptionCount) {
        descriptionInput.addEventListener('input', function() {
            descriptionCount.textContent = this.value.length;
        });
    }
    
    // File upload preview
    const fileInput = document.getElementById('projectFiles');
    const filePreview = document.getElementById('filePreview');
    
    if (fileInput && filePreview) {
        fileInput.addEventListener('change', function() {
            filePreview.innerHTML = '';
            
            if (this.files.length > 5) {
                alert('You can upload a maximum of 5 files');
                this.value = '';
                return;
            }
            
            Array.from(this.files).forEach(file => {
                if (file.size > 10 * 1024 * 1024) {
                    alert(`File ${file.name} is too large (max 10MB)`);
                    return;
                }
                
                const fileItem = document.createElement('div');
                fileItem.classList.add('file-preview-item');
                
                // Get file icon based on type
                let icon = 'fa-file';
                if (file.type.includes('image')) icon = 'fa-file-image';
                else if (file.type.includes('pdf')) icon = 'fa-file-pdf';
                else if (file.type.includes('word')) icon = 'fa-file-word';
                else if (file.type.includes('excel')) icon = 'fa-file-excel';
                else if (file.type.includes('zip')) icon = 'fa-file-archive';
                
                fileItem.innerHTML = `
                    <i class="fas ${icon}"></i>
                    <span>${file.name}</span>
                `;
                
                filePreview.appendChild(fileItem);
            });
        });
    }
    
    // Update review section with form values
    function updateReviewSection() {
        // Project Details
        document.getElementById('reviewTitle').textContent = document.getElementById('projectTitle').value;
        
        const categorySelect = document.getElementById('projectCategory');
        document.getElementById('reviewCategory').textContent = categorySelect.options[categorySelect.selectedIndex].text;
        
        document.getElementById('reviewDescription').textContent = document.getElementById('projectDescription').value;
        
        // Scope & Budget
        const timelineSelect = document.getElementById('projectTimeline');
        document.getElementById('reviewTimeline').textContent = timelineSelect.options[timelineSelect.selectedIndex].text;
        
        const budget = document.getElementById('projectBudget').value;
        document.getElementById('reviewBudget').textContent = budget ? `$${parseFloat(budget).toFixed(2)}` : 'Not specified';
        
        document.getElementById('reviewProjectType').textContent = 
            document.querySelector('input[name="project_type"]:checked').nextElementSibling.querySelector('span').textContent;
        
        document.getElementById('reviewExperience').textContent = 
            document.querySelector('input[name="experience_level"]:checked').nextElementSibling.querySelector('span').textContent;
        
        // Location
        document.getElementById('reviewAddress').textContent = document.getElementById('projectAddress').value;
        document.getElementById('reviewCity').textContent = document.getElementById('projectCity').value;
        document.getElementById('reviewState').textContent = document.getElementById('projectState').value;
        document.getElementById('reviewZipCode').textContent = document.getElementById('projectZipCode').value;
        
        document.getElementById('reviewLocationType').textContent = 
            document.querySelector('input[name="location_type"]:checked').nextElementSibling.querySelector('span').textContent;
        
        // Preferences
        document.getElementById('reviewAcceptEmails').textContent = 
            document.getElementById('acceptEmails').checked ? 'Yes' : 'No';
        
        document.getElementById('reviewAcceptPhoneCalls').textContent = 
            document.getElementById('acceptPhoneCalls').checked ? 'Yes' : 'No';
        
        document.getElementById('reviewAcceptTextMessages').textContent = 
            document.getElementById('acceptTextMessages').checked ? 'Yes' : 'No';
        
        document.getElementById('reviewVisibility').textContent = 
            document.querySelector('input[name="visibility"]:checked').nextElementSibling.querySelector('span').textContent;
    }
    
    // Form submission handler
    if (form) {
        form.addEventListener('submit', function(e) {
            // Validate all steps before submitting
            let isValid = true;
            for (let i = 1; i <= 4; i++) {
                if (!validateStep(i)) {
                    isValid = false;
                    break;
                }
            }
            
            if (!isValid) {
                e.preventDefault();
                // Find the first invalid step and show it
                for (let i = 1; i <= 4; i++) {
                    const stepElement = document.querySelector(`.form-step[data-step="${i}"]`);
                    const inputs = stepElement.querySelectorAll('input[required], select[required], textarea[required]');
                    
                    for (const input of inputs) {
                        if (!input.value.trim()) {
                            currentStep = i;
                            updateProgress();
                            showStep(currentStep);
                            input.focus();
                            return;
                        }
                    }
                }
            }
        });
    }
});
</script>
@endsection