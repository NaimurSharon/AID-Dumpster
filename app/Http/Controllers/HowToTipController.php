<?php

namespace App\Http\Controllers;

use App\Models\HowToTip;
use App\Models\ServiceCategory;
use App\Models\ContractorProfile;
use Illuminate\Http\Request;

class HowToTipController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tips = HowToTip::with(['author', 'category'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('backend.how-to-tips.index', compact('tips'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ServiceCategory::all();
        $contractors = ContractorProfile::all();
        
        return view('backend.how-to-tips.create', compact('categories', 'contractors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'nullable|exists:service_categories,id',
            'author_id' => 'required|exists:contractor_profiles,id',
            'status' => 'required|in:draft,published,archived'
        ]);

        HowToTip::create($validated);

        return redirect()->route('admin.how-to-tips.index')
            ->with('success', 'How-To Tip created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $howToTip = HowToTip::findOrfail($id);
        $categories = ServiceCategory::all();
        $contractors = ContractorProfile::all();
        
        return view('backend.how-to-tips.edit', compact('howToTip', 'categories', 'contractors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $howToTip = HowToTip::findOrfail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'nullable|exists:service_categories,id',
            'author_id' => 'required|exists:contractor_profiles,id',
            'status' => 'required|in:draft,published,archived'
        ]);

        $howToTip->update($validated);

        return redirect()->route('admin.how-to-tips.index')
            ->with('success', 'How-To Tip updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $howToTip = HowToTip::findOrfail($id);
        $howToTip->delete();

        return redirect()->route('admin.how-to-tips.index')
            ->with('success', 'How-To Tip deleted successfully');
    }
}