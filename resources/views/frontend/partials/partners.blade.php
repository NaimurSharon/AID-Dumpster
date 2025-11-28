@php
    $partners = App\Models\Partner::all();
@endphp

@if($partners->isNotEmpty())
<section class="section-padding">
    <div class="container">
        <div class="row">
            @foreach($partners as $partner)
            <div class="col-6 col-md-2 mb-4">
                <div class="partner-logo text-center">
                    <img src="{{ asset('public/storage/' . $partner->logo) }}" 
                         alt="{{ $partner->name ?? 'Partner' }}" 
                         class="img-fluid" 
                         style="max-height: 80px; width: auto;">

                    @if(!empty($partner->url))
                        <a href="{{ $partner->url }}" target="_blank" class="d-block mt-2 small text-muted">
                            Visit Website
                        </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<style>
    /* Partners Section */
    .partner-logo {
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 15px 0;
        filter: grayscale(100%);
        opacity: 0.7;
        transition: all 0.3s;
    }
    
    .partner-logo:hover {
        filter: grayscale(0);
        opacity: 1;
    }
</style>