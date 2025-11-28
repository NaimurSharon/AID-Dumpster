<div class="blog-grid">
    @foreach($blogPosts as $post)
    <div class="blog-card-wrapper">
        <article class="blog-card">
            <div class="blog-card__image-container">
                @if($post->featured_image)
                    <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="blog-card__image">
                @else
                    <div class="blog-card__image-placeholder">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 3H5C3.89543 3 3 3.89543 3 5V19C3 20.1046 3.89543 21 5 21H19C20.1046 21 21 20.1046 21 19V5C21 3.89543 20.1046 3 19 3Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M8.5 10C9.32843 10 10 9.32843 10 8.5C10 7.67157 9.32843 7 8.5 7C7.67157 7 7 7.67157 7 8.5C7 9.32843 7.67157 10 8.5 10Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M21 15L16 10L5 21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                @endif
                <div class="blog-card__category">
                    {{ $post->category->name ?? 'General' }}
                </div>
            </div>
            
            <div class="blog-card__content">
                <div class="blog-card__meta">
                    <time datetime="{{ $post->published_at->format('Y-m-d') }}" class="blog-card__date">
                        {{ $post->published_at->format('M d, Y') }}
                    </time>
                    <span class="blog-card__read-time">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 8V12L15 15M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        {{ $post->reading_time ?? '5' }} min read
                    </span>
                </div>
                
                <h3 class="blog-card__title">
                    <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
                </h3>
                
                <p class="blog-card__excerpt">{{ $post->excerpt }}</p>
                
                <div class="blog-card__footer">
                    <a href="{{ route('blog.show', $post) }}" class="blog-card__read-more">
                        Continue Reading
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </div>
            </div>
        </article>
    </div>
    @endforeach
</div>

<style>
/* Modern Blog Grid Styles */
:root {
    --primary: #4361ee;
    --primary-light: #e8f0fe;
    --primary-dark: #3a0ca3;
    --secondary: #f72585;
    --dark: #1a1a2e;
    --darker: #16213e;
    --light: #f8f9fa;
    --lighter: #ffffff;
    --gray: #6c757d;
    --light-gray: #e9ecef;
}

.blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 30px;
    padding: 20px 0;
}

.blog-card-wrapper {
    perspective: 1000px;
}

.blog-card {
    background: var(--lighter);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
    position: relative;
    transform-style: preserve-3d;
}

.blog-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
}

.blog-card__image-container {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.blog-card__image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.8s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.blog-card:hover .blog-card__image {
    transform: scale(1.05);
}

.blog-card__image-placeholder {
    width: 100%;
    height: 100%;
    background: var(--light-gray);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gray);
}

.blog-card__category {
    position: absolute;
    top: 15px;
    right: 15px;
    background: var(--primary);
    color: var(--lighter);
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 10px rgba(67, 97, 238, 0.3);
}

.blog-card__content {
    padding: 25px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.blog-card__meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    font-size: 0.85rem;
    color: var(--gray);
}

.blog-card__date {
    display: flex;
    align-items: center;
}

.blog-card__read-time {
    display: flex;
    align-items: center;
    gap: 5px;
}

.blog-card__read-time svg {
    width: 14px;
    height: 14px;
}

.blog-card__title {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 12px;
    line-height: 1.4;
    color: var(--dark);
}

.blog-card__title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.3s ease;
}

.blog-card__title a:hover {
    color: var(--primary);
}

.blog-card__excerpt {
    color: var(--gray);
    margin-bottom: 20px;
    line-height: 1.6;
    flex-grow: 1;
}

.blog-card__footer {
    margin-top: auto;
}

.blog-card__read-more {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--primary);
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.blog-card__read-more svg {
    transition: transform 0.3s ease;
}

.blog-card__read-more:hover {
    color: var(--primary-dark);
}

.blog-card__read-more:hover svg {
    transform: translateX(4px);
}



/* Responsive Adjustments */
@media (max-width: 992px) {
    .blog-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    }
}

@media (max-width: 768px) {
    .blog-grid {
        grid-template-columns: 1fr;
        gap: 25px;
    }
    
    .blog-card__image-container {
        height: 200px;
    }
}

@media (max-width: 480px) {
    .blog-card__content {
        padding: 20px;
    }
    
    .blog-card__title {
        font-size: 1.1rem;
    }
}
</style>
