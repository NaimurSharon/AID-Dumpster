<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BlogPost;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceArea;
use App\Models\GalleryItem;
use App\Models\Faq;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // User Statistics
        $totalUsers = User::count();
        $adminUsers = User::where('role', 'admin')->count();
        $newUsersThisMonth = User::where('created_at', '>=', now()->subMonth())->count();
        
        // Content Statistics
        $totalBlogPosts = BlogPost::count();
        $publishedBlogPosts = BlogPost::where('status', 'published')->count();
        $totalProjects = Project::count();
        $featuredProjects = Project::where('is_featured', 1)->count();
        
        // Service Statistics
        $totalServices = Service::count();
        $activeServices = Service::where('is_active', 1)->count();
        $totalServiceAreas = ServiceArea::count();
        
        // Media Statistics
        $totalGalleryItems = GalleryItem::count();
        $activeGalleryItems = GalleryItem::where('is_active', 1)->count();
        $totalFaqs = Faq::count();
        $activeFaqs = Faq::where('is_active', 1)->count();
        
        // Recent Data
        $recentBlogPosts = BlogPost::with('author', 'category')
            ->latest()
            ->take(5)
            ->get();
            
        $recentProjects = Project::latest()
            ->take(5)
            ->get();
            
        $recentServices = Service::where('is_active', 1)
            ->latest()
            ->take(5)
            ->get();

        return view('backend.index', compact(
            'totalUsers',
            'adminUsers',
            'newUsersThisMonth',
            'totalBlogPosts',
            'publishedBlogPosts',
            'totalProjects',
            'featuredProjects',
            'totalServices',
            'activeServices',
            'totalServiceAreas',
            'totalGalleryItems',
            'activeGalleryItems',
            'totalFaqs',
            'activeFaqs',
            'recentBlogPosts',
            'recentProjects',
            'recentServices'
        ));
    }
}