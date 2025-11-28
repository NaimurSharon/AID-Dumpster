<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::with(['children','posts'])
            ->whereNull('parent_id')
            ->orderBy('order')
            ->get();
            
        return view('backend.blog-categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'required|string|max:255|unique:blog_categories',
                'description' => 'nullable|string',
                'parent_id' => 'nullable|exists:blog_categories,id'
            ]);
    
            BlogCategory::create($validated);
    
            return redirect()->route('admin.blog-categories.index')
                ->with('success', 'Category created successfully');
    
        } catch (\Illuminate\Validation\ValidationException $e) {
            $errorMessage = collect($e->errors())->first()[0];
            return back()->withInput()->with('error', $errorMessage);
            
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error creating category: '.$e->getMessage());
        }
    }
    
    public function update(Request $request, BlogCategory $blogCategory)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'required|string|max:255|unique:blog_categories,slug,'.$blogCategory->id,
                'description' => 'nullable|string',
                'parent_id' => 'nullable|exists:blog_categories,id'
            ]);
    
            $blogCategory->update($validated);
    
            return redirect()->route('admin.blog-categories.index')
                ->with('success', 'Category updated successfully');
    
        } catch (\Illuminate\Validation\ValidationException $e) {
            $errorMessage = collect($e->errors())->first()[0];
            return back()->withInput()->with('error', $errorMessage);
            
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error updating category: '.$e->getMessage());
        }
    }

    public function destroy($id)
    {
        
        $blogCategory = BlogCategory::findOrFail($id);
        // Prevent deletion if category has posts
        if ($blogCategory->posts()->exists()) {
            return redirect()->back()
                ->with('error', 'Cannot delete category with associated posts');
        }

        // Reassign children to parent or make them root
        if ($blogCategory->children()->exists()) {
            foreach ($blogCategory->children as $child) {
                $child->update([
                    'parent_id' => $blogCategory->parent_id
                ]);
            }
        }

        $blogCategory->delete();

        return redirect()->route('admin.blog-categories.index')
            ->with('success', 'Category deleted successfully');
    }
}