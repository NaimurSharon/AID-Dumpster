<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Author;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Stichoza\GoogleTranslate\GoogleTranslate;



class BlogController extends Controller
{
   
    public function index(Request $request)
    {
    // Start with a base query that includes the category relationship
    $query = BlogPost::with('category');

    // Search functionality
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('content', 'like', "%{$search}%")
              ->orWhere('excerpt', 'like', "%{$search}%")
              ->orWhereHas('category', function($q) use ($search) {
                  $q->where('name', 'like', "%{$search}%");
              });
        });
    }

    // Filter by status
    if ($request->has('status') && in_array($request->status, ['draft', 'published', 'archived'])) {
        $query->where('status', $request->status);
    }

    // Filter by date range
    if ($request->has('date_from') && !empty($request->date_from)) {
        $query->whereDate('published_at', '>=', $request->date_from);
    }
    if ($request->has('date_to') && !empty($request->date_to)) {
        $query->whereDate('published_at', '<=', $request->date_to);
    }

    // Sorting
    $sortOptions = [
        'latest' => ['published_at', 'desc'],
        'oldest' => ['published_at', 'asc'],
        'title_asc' => ['title', 'asc'],
        'title_desc' => ['title', 'desc']
    ];

    $sort = $request->get('sort', 'latest');
    if (array_key_exists($sort, $sortOptions)) {
        $query->orderBy($sortOptions[$sort][0], $sortOptions[$sort][1]);
    }

    // Get paginated results
    $blogs = $query->paginate(10);

    // Add query parameters to pagination links
    $blogs->appends($request->query());

    return view('backend.blogs.index', compact('blogs'));
}

    public function show($slug)
    {
        $post = BlogPost::where('slug', $slug)
            ->with(['author'])
            ->where('published_at', '<=', now())
            ->firstOrFail();

        // Get next and previous posts
        $nextPost = BlogPost::where('published_at', '>', $post->published_at)
            ->where('status','published')
            ->orderBy('published_at', 'asc')
            ->first();

        $prevPost = BlogPost::where('published_at', '<', $post->published_at)
            ->where('status','published')
            ->orderBy('published_at', 'desc')
            ->first();

        // Get related posts (by category)
        $relatedPosts = BlogPost::where('id', '!=', $post->id)
            ->where('published_at', '<=', now())
            ->where('status','published')
            ->inRandomOrder()
            ->limit(3)
            ->get();

        return view('frontend.blog.show', compact('post', 'nextPost', 'prevPost', 'relatedPosts'));
    }
    
    public function pending()
    {
        $posts = BlogPost::pendingApproval()->with('author', 'category')->latest()->paginate(10);
        return view('admin.blog.pending', compact('posts'));
    }

    public function approve(BlogPost $post)
    {
        $post->update([
            'is_approved' => true,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_reason' => null,
        ]);

        return back()->with('success', 'Blog post approved successfully.');
    }

    public function reject(Request $request, BlogPost $post)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $post->update([
            'is_approved' => false,
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Blog post rejected successfully.');
    }
    
    public function edit($id)
    {
        $blog = BlogPost::with('category')->findOrFail($id);
        $categories = BlogCategory::orderBy('name')->get();
        $authors = Author::all();
        
        return view('backend.blogs.edit', compact('blog', 'categories','authors'));
    }
    
    public function create()
    {
        $categories = BlogCategory::orderBy('name')->get();
        $authors = Author::all();
        return view('backend.blogs.create',compact('categories','authors'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
                'title' => 'required|string|max:255',
                'excerpt' => 'required|string',
                'content' => 'required|string',
                'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg,avif|max:2048',
                'category_id' => 'required|exists:blog_categories,id',
                'author_id' => 'required|exists:authors,id', // Add author validation
                'status' => 'required|in:draft,published,archived',
                'published_at' => 'nullable|date',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string|max:255',
                'tags' => 'nullable|string',
            ]);
            
           
            
            if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $filename = $file->getClientOriginalName();
            $destination = public_path('storage');
            $file->move($destination, $filename);
            $validated['featured_image'] = url('public/storage/' . $filename);
        } else {
            $validated['featured_image'] = 'https://curated-byk.com/public/uploads/placeholder-image.webp';
        }
    
        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }
    
        $validated['slug'] = Str::slug($validated['title']);
    
        BlogPost::create($validated);
    
        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post created successfully.');
}

    
    public function update(Request $request, $id)
{
    try {
        $blog = BlogPost::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg,avif|max:2048',
            'category_id' => 'required|exists:blog_categories,id',
            'author_id' => 'required|exists:authors,id',
            'status' => 'required|in:draft,published,archived',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'tags' => 'nullable|string',
        ]);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image if exists
            if ($blog->featured_image) {
                $oldImagePath = str_replace(url('/'), '', $blog->featured_image);
                $oldImagePath = ltrim($oldImagePath, '/');
                if (file_exists(public_path($oldImagePath))) {
                    unlink(public_path($oldImagePath));
                }
            }
        
            $file = $request->file('featured_image');
            $filename = time().'_'.$file->getClientOriginalName();
            $destination = public_path('storage');
            $file->move($destination, $filename);
            $validated['featured_image'] = url('public/storage/' . $filename);
        
        }

        // Set published_at if status changed to published
        if ($validated['status'] === 'published' && empty($validated['published_at']) && $blog->status !== 'published') {
            $validated['published_at'] = now();
        }

        // Update slug if title changed
        if ($validated['title'] !== $blog->title) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $blog->update($validated);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post updated successfully.');

    } catch (\Illuminate\Validation\ValidationException $e) {
        return back()->withInput()->with('error', collect($e->errors())->first()[0]);
        
    } catch (\Exception $e) {
        return back()->withInput()->with('error', 'Error updating blog post: ' . $e->getMessage());
    }
}

    /**
     * Remove the specified blog post from storage.
     */
    public function destroy($id)
    {
        $blog = BlogPost::findOrFail($id);
      
        // Delete featured image if exists
        if ($blog->featured_image) {
            Storage::disk('public')->delete($blog->featured_image);
        }

        $blog->delete();

        return back()->with('success', 'Blog post deleted successfully.');

    }


    public function all()
    {
        $posts = BlogPost::where('published_at', '<=', now())
                    ->where('status','published')
                    ->orderBy('published_at', 'desc')
                    ->paginate(6);
            
            

        return view('frontend.blog.index', compact('posts'));
    }
    


    
}