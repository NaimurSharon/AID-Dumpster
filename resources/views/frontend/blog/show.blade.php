@extends('layouts.frontend')

@section('title', $post->meta_title ?? $post->title)
@section('description', $post->meta_description ?? strip_tags(Str::limit($post->excerpt, 160)))

@section('content')
<!-- Hero Header -->
<section class="luxury-hero" style="background: linear-gradient(rgba(26, 54, 93, 0.85), rgba(26, 54, 93, 0.85)), url('{{ asset($post->featured_image) }}') no-repeat center center; background-size: cover; background-attachment: fixed;">
    <div class="container">
        <div class="hero-content">
            <nav class="breadcrumb-nav">
                <ol class="breadcrumb-list">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('blog.index') }}">Blog</a></li>
                    <li>{{ $post->category->name }}</li>
                </ol>
            </nav>
            <h1 class="hero-title">{{ $post->title }}</h1>
            <div class="post-meta">
                <span class="meta-item"><i class="far fa-calendar"></i> {{ $post->published_at->format('F j, Y') }}</span>
                <span class="meta-divider">•</span>
                <span class="meta-item"><i class="far fa-folder"></i> {{ $post->category->name }}</span>
                <span class="meta-divider">•</span>
                <span class="meta-item"><i class="far fa-clock"></i> {{ $post->read_time }} min read</span>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<article class="luxury-article">
    <div class="container">
        <div class="article-grid">
            <!-- Main Content Column -->
            <div class="article-content">
                <!-- Featured Image -->
                <figure class="featured-image">
                    <img src="{{ asset('public/storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="img-fluid">
                    <div class="image-overlay">
                        <button class="image-zoom-btn" onclick="openLightbox('{{ asset('public/storage/' . $post->featured_image) }}')">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>
                </figure>

                <!-- Social Sharing -->
                <div class="social-sharing">
                    <span class="share-label">Share this article:</span>
                    <div class="share-buttons">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="share-btn facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" target="_blank" class="share-btn twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}&title={{ urlencode($post->title) }}" target="_blank" class="share-btn linkedin">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="mailto:?subject={{ urlencode($post->title) }}&body={{ urlencode('Check out this article: ' . url()->current()) }}" class="share-btn email">
                            <i class="far fa-envelope"></i>
                        </a>
                        <button class="share-btn copy-link" onclick="copyToClipboard('{{ url()->current() }}')">
                            <i class="fas fa-link"></i>
                        </button>
                    </div>
                </div>

                <!-- Article Content -->
                <div class="content-body">
                    {!! $post->content !!}
                </div>

                <!-- Content Rating -->
                <div class="content-rating">
                    <p class="rating-question">Was this article helpful?</p>
                    <div class="rating-buttons">
                        <button class="rating-btn helpful" data-rating="helpful">
                            <i class="fas fa-thumbs-up"></i> Yes
                        </button>
                        <button class="rating-btn not-helpful" data-rating="not-helpful">
                            <i class="fas fa-thumbs-down"></i> No
                        </button>
                    </div>
                    <div class="rating-feedback" style="display: none;">
                        <p>Thanks for your feedback! What could we improve?</p>
                        <textarea placeholder="Your suggestions..." rows="3"></textarea>
                        <button class="btn-primary">Submit Feedback</button>
                    </div>
                </div>

                <!-- Tags -->
                @if($post->tags)
                <div class="article-tags">
                    <span class="tags-label"><i class="fas fa-tags"></i> Tags:</span>
                    <div class="tags-list">
                        @foreach(explode(',', $post->tags) as $tag)
                            <a href="{{ route('blog.index', ['tag' => trim($tag)]) }}" class="tag">#{{ trim($tag) }}</a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Author Bio -->
                @if($post->author)
                <div class="author-card">
                    <div class="author-avatar">
                        <img src="{{ 'https://ui-avatars.com/api/?name='.urlencode($post->author->name).'&background=2d5f8b&color=fff' }}"
                             alt="{{ $post->author->name }}" class="img-fluid">
                    </div>
                    <div class="author-details">
                        <h4 class="author-name">Written by {{ $post->author->name }}</h4>
                        @if($post->author->bio)
                            <p class="author-bio">{{ $post->author->bio }}</p>
                        @endif
                        <div class="author-social">
                            @if($post->author->twitter)
                                <a href="{{ $post->author->twitter }}" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            @endif
                            @if($post->author->linkedin)
                                <a href="{{ $post->author->linkedin }}" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                            @endif
                            @if($post->author->instagram)
                                <a href="{{ $post->author->instagram }}" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Post Navigation -->
                <div class="post-navigation">
                    @if($prevPost)
                    <a href="{{ route('blog.show', $prevPost->slug) }}" class="nav-button prev-post">
                        <span class="nav-direction">Previous Post</span>
                        <h5 class="nav-title">{{ $prevPost->title }}</h5>
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    @endif

                    @if($nextPost)
                    <a href="{{ route('blog.show', $nextPost->slug) }}" class="nav-button next-post">
                        <span class="nav-direction">Next Post</span>
                        <h5 class="nav-title">{{ $nextPost->title }}</h5>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    @endif
                </div>

                <!-- Comments Section -->
                <div class="comments-section">
                    <h3 class="comments-title">Comments ({{ $post->comments_count ?? 0 }})</h3>
                    
                    @if($post->comments_count > 0)
                    <div class="comments-list">
                        <!-- Sample comment - replace with dynamic comments -->
                        <div class="comment">
                            <div class="comment-avatar">
                                <img src="https://ui-avatars.com/api/?name=John+Doe&background=random" alt="John Doe">
                            </div>
                            <div class="comment-content">
                                <div class="comment-header">
                                    <h5 class="comment-author">John Doe</h5>
                                    <span class="comment-date">2 days ago</span>
                                </div>
                                <p class="comment-text">This was a really informative article. I learned a lot about roofing materials from this post!</p>
                                <div class="comment-actions">
                                    <button class="comment-like"><i class="far fa-thumbs-up"></i> 5</button>
                                    <button class="comment-reply">Reply</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="no-comments">
                        <p>No comments yet. Be the first to share your thoughts!</p>
                    </div>
                    @endif

                    <div class="comment-form">
                        <h4>Leave a Comment</h4>
                        <form>
                            <div class="form-row">
                                <div class="form-group">
                                    <input type="text" placeholder="Your Name" required>
                                </div>
                                <div class="form-group">
                                    <input type="email" placeholder="Your Email" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <textarea placeholder="Your Comment" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn-primary">Post Comment</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar Column -->
            <aside class="article-sidebar">
                <!-- Newsletter Widget -->
                <div class="sidebar-widget newsletter-widget">
                    <div class="widget-icon">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                    <h3 class="widget-title">Stay Updated</h3>
                    <p class="widget-text">Get the latest articles and news delivered to your inbox</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your email address" required>
                        <button type="submit" class="btn-subscribe">Subscribe</button>
                    </form>
                    <p class="privacy-note">We respect your privacy. Unsubscribe at any time.</p>
                </div>

                <!-- Table of Contents -->
                <div class="sidebar-widget toc-widget">
                    <h3 class="widget-title">Table of Contents</h3>
                    <div class="toc-list" id="toc-container">
                        <!-- Generated dynamically by JavaScript -->
                    </div>
                </div>

                

                <!-- Related Posts -->
                @if(!empty($relatedPosts) && $relatedPosts->isNotEmpty())
                <div class="sidebar-widget related-posts">
                    <h3 class="widget-title">You May Also Like</h3>
                    <div class="related-list">
                        @foreach($relatedPosts as $relatedPost)
                        <a href="{{ route('blog.show', $relatedPost->slug) }}" class="related-post">
                            <div class="related-image">
                                <img src="{{ asset('public/storage/' . $relatedPost->featured_image) }}" alt="{{ $relatedPost->title }}">
                            </div>
                            <h4 class="related-title">{{ $relatedPost->title }}</h4>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

            </aside>
        </div>
    </div>
</article>

<!-- Lightbox Modal -->
<div class="lightbox-modal" id="imageLightbox">
    <span class="close-lightbox" onclick="closeLightbox()">&times;</span>
    <img class="lightbox-content" id="lightboxImage">
    <div class="lightbox-caption" id="lightboxCaption"></div>
</div>

<!-- Scroll to Top Button -->
<button class="scroll-to-top" id="scrollToTop">
    <i class="fas fa-arrow-up"></i>
</button>

<style>
/* Enhanced Styles */
:root {
    --primary: #1a365d;
    --primary-light: #2d5f8b;
    --primary-dark: #153060;
    --secondary: #e9b949;
    --accent: #37a000;
    --dark: #222222;
    --light: #ffffff;
    --light-gray: #f8f9fa;
    --medium-gray: #e9ecef;
    --dark-gray: #495057;
    --text-color: #333333;
    --text-light: #6c757d;
    --border-color: #dee2e6;
    --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    --shadow-hover: 0 10px 30px rgba(0, 0, 0, 0.15);
    --transition: all 0.3s ease;
    --radius: 8px;
}

/* Enhanced Hero Section */
.luxury-hero {
    padding: 150px 0 100px;
    color: var(--light);
    position: relative;
    background-attachment: fixed !important;
}

.hero-content {
    max-width: 800px;
    margin: 0 auto;
    text-align: center;
    position: relative;
    z-index: 2;
}

/* Breadcrumbs */
.breadcrumb-nav {
    margin-bottom: 30px;
}

.breadcrumb-list {
    display: flex;
    justify-content: center;
    list-style: none;
    padding: 0;
    margin: 0;
    font-size: 0.9rem;
}

.breadcrumb-list li {
    margin: 0 8px;
    position: relative;
}

.breadcrumb-list li:not(:last-child):after {
    content: '/';
    position: absolute;
    right: -10px;
    color: rgba(255, 255, 255, 0.6);
}

.breadcrumb-list a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: var(--transition);
}

.breadcrumb-list a:hover {
    color: var(--light);
    text-decoration: underline;
}

/* Hero Title */
.hero-title {
    font-family: "Nunito Sans", sans-serif;
    font-weight: 700;
    font-size: 3rem;
    line-height: 1.3;
    margin-bottom: 20px;
    color: var(--light);
    text-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2.2rem;
    }
    .luxury-hero {
        padding: 130px 0 80px;
    }
}

/* Post Meta */
.post-meta {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.9);
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 5px;
}

.meta-divider {
    color: rgba(255, 255, 255, 0.5);
}

/* Article Grid */
.article-grid {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 50px;
    margin-top: -60px;
    position: relative;
    z-index: 2;
}

@media (max-width: 992px) {
    .article-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }
}

/* Article Content */
.article-content {
    background: var(--light);
    border-radius: var(--radius);
    padding: 40px;
    box-shadow: var(--shadow);
}

/* Featured Image */
.featured-image {
    margin: -40px -40px 40px -40px;
    border-radius: var(--radius) var(--radius) 0 0;
    overflow: hidden;
    position: relative;
}

.featured-image img {
    width: 100%;
    height: auto;
    display: block;
    transition: var(--transition);
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: var(--transition);
}

.featured-image:hover .image-overlay {
    opacity: 1;
}

.image-zoom-btn {
    background: rgba(255,255,255,0.9);
    border: none;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary);
    font-size: 1.2rem;
    cursor: pointer;
    transition: var(--transition);
}

.image-zoom-btn:hover {
    background: var(--light);
    transform: scale(1.1);
}

/* Social Sharing */
.social-sharing {
    display: flex;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border-color);
}

.share-label {
    font-weight: 600;
    margin-right: 15px;
    color: var(--dark-gray);
}

.share-buttons {
    display: flex;
    gap: 10px;
}

.share-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--light);
    font-size: 0.9rem;
    transition: var(--transition);
}

.share-btn.facebook { background: #3b5998; }
.share-btn.twitter { background: #1da1f2; }
.share-btn.linkedin { background: #0077b5; }
.share-btn.email { background: var(--dark-gray); }
.share-btn.copy-link { background: var(--primary); }

.share-btn:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow);
}

/* Content Body */
.content-body {
    font-size: 1.1rem;
    line-height: 1.8;
    color: var(--text-color);
}

.content-body p {
    margin-bottom: 1.8rem;
}

.content-body h2 {
    font-family: "Nunito Sans", sans-serif;
    font-weight: 700;
    font-size: 1.8rem;
    margin: 2.5rem 0 1.5rem;
    color: var(--dark);
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--primary-light);
}

.content-body h3 {
    font-size: 1.5rem;
    margin: 2rem 0 1.2rem;
    color: var(--primary-dark);
}

.content-body blockquote {
    border-left: 4px solid var(--primary);
    padding: 20px 25px;
    margin: 2rem 0;
    font-style: italic;
    color: var(--text-light);
    background: var(--light-gray);
    border-radius: 0 var(--radius) var(--radius) 0;
}

.content-body a {
    color: var(--primary);
    text-decoration: none;
    transition: var(--transition);
    border-bottom: 1px dotted var(--primary-light);
}

.content-body a:hover {
    color: var(--primary-dark);
    border-bottom: 1px solid var(--primary);
}

.content-body img {
    max-width: 100%;
    height: auto;
    border-radius: var(--radius);
    margin: 1.5rem 0;
}

.content-body ul, .content-body ol {
    margin: 1.5rem 0;
    padding-left: 1.5rem;
}

.content-body li {
    margin-bottom: 0.5rem;
}

/* Content Rating */
.content-rating {
    margin: 50px 0;
    padding: 30px;
    background: var(--light-gray);
    border-radius: var(--radius);
    text-align: center;
}

.rating-question {
    font-weight: 600;
    margin-bottom: 20px;
    color: var(--dark);
}

.rating-buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
}

.rating-btn {
    padding: 10px 20px;
    border: 1px solid var(--border-color);
    background: var(--light);
    border-radius: 50px;
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: var(--transition);
}

.rating-btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow);
}

.rating-btn.helpful:hover {
    background: #e8f5e8;
    border-color: #4caf50;
    color: #4caf50;
}

.rating-btn.not-helpful:hover {
    background: #ffebee;
    border-color: #f44336;
    color: #f44336;
}

.rating-feedback textarea {
    width: 100%;
    padding: 15px;
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    margin: 15px 0;
    resize: vertical;
}

/* Tags */
.article-tags {
    margin: 50px 0;
    padding-top: 30px;
    border-top: 1px solid var(--border-color);
}

.tags-label {
    font-weight: 600;
    margin-right: 10px;
    color: var(--dark-gray);
    display: flex;
    align-items: center;
    gap: 5px;
}

.tags-list {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 15px;
}

.tag {
    display: inline-block;
    padding: 8px 16px;
    background-color: var(--light-gray);
    border-radius: 50px;
    font-size: 0.9rem;
    color: var(--dark-gray);
    text-decoration: none;
    transition: var(--transition);
}

.tag:hover {
    background-color: var(--primary);
    color: var(--light);
    transform: translateY(-2px);
}

/* Author Card */
.author-card {
    display: flex;
    gap: 20px;
    margin: 50px 0;
    padding: 30px;
    background-color: var(--light-gray);
    border-radius: var(--radius);
    align-items: center;
}

.author-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
    border: 3px solid var(--light);
    box-shadow: var(--shadow);
}

.author-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.author-details {
    flex: 1;
}

.author-name {
    font-weight: 600;
    margin-bottom: 8px;
    color: var(--dark);
}

.author-bio {
    font-size: 0.95rem;
    color: var(--text-light);
    margin-bottom: 15px;
}

.author-social {
    display: flex;
    gap: 15px;
}

.author-social a {
    color: var(--text-light);
    font-size: 1.1rem;
    transition: var(--transition);
}

.author-social a:hover {
    color: var(--primary);
    transform: translateY(-3px);
}

/* Post Navigation */
.post-navigation {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-top: 50px;
}

@media (max-width: 768px) {
    .post-navigation {
        grid-template-columns: 1fr;
    }
}

.nav-button {
    display: flex;
    flex-direction: column;
    padding: 25px;
    border-radius: var(--radius);
    background-color: var(--light);
    border: 1px solid var(--border-color);
    text-decoration: none;
    transition: var(--transition);
    position: relative;
    min-height: 120px;
}

.nav-button:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
    border-color: var(--primary);
}

.nav-direction {
    font-size: 0.85rem;
    color: var(--text-light);
    margin-bottom: 5px;
    font-weight: 500;
}

.nav-title {
    font-weight: 600;
    color: var(--dark);
    margin: 0;
    flex-grow: 1;
    font-size: 1.1rem;
}

.nav-button i {
    position: absolute;
    color: var(--primary);
    font-size: 1.2rem;
}

.prev-post {
    padding-left: 60px;
    text-align: left;
}

.prev-post i {
    left: 25px;
    top: 50%;
    transform: translateY(-50%);
}

.next-post {
    padding-right: 60px;
    text-align: right;
}

.next-post i {
    right: 25px;
    top: 50%;
    transform: translateY(-50%);
}

/* Comments Section */
.comments-section {
    margin-top: 60px;
    padding-top: 40px;
    border-top: 1px solid var(--border-color);
}

.comments-title {
    font-size: 1.5rem;
    margin-bottom: 30px;
    color: var(--dark);
}

.comment {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
    padding: 25px;
    background: var(--light-gray);
    border-radius: var(--radius);
}

.comment-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
}

.comment-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.comment-content {
    flex: 1;
}

.comment-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.comment-author {
    font-weight: 600;
    margin: 0;
    color: var(--dark);
}

.comment-date {
    font-size: 0.85rem;
    color: var(--text-light);
}

.comment-text {
    margin-bottom: 15px;
    line-height: 1.6;
}

.comment-actions {
    display: flex;
    gap: 15px;
}

.comment-like, .comment-reply {
    background: none;
    border: none;
    color: var(--text-light);
    font-size: 0.9rem;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 5px;
}

.comment-like:hover, .comment-reply:hover {
    color: var(--primary);
}

.no-comments {
    text-align: center;
    padding: 40px;
    background: var(--light-gray);
    border-radius: var(--radius);
    color: var(--text-light);
}

.comment-form {
    margin-top: 40px;
    padding: 30px;
    background: var(--light-gray);
    border-radius: var(--radius);
}

.comment-form h4 {
    margin-bottom: 20px;
    color: var(--dark);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-bottom: 20px;
}

@media (max-width: 576px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}

.form-group {
    margin-bottom: 20px;
}

.form-group input, .form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    font-family: inherit;
    font-size: 1rem;
    transition: var(--transition);
}

.form-group input:focus, .form-group textarea:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(45, 95, 139, 0.1);
}

.btn-primary {
    background: var(--primary);
    color: var(--light);
    border: none;
    padding: 12px 25px;
    border-radius: var(--radius);
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
}

.btn-primary:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: var(--shadow);
}

/* Sidebar */
.article-sidebar {
    position: sticky;
    top: 20px;
    height: fit-content;
}

@media (max-width: 992px) {
    .article-sidebar {
        position: static;
        margin-top: 40px;
    }
}

.sidebar-widget {
    background: var(--light);
    border-radius: var(--radius);
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: var(--shadow);
    position: relative;
}

.widget-icon {
    position: absolute;
    top: -15px;
    right: 20px;
    width: 40px;
    height: 40px;
    background: var(--primary);
    color: var(--light);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.widget-title {
    font-family: "Nunito Sans", sans-serif;
    font-weight: 700;
    font-size: 1.3rem;
    margin-bottom: 20px;
    color: var(--dark);
    padding-bottom: 10px;
    border-bottom: 2px solid var(--light-gray);
}

.widget-text {
    font-size: 0.95rem;
    color: var(--text-light);
    margin-bottom: 20px;
    line-height: 1.6;
}

/* Newsletter Widget */
.newsletter-form {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.newsletter-form input {
    padding: 12px 15px;
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    font-size: 1rem;
    transition: var(--transition);
}

.newsletter-form input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(45, 95, 139, 0.1);
}

.btn-subscribe {
    padding: 12px 20px;
    background-color: var(--primary);
    color: var(--light);
    border: none;
    border-radius: var(--radius);
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
}

.btn-subscribe:hover {
    background-color: var(--primary-dark);
    transform: translateY(-2px);
}

.privacy-note {
    font-size: 0.8rem;
    color: var(--text-light);
    margin-top: 10px;
    text-align: center;
}

/* Table of Contents */
.toc-list {
    max-height: 300px;
    overflow-y: auto;
}

.toc-item {
    margin-bottom: 10px;
}

.toc-link {
    display: block;
    padding: 8px 12px;
    color: var(--text-color);
    text-decoration: none;
    border-left: 3px solid transparent;
    transition: var(--transition);
    border-radius: 0 var(--radius) var(--radius) 0;
}

.toc-link:hover, .toc-link.active {
    background: var(--light-gray);
    border-left-color: var(--primary);
    color: var(--primary);
    padding-left: 15px;
}

.toc-link.h2 { padding-left: 20px; }
.toc-link.h3 { padding-left: 30px; }
.toc-link.h4 { padding-left: 40px; }

/* Popular Posts */
.popular-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.popular-post {
    display: flex;
    gap: 15px;
    text-decoration: none;
    transition: var(--transition);
    padding: 10px;
    border-radius: var(--radius);
}

.popular-post:hover {
    background: var(--light-gray);
    transform: translateX(5px);
}

.popular-image {
    width: 80px;
    height: 80px;
    border-radius: var(--radius);
    overflow: hidden;
    flex-shrink: 0;
    position: relative;
}

.popular-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.popular-post:hover .popular-image img {
    transform: scale(1.05);
}

.post-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.7));
    padding: 5px;
    color: white;
    font-size: 0.7rem;
}

.popular-content {
    flex: 1;
}

.popular-title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--dark);
    margin: 0 0 5px;
    line-height: 1.4;
    transition: var(--transition);
}

.popular-post:hover .popular-title {
    color: var(--primary);
}

/* Related Posts */
.related-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.related-post {
    display: flex;
    gap: 15px;
    text-decoration: none;
    transition: var(--transition);
    padding: 10px;
    border-radius: var(--radius);
}

.related-post:hover {
    background: var(--light-gray);
    transform: translateX(5px);
}

.related-image {
    width: 80px;
    height: 80px;
    border-radius: var(--radius);
    overflow: hidden;
    flex-shrink: 0;
}

.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.related-post:hover .related-image img {
    transform: scale(1.05);
}

.related-title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--dark);
    margin: 0;
    transition: var(--transition);
}

.related-post:hover .related-title {
    color: var(--primary);
}

/* Categories Widget */
.categories-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.categories-list li {
    border-bottom: 1px solid var(--border-color);
}

.categories-list li:last-child {
    border-bottom: none;
}

.categories-list a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    color: var(--text-color);
    text-decoration: none;
    transition: var(--transition);
}

.categories-list a:hover {
    color: var(--primary);
    padding-left: 5px;
}

.category-name {
    font-weight: 500;
}

.post-count {
    background: var(--light-gray);
    color: var(--text-light);
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 0.8rem;
}

/* Lightbox Modal */
.lightbox-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    padding-top: 50px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.9);
    animation: fadeIn 0.3s;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.lightbox-content {
    margin: auto;
    display: block;
    width: auto;
    max-width: 90%;
    max-height: 80vh;
    animation: zoom 0.3s;
}

@keyframes zoom {
    from { transform: scale(0.9); }
    to { transform: scale(1); }
}

.close-lightbox {
    position: absolute;
    top: 15px;
    right: 35px;
    color: #f1f1f1;
    font-size: 40px;
    font-weight: bold;
    transition: 0.3s;
    cursor: pointer;
}

.close-lightbox:hover {
    color: #bbb;
}

.lightbox-caption {
    margin: auto;
    display: block;
    width: 80%;
    max-width: 700px;
    text-align: center;
    color: #ccc;
    padding: 10px 0;
    height: 150px;
}

/* Scroll to Top Button */
.scroll-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--primary);
    color: white;
    border: none;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    box-shadow: var(--shadow-hover);
    transition: var(--transition);
    z-index: 99;
}

.scroll-to-top:hover {
    background: var(--primary-dark);
    transform: translateY(-3px);
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .article-content {
        padding: 20px;
    }
    
    .featured-image {
        margin: -20px -20px 20px -20px;
    }
    
    .content-body {
        font-size: 1rem;
    }
    
    .content-body h2 {
        font-size: 1.5rem;
    }
    
    .author-card {
        flex-direction: column;
        text-align: center;
        padding: 20px;
    }
    
    .author-avatar {
        margin: 0 auto 15px;
    }
    
    .author-social {
        justify-content: center;
    }
    
    .sidebar-widget {
        padding: 20px;
    }
    
    .social-sharing {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .comment {
        flex-direction: column;
        text-align: center;
    }
    
    .comment-header {
        flex-direction: column;
        gap: 5px;
    }
}
</style>

@push('scripts')
<script>
// Table of Contents Generation
document.addEventListener('DOMContentLoaded', function() {
    // Generate table of contents
    const headings = document.querySelectorAll('.content-body h2, .content-body h3, .content-body h4');
    const tocContainer = document.getElementById('toc-container');
    
    if (headings.length > 0 && tocContainer) {
        headings.forEach((heading, index) => {
            // Add ID if not exists
            if (!heading.id) {
                heading.id = 'section-' + index;
            }
            
            // Create TOC item
            const level = heading.tagName.substring(1);
            const tocItem = document.createElement('div');
            tocItem.className = 'toc-item';
            
            const tocLink = document.createElement('a');
            tocLink.href = '#' + heading.id;
            tocLink.textContent = heading.textContent;
            tocLink.className = 'toc-link h' + level;
            
            tocItem.appendChild(tocLink);
            tocContainer.appendChild(tocItem);
            
            // Add smooth scroll
            tocLink.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.getElementById(heading.id);
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
    } else if (tocContainer) {
        tocContainer.innerHTML = '<p class="text-muted">No headings available</p>';
    }
    
    // Scroll to top button
    const scrollButton = document.getElementById('scrollToTop');
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            scrollButton.style.display = 'flex';
        } else {
            scrollButton.style.display = 'none';
        }
    });
    
    scrollButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // Content rating
    const ratingButtons = document.querySelectorAll('.rating-btn');
    const ratingFeedback = document.querySelector('.rating-feedback');
    
    ratingButtons.forEach(button => {
        button.addEventListener('click', function() {
            ratingFeedback.style.display = 'block';
        });
    });
});

// Lightbox functionality
function openLightbox(src) {
    const lightbox = document.getElementById('imageLightbox');
    const lightboxImg = document.getElementById('lightboxImage');
    lightboxImg.src = src;
    lightbox.style.display = 'block';
}

function closeLightbox() {
    document.getElementById('imageLightbox').style.display = 'none';
}

// Close lightbox when clicking outside the image
document.getElementById('imageLightbox').addEventListener('click', function(e) {
    if (e.target === this) {
        closeLightbox();
    }
});

// Copy to clipboard function
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        // Show success message
        const toast = document.createElement('div');
        toast.className = 'toast-notification success';
        toast.innerHTML = '<i class="fas fa-check-circle"></i> Link copied to clipboard!';
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.classList.add('show');
        }, 10);
        
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 300);
        }, 3000);
    }).catch(err => {
        console.error('Failed to copy: ', err);
    });
}

// Add toast notification styles
const toastStyles = document.createElement('style');
toastStyles.textContent = `
.toast-notification {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%) translateY(100px);
    background: #333;
    color: white;
    padding: 12px 20px;
    border-radius: 4px;
    display: flex;
    align-items: center;
    gap: 10px;
    z-index: 10000;
    opacity: 0;
    transition: all 0.3s ease;
}
.toast-notification.show {
    transform: translateX(-50%) translateY(0);
    opacity: 1;
}
.toast-notification.success {
    background: #4caf50;
}
`;
document.head.appendChild(toastStyles);
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": "{{ $post->title }}",
  "description": "{{ $post->meta_description ?: strip_tags(Str::limit($post->excerpt, 160)) }}",
  "author": {
    "@type": "Person",
    "name": "{{ $post->author->name ?? 'Admin' }}"
  },
  "datePublished": "{{ $post->published_at->toIso8601String() }}",
  "dateModified": "{{ $post->updated_at->toIso8601String() }}",
  "image": "{{ asset($post->featured_image) }}",
  "publisher": {
    "@type": "Organization",
    "name": "{{ setting('app_name') }}",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ setting('logo') ? asset(setting('logo')) : asset('images/logo.png') }}"
    }
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ url()->current() }}"
  }
}
</script>
@endpush
@endsection