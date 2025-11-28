@extends('layouts.frontend')

@section('title', 'Service Areas')
@section('description', 'We provide professional roofing services throughout Rhode Island and surrounding areas')

@section('content')
<section class="section-padding mt-5 pb-0">
    <div class="container">
        <!-- Title -->
        <div class="section-header text-center mb-5">
            <h1 class="fw-bold mb-3">Our Service Areas</h1>
            <p class="text-muted lead">
                We provide professional roofing services throughout Rhode Island and surrounding areas
            </p>
        </div>

        <!-- Map -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="service-areas-map shadow-sm rounded overflow-hidden mb-4">
                    <div id="service-areas-map" style="height: 500px; width: 100%;"></div>
                </div>
                <p class="text-center text-muted small">
                    <i class="fas fa-map-marker-alt me-2"></i>Click on markers to see more information about each area we serve
                </p>
            </div>
        </div>

        <!-- Areas Grid -->
        <div class="row g-4 mb-5">
            @forelse($serviceAreas as $area)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm service-area-card">
                    <div class="card-body">
                        <a href="{{ route('service-areas.show', $area->slug) }}" class="card-title h4 text-primary mb-2">{{ $area->name }}</a>
                        @if($area->county)
                        <p class="text-muted small mb-3">{{ $area->county }} County</p>
                        @endif
                        <p class="card-text text-dark mb-4">{{ Str::limit($area->description, 120) }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <div class="py-5">
                    <i class="fas fa-map-marked-alt fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No service areas available at the moment.</h4>
                    <p class="text-muted">Please check back later.</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
    
    @include('frontend.partials.c-t-a')
</section>
@endsection

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    
    .section-header h1 {
        font-size: 2.5rem;
        color: var(--primary);
        position: relative;
        display: inline-block;
    }
    
    .section-header h1::after {
        content: '';
        position: absolute;
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 4px;
        background-color: var(--secondary);
        border-radius: 2px;
    }
    
    .service-areas-map {
        background: #f8f9fa;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .service-area-card {
        transition: var(--transition);
        border-radius: 15px;
        overflow: hidden;
    }
    
    .service-area-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 25px rgba(0,0,0,0.1);
    }
    
    .service-area-image {
        height: 200px;
        overflow: hidden;
    }
    
    .service-area-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .service-area-card:hover .service-area-image img {
        transform: scale(1.1);
    }
    
    .card-body {
        padding: 25px;
    }
    
    .btn-primary {
        background-color: var(--primary);
        border-color: var(--primary);
        color: white;
        font-weight: 600;
        padding: 10px 20px;
        transition: var(--transition);
    }
    
    .btn-primary:hover {
        background-color: var(--primary-dark);
        border-color: var(--primary-dark);
        transform: translateY(-2px);
    }
    
    /* Leaflet Map Styling */
    #service-areas-map {
        border-radius: 10px;
        z-index: 1;
    }
    
    /* Improved map tile contrast */
    .leaflet-tile {
        filter: brightness(0.95) contrast(1.1) saturate(1.2);
    }
    
    /* Custom marker styling */
    .custom-marker {
        background: var(--primary);
        border: 3px solid white;
        border-radius: 50%;
        box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }
    
    /* Popup styling */
    .leaflet-popup-content-wrapper {
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    
    .leaflet-popup-content {
        margin: 15px;
        font-family: inherit;
        line-height: 1.4;
    }
    
    .popup-content h5 {
        color: var(--primary);
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 1.1rem;
    }
    
    .popup-content p {
        margin-bottom: 5px;
        color: #666;
        font-size: 0.9rem;
    }
    
    /* Map controls styling */
    .leaflet-control-zoom a {
        background: white;
        color: var(--primary);
        border: none;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    
    .leaflet-control-zoom a:hover {
        background: var(--primary);
        color: white;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .section-padding {
            padding: 60px 0;
        }
        
        .section-header h1 {
            font-size: 2rem;
        }
        
        .service-area-image {
            height: 180px;
        }
        
        #service-areas-map {
            height: 400px !important;
        }
    }
    
    @media (max-width: 576px) {
        #service-areas-map {
            height: 350px !important;
        }
    }
</style>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize map with better visibility
    var map = L.map('service-areas-map', {
        zoomControl: true,
        scrollWheelZoom: true
    }).setView([41.5801, -71.4774], 9);

    // Use multiple tile layers for better contrast
    var osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 18
    }).addTo(map);

    // Optional: Add a second tile layer for better contrast
    var cartoLayer = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, &copy; <a href="https://carto.com/attributions">CARTO</a>',
        maxZoom: 18
    });

    // Custom icon with better visibility
    var roofingIcon = L.divIcon({
        html: '<div style="background-color: var(--primary); width: 20px; height: 20px; border: 3px solid white; border-radius: 50%; box-shadow: 0 2px 8px rgba(0,0,0,0.3);"></div>',
        className: 'custom-marker',
        iconSize: [20, 20],
        iconAnchor: [10, 10]
    });

    // Alternative: Use standard marker with custom color
    var standardIcon = L.icon({
        iconUrl: 'data:image/svg+xml;base64,' + btoa(`
            <svg width="25" height="41" viewBox="0 0 25 41" xmlns="http://www.w3.org/2000/svg">
                <path d="M12.5 0C5.596 0 0 5.596 0 12.5C0 21.5 12.5 41 12.5 41C12.5 41 25 21.5 25 12.5C25 5.596 19.404 0 12.5 0Z" fill="#1a365d"/>
                <circle cx="12.5" cy="12.5" r="6" fill="white"/>
            </svg>
        `),
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    });

    // Add markers for service areas
    var serviceAreas = [
        { name: "Providence", lat: 41.8236, lng: -71.4222, county: "Providence", state: "RI" },
        { name: "Pawtucket", lat: 41.8787, lng: -71.3826, county: "Providence", state: "RI" },
        { name: "Warwick", lat: 41.7001, lng: -71.4162, county: "Kent", state: "RI" },
        { name: "Cranston", lat: 41.7798, lng: -71.4373, county: "Providence", state: "RI" },
        { name: "Newport", lat: 41.4901, lng: -71.3128, county: "Newport", state: "RI" },
        { name: "Bristol", lat: 41.6770, lng: -71.2662, county: "Bristol", state: "RI" },
        { name: "Woonsocket", lat: 42.0029, lng: -71.5148, county: "Providence", state: "RI" },
        { name: "East Providence", lat: 41.8137, lng: -71.3701, county: "Providence", state: "RI" }
    ];

    serviceAreas.forEach(function(area) {
        L.marker([area.lat, area.lng], {icon: standardIcon})
            .addTo(map)
            .bindPopup(`
                <div class="popup-content">
                    <h5 class="mb-2">${area.name}</h5>
                    <p class="mb-1 small"><strong>County:</strong> ${area.county}</p>
                    <p class="mb-2 small"><strong>State:</strong> ${area.state}</p>
                    <p class="mb-0 small text-primary">✓ We provide roofing services in this area</p>
                </div>
            `)
            .on('click', function() {
                this.openPopup();
            });
    });

    // Fit map to show all markers
    var group = new L.featureGroup(serviceAreas.map(function(area) {
        return L.marker([area.lat, area.lng]);
    }));
    
    map.fitBounds(group.getBounds().pad(0.1));

    // Add layer control for optional tile switching
    var baseMaps = {
        "OpenStreetMap": osmLayer,
        "Light Map": cartoLayer
    };
    
    L.control.layers(baseMaps).addTo(map);
});
</script>

