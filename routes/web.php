<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\CKEditorController;
use App\Http\Controllers\ConciergeRequestController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EstimatorLeadController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GallerySettingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\HomepageServiceController;
use App\Http\Controllers\NavigationController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ServiceAreaController;
use App\Http\Controllers\UserController;

use Illuminate\Support\Facades\Route;

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified','admin'])->group(function () {
    
    // dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Navigation Routes
    Route::get('/navigation', [NavigationController::class, 'index'])->name('navigation.index');
    Route::post('/navigation/items', [NavigationController::class, 'storeItem'])->name('navigation.items.store');
    Route::put('/navigation/items/{item}', [NavigationController::class, 'updateItem'])->name('navigation.items.update');
    Route::put('/navigation/settings', [NavigationController::class, 'updateSettings'])->name('navigation.settings.update');
    Route::post('/navigation/items/{id}/toggle', [NavigationController::class, 'toggleActive'])->name('navigation.items.toggle');
    Route::put('/navigation/items/{id}', [NavigationController::class, 'updateItem'])->name('navigation.items.update');
    Route::delete('/navigation/items/{id}', [NavigationController::class, 'destroyItem'])->name('navigation.items.destroy');
    // Footer Routes
    Route::get('/footer', [FooterController::class, 'index'])->name('footer.index');
    
    // Section routes
    Route::post('/footer/sections', [FooterController::class, 'storeSection'])->name('footer.sections.store');
    Route::put('/footer/sections/{section}', [FooterController::class, 'updateSection'])->name('footer.sections.update');
    Route::delete('/footer/sections/{section}', [FooterController::class, 'destroySection'])->name('footer.sections.destroy');
    Route::post('/footer/sections/{section}/toggle', [FooterController::class, 'toggleSectionActive'])->name('footer.sections.toggle');
    
    // Homepage Services Routes
    Route::prefix('homepage-services')->name('homepage-services.')->group(function () {
        Route::get('/', [HomepageServiceController::class, 'index'])->name('index');
        Route::post('/', [HomepageServiceController::class, 'store'])->name('store');
        Route::put('/{homepageService}', [HomepageServiceController::class, 'update'])->name('update');
        Route::delete('/{homepageService}', [HomepageServiceController::class, 'destroy'])->name('destroy');
    });
    
    // Link routes
    Route::post('/footer/links', [FooterController::class, 'storeLink'])->name('footer.links.store');
    Route::put('/footer/links/{link}', [FooterController::class, 'updateLink'])->name('footer.links.update');
    Route::delete('/footer/links/{link}', [FooterController::class, 'destroyLink'])->name('footer.links.destroy');
    Route::post('/footer/links/{link}/toggle', [FooterController::class, 'toggleLinkActive'])->name('footer.links.toggle');
    
    // Settings and additional routes
    Route::put('/footer/settings', [FooterController::class, 'updateSettings'])->name('footer.settings.update');
    Route::get('/footer/sections/{section}/links', [FooterController::class, 'getSectionLinks'])->name('footer.sections.links');
        
// Services
    Route::get('/services', [ServiceController::class, 'adminIndex'])->name('services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('/services/store/', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
    Route::patch('/services/{service}/toggle-status', [ServiceController::class, 'toggleStatus'])->name('services.toggle-status');
    Route::patch('/services/{service}/toggle-featured', [ServiceController::class, 'toggleFeatured'])->name('services.toggle-featured');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
    
    // Projects
    Route::get('/projects', [ProjectController::class, 'adminIndex'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::patch('/projects/{project}/toggle-featured', [ProjectController::class, 'toggleFeatured'])->name('projects.toggle-featured');
    
    // Service Areas
    Route::get('/service-areas', [ServiceAreaController::class, 'adminIndex'])->name('service-areas.index');
    Route::get('/service-areas/create', [ServiceAreaController::class, 'create'])->name('service-areas.create');
    Route::post('/service-areas', [ServiceAreaController::class, 'store'])->name('service-areas.store');
    Route::get('/service-areas/{serviceArea}/edit', [ServiceAreaController::class, 'edit'])->name('service-areas.edit');
    Route::put('/service-areas/{serviceArea}', [ServiceAreaController::class, 'update'])->name('service-areas.update');
    Route::delete('/service-areas/{serviceArea}', [ServiceAreaController::class, 'destroy'])->name('service-areas.destroy');
    Route::patch('/{serviceArea}/toggle-status', [ServiceAreaController::class, 'toggleStatus'])->name('service-areas.toggle-status');
    
    // estimator leads 
    Route::resource('estimator-leads', EstimatorLeadController::class)->except(['create', 'edit']);
    Route::get('estimator-leads', [EstimatorLeadController::class, 'index'])->name('estimator-leads.index');
    Route::get('estimator-leads/{estimatorLead}', [EstimatorLeadController::class, 'show'])->name('estimator-leads.show');
    Route::put('estimator-leads/{estimatorLead}', [EstimatorLeadController::class, 'update'])->name('estimator-leads.update');
    Route::post('/estimator-leads', [EstimatorLeadController::class, 'store'])->name('estimator-leads.store');
    Route::delete('estimator-leads/{estimatorLead}', [EstimatorLeadController::class, 'destroy'])->name('estimator-leads.destroy');
    
    Route::get('/concierge/all', [ConciergeRequestController::class, 'index'])->name('concierge.index');
    Route::delete('concierge/destroy/{id}', [ConciergeRequestController::class, 'destroy'])->name('concierge.destroy');
    
    // COntact 
    Route::get('/contact-leads', [ContactController::class, 'adminIndex'])->name('contact-leads.index');
    Route::get('/contact-leads/{contactLead}', [ContactController::class, 'show'])->name('contact-leads.show');
    Route::put('/contact-leads/{contactLead}/status', [ContactController::class, 'updateStatus'])->name('contact-leads.update-status');
    Route::put('/contact-leads/{contactLead}/update', [ContactController::class, 'update'])->name('contact-leads.update');
    Route::delete('/contact-leads/{contactLead}', [ContactController::class, 'destroy'])->name('contact-leads.destroy');
    
    // BLOG routes
    Route::resource('blogs_post', BlogController::class);
    Route::get('/blogs/all', [BlogController::class, 'index'])->name('blogs.index');
    Route::get('/blogs/create', [BlogController::class, 'create'])->name('blogs.create');
    Route::get('/blogs/{id}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
    Route::post('/blog/store', [BlogController::class, 'store'])->name('blogs.store');
    Route::post('/blog/{id}/update', [BlogController::class, 'update'])->name('blogs.update');
    Route::get('/blogs/{id}', [BlogController::class, 'show'])->name('blogs.show');
    Route::delete('/blogs/destroy/{id}', [BlogController::class, 'destroy'])->name('blogs.destroy');
    
    // Testimonials 
    Route::get('/testimonials', [TestimonialController::class, 'adminIndex'])->name('testimonials.index');
    Route::get('/testimonials/create', [TestimonialController::class, 'create'])->name('testimonials.create');
    Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
    Route::get('/testimonials/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('testimonials.edit');
    Route::put('/testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
    Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');
    Route::post('/testimonials/{testimonial}/toggle-featured', [TestimonialController::class, 'toggleFeatured'])->name('testimonials.toggle-featured');
    Route::post('/testimonials/{testimonial}/toggle-approval', [TestimonialController::class, 'toggleApproval'])->name('testimonials.toggle-approval');
    
    

    Route::get('/author/all', [AuthorController::class, 'index'])->name('author.index');
    // Route::get('/author/create', [AuthorController::class, 'create'])->name('author.create');
    // Route::get('/author/{id}/edit', [AuthorController::class, 'edit'])->name('author.edit');
    Route::post('/author/store', [AuthorController::class, 'store'])->name('author.store');
    Route::put('/author/{id}', [AuthorController::class, 'update'])->name('author.update');
    // Route::get('/author/{id}', [AuthorController::class, 'show'])->name('author.show');
    Route::delete('/author/destroy/{id}', [AuthorController::class, 'destroy'])->name('author.destroy');
    
    
    // Blog Categories 
    Route::get('/blogs-categories', [BlogCategoryController::class, 'index'])->name('blog-categories.index');
    Route::post('/blogs-categories/store', [BlogCategoryController::class, 'store'])->name('blog-categories.store');
        Route::resource('blog-categories', \App\Http\Controllers\BlogCategoryController::class)
        ->except(['show'])
        ->names([
            'update' => 'admin.blog-categories.update', 
        ]);
    Route::post('/blogs-categories/destroy', [BlogCategoryController::class, 'destroy'])->name('blog-categories.destroy');

    Route::delete('/blogs-categories/destroy/{id}', [BlogCategoryController::class, 'destroy'])->name('blog-categories.destroy');
    
    // FAQ 
    Route::get('/faqs/all', [FaqController::class, 'adminView'])->name('faqs.all');
    Route::put('/faqs/update/{id}', [FaqController::class, 'update'])->name('faqs.update');
    Route::post('/faqs/store', [FaqController::class, 'store'])->name('faqs.store');
    Route::delete('/faqs/destroy/{id}', [FaqController::class, 'destroy'])->name('faqs.destroy');
    
    // Gallery Items
    Route::get('/gallery', [GalleryController::class, 'adminIndex'])->name('gallery.index');
    Route::get('/gallery/create', [GalleryController::class, 'create'])->name('gallery.create');
    Route::post('/gallery/store', [GalleryController::class, 'store'])->name('gallery.store');
    Route::get('/gallery/{galleryItem}/edit', [GalleryController::class, 'edit'])->name('gallery.edit');
    Route::put('/gallery/{galleryItem}', [GalleryController::class, 'update'])->name('gallery.update');
    Route::delete('/gallery/{galleryItem}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
    
    // Gallery Settings
    // Route::get('/gallery-settings', [GallerySettingController::class, 'edit'])->name('gallery.settings.edit');
    
    
    
    // Pages routes
    Route::get('/page', [PageController::class, 'index'])->name('page.index');
    Route::get('/page/create', [PageController::class, 'create'])->name('page.create');
    Route::post('/page/store', [PageController::class, 'store'])->name('page.store');
    Route::get('/page/{id}/edit', [PageController::class, 'edit'])->name('page.edit');
     Route::get('/home-page', [HomeController::class, 'edit'])->name('home-page.edit');
    Route::put('/home-page', [HomeController::class, 'update'])->name('home-page.update');
    Route::get('/gallery-page', [GallerySettingController::class, 'edit'])->name('gallery.edit');
    Route::put('/gallery-settings/{gallerySetting}', [GallerySettingController::class, 'update'])->name('gallery.settings.update');
    
    
    // Index Views Routes
    Route::get('/gallery-items', [HomePageController::class, 'indexGalleryItems'])->name('gallery-items.index');
    Route::get('/partners', [HomePageController::class, 'indexPartners'])->name('partners.index');
    Route::get('/areas', [HomePageController::class, 'indexAreas'])->name('areas.index');
    Route::get('/how-we-work', [HomePageController::class, 'indexHowWeWork'])->name('how-we-work.index');
    Route::get('/faqs', [HomePageController::class, 'indexFaqs'])->name('faqs.index');

    // Main home page edit
    Route::get('/edit', [HomePageController::class, 'edit'])->name('edit');
    Route::put('/update', [HomePageController::class, 'update'])->name('update');
    
    // Edit Pages Routes
    Route::get('/gallery-items/{galleryItem}/edit', [HomePageController::class, 'editGalleryItem'])->name('gallery-items.edit');
    Route::get('/partners/{partner}/edit', [HomePageController::class, 'editPartner'])->name('partners.edit');
    Route::get('/areas/{area}/edit', [HomePageController::class, 'editArea'])->name('areas.edit');
    Route::get('/how-we-work/{howWeWork}/edit', [HomePageController::class, 'editHowWeWork'])->name('how-we-work.edit');
    Route::get('/faqs/{faq}/edit', [HomePageController::class, 'editFaq'])->name('faqs.edit');
    
    // Store Routes
    Route::post('/gallery-items', [HomePageController::class, 'storeGalleryItem'])->name('gallery-items.store');
    Route::post('/partners', [HomePageController::class, 'storePartner'])->name('partners.store');
    Route::post('/areas', [HomePageController::class, 'storeArea'])->name('areas.store');
    Route::post('/how-we-work', [HomePageController::class, 'storeHowWeWork'])->name('how-we-work.store');
    Route::post('/faqs', [HomePageController::class, 'storeFaq'])->name('faqs.store');
    
    // Update Routes
    Route::put('/gallery-items/{galleryItem}', [HomePageController::class, 'updateGalleryItem'])->name('gallery-items.update');
    Route::put('/partners/{partner}', [HomePageController::class, 'updatePartner'])->name('partners.update');
    Route::put('/areas/{area}', [HomePageController::class, 'updateArea'])->name('areas.update');
    Route::put('/how-we-work/{howWeWork}', [HomePageController::class, 'updateHowWeWork'])->name('how-we-work.update');
    Route::put('/faqs/{faq}', [HomePageController::class, 'updateFaq'])->name('faqs.update');
    
    // Delete Routes
    Route::delete('/gallery-items/{galleryItem}', [HomePageController::class, 'destroyGalleryItem'])->name('gallery-items.destroy');
    Route::delete('/partners/{partner}', [HomePageController::class, 'destroyPartner'])->name('partners.destroy');
    Route::delete('/areas/{area}', [HomePageController::class, 'destroyArea'])->name('areas.destroy');
    Route::delete('/how-we-work/{howWeWork}', [HomePageController::class, 'destroyHowWeWork'])->name('how-we-work.destroy');
    Route::delete('/faqs/{faq}', [HomePageController::class, 'destroyFaq'])->name('faqs.destroy');

    

    
    Route::put('/about', [AboutController::class, 'update'])->name('about.update');
    Route::get('/about/edit', [AboutController::class, 'edit'])->name('about.edit');
    Route::get('/page/edit/service', [PageController::class, 'serviceEditEn'])->name('page.serviceEditEn');
    Route::put('/page/{id}/service', [PageController::class, 'serviceUpdateEn'])->name('page.serviceUpdateEn');
    Route::get('/page/{id}/edit/blog', [PageController::class, 'blogEditEn'])->name('page.blogEditEn');
    Route::put('/page/{id}/blog', [PageController::class, 'blogUpdateEn'])->name('page.blogUpdateEn');
    Route::put('/page/{id}', [PageController::class, 'update'])->name('page.update');
    Route::delete('/page/{id}', [PageController::class, 'destroy'])->name('page.destroy');

    // Profile
    Route::prefix('profile')->group(function () {
        Route::get('/all', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    });
    
    // settings 
    Route::get('/settings/all', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/update', [SettingsController::class, 'update'])->name('settings.update');
    
});

Route::get('/old', [HomeController::class, 'indexed'])->name('oldHome');
Route::get('/', [HomeController::class, 'index'])->name('home');

// Service 
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

// projects 
Route::get('/roofing-projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');

// Contact page 
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.store');

// estimator leads
// Cost Estimator Routes
Route::get('/cost-estimator', [EstimatorLeadController::class, 'frontIndex'])->name('cost-estimator');
Route::post('/estimator-leads', [EstimatorLeadController::class, 'store'])->name('estimator-leads.store');

// Frontend Testimonial Routes
Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
Route::get('/testimonials/{id}', [TestimonialController::class, 'show'])->name('testimonials.show');

// service areas
Route::get('/service-areas', [ServiceAreaController::class, 'index'])->name('service-areas.index');
Route::get('/service-areas/{slug}', [ServiceAreaController::class, 'show'])->name('service-areas.show');

// Gallery 
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');

// ENGLISH
Route::view('/privacy-policy', 'frontend.partials.privacy-policy')->name('privacy.policy');
Route::view('/cookie-policy', 'frontend.partials.coockies-policy')->name('cookie.policy');
Route::view('/terms-and-conditions', 'frontend.partials.terms')->name('terms.conditions');
Route::view('/about-us', 'frontend.partials.about-us')->name('about.us');

// // Pages 
Route::get('pages/{slug}', [PageController::class, 'show'])->name('page.show');


Route::get('/concierge', [ConciergeRequestController::class, 'show'])->name('concierge.show');
Route::post('/concierge/store', [ConciergeRequestController::class, 'store'])->name('concierge.store');
// bookings 
// Route::get('/bookings', [ServiceController::class, 'all'])->name('bookings.index');


// Add these routes to your existing web.php
Route::get('/blogs', [BlogController::class, 'all'])->name('blog.index');
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');

Route::post('/ckeditor/upload', [CKEditorController::class, 'upload'])->name('ckeditor.upload');


Route::get('/debug-the-site', [FrontController::class, 'debugTheSite']);
    
Route::get('/configure-the-site', [FrontController::class, 'configureSite']);



// membership 
Route::post('/apply/membership', [MembershipController::class, 'store'])->name('membership.apply');
Route::post('/apply/provider', [ProviderController::class, 'store'])->name('provider.apply');




// Route::get('/dashboard', [AdminController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');




require __DIR__.'/auth.php';
    