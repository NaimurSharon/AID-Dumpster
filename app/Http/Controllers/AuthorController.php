<?php

namespace App\Http\Controllers;
use App\Models\Member;
use App\Models\Author;
use App\Models\ServiceProvider;
use App\Models\Booking;
use App\Models\BlogPost;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;




use Illuminate\Http\Request;

class AuthorController extends Controller
{
    
    public function index()
    {
        $authors = Author::all();
        return view('backend.author.index', compact('authors'));
    }
    
    public function create()
    {
        return view('admin.authors.create');
    }
    
    public function store(Request $request)
{
    try {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'bio' => 'nullable|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'twitter' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'instagram' => 'nullable|url',
            'facebook' => 'nullable|url',
        ]);

        if ($request->hasFile('avatar')) {
                $file = $request->file('avatar');
                $filename = $file->getClientOriginalName();
                $destination = public_path('storage/authors');
                $file->move($destination, $filename);
                $validated['avatar'] = url('public/storage/authors/' . $filename);
            }

        $validated['slug'] = Str::slug($validated['name']);

        Author::create($validated);

        return redirect()->route('admin.author.index')
            ->with('success', 'Author created successfully.');

    } catch (\Exception $e) {
        return back()->withInput()->with('error', $e->getMessage());
    }
}

public function update(Request $request, $id)
{
    try {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'bio' => 'nullable|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'twitter' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'instagram' => 'nullable|url',
            'facebook' => 'nullable|url',
        ]);

        $author = Author::findOrFail($id);

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = $file->getClientOriginalName();
            $destination = public_path('storage/authors');
            $file->move($destination, $filename);
            $validated['avatar'] = url('public/storage/authors/' . $filename);
        }

        if ($validated['name'] !== $author->name) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $author->update($validated);

        return redirect()->route('admin.author.index')
            ->with('success', 'Author updated successfully.');

    } catch (\Exception $e) {
        return back()->withInput()->with('error', $e->getMessage());
    }
}

    
    
    public function destroy($id)
    {
        $author = Author::findOrFail($id);
    
        // Delete avatar file if exists and is local
        if ($author->avatar && Str::startsWith($author->avatar, url('public/storage/authors/'))) {
            $avatarPath = public_path('public/storage/authors/' . basename($author->avatar));
            if (File::exists($avatarPath)) {
                File::delete($avatarPath);
            }
        }
    
        $author->delete();
    
        return redirect()->route('admin.author.index')
            ->with('success', 'Author deleted successfully.');
    }
     
}