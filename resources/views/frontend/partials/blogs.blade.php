<!--blogs -->
@php
    // Get latest blog posts
    $blogPosts = App\Models\BlogPost::with(['author', 'category'])
        ->where('status', 'published')
        ->orderBy('published_at', 'desc')
        ->take(2)
        ->get();
@endphp

<section class="section-padding">
    <div class="container">
        <div class="section-title">
            <h2>LET'S HELP YOU WITH YOUR NEXT PROJECT</h2>
            <p>We make roofing stress-free with our expertise and commitment to quality</p>
        </div>
        <div class="row">
            @foreach($blogPosts as $post)
                <div class="col-md-6">
                    <div class="service-box">
                        <div class="service-img" style="background-image: url('{{ asset('public/storage/' . $post->featured_image) }}');">
                        </div>
                        <div class="service-content">
                            <h3>{{ $post->title }}</h3>
                            <p>{{ Str::limit($post->excerpt, 120) }}</p>
                            <div class="blog-meta">
                                @if($post->author)
                                    <span class="author">
                                        <i class="fas fa-user"></i> {{ $post->author->name }}
                                    </span>
                                @endif
                                @if($post->published_at)
                                    <span class="date">
                                        <i class="fas fa-calendar"></i> {{ $post->published_at->format('M d, Y') }}
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-outline-primary">Read More</a>
                        </div>
                    </div>
                </div>
            @endforeach
            
        @if($blogPosts->count() > 0)
            <div class="text-center mt-4">
                <a href="{{ route('blog.index') }}" class="btn btn-primary">View All Blog Posts</a>
            </div>
        @endif
    </div>
    </div>
</section>

<style>
    .blog-meta {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
        font-size: 0.9rem;
        color: var(--gray);
    }
    
    .blog-meta span {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .blog-meta i {
        font-size: 0.8rem;
    }
    
    /* Service Boxes */
    .service-box {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s;
        margin-bottom: 30px;
        height: 100%;
    }
    
    .service-box:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }
    
    .service-img {
        height: 200px;
        background-size: cover;
        background-position: center;
    }
    
    .service-content {
        padding: 25px;
    }
</style>