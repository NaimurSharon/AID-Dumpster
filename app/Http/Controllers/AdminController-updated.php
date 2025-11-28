<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\BlogPost;
use App\Models\Payment;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function dashboard()
    {
        $stats = [
            'users' => User::count(),
            'contractors' => User::whereHas('roles', function($q) {
                $q->where('name', 'contractor');
            })->count(),
            'projects' => Project::count(),
            'revenue' => Payment::where('status', 'completed')->sum('amount'),
        ];

        $recentUsers = User::with('profile')->latest()->take(5)->get();
        $recentProjects = Project::with('user.profile')->latest()->take(5)->get();
        $recentPayments = Payment::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentProjects', 'recentPayments'));
    }

    public function manageContent()
    {
        $pages = Page::all();
        $blogPosts = BlogPost::with('author')->latest()->paginate(10);
        $faqs = FAQ::all();
        
        return view('admin.content.index', compact('pages', 'blogPosts', 'faqs'));
    }
}