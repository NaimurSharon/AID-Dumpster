@php
    // Get latest projects
    $projects = App\Models\Project::where('status', 'completed')
        ->orderBy('order')
        ->orderBy('created_at', 'desc')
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
            @foreach($projects as $project)
                <div class="col-md-6">
                    <div class="service-box text-white">
                        <div class="service-img" style="background-image: url('{{ asset('public/storage/' . $project->featured_image) }}');">
                        </div>
                        <div class="service-content">
                            <h3>{{ $project->title }}</h3>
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
    /* Service Boxes */
    .service-box {
        background-color: #1a365d!important;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s;
        margin-bottom: 30px;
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
        padding: 0.5rem;
        text-align:center;
    }
</style>