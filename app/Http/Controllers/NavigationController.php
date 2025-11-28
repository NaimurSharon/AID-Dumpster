<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\NavigationItem;
use App\Models\NavigationSetting;
use Illuminate\Http\Request;

class NavigationController extends Controller
{
    public function index()
    {
        $headerItems = NavigationItem::with('children')
            ->whereNull('parent_id')
            ->where('location', 'header')
            ->orderBy('order')
            ->get();

        $footerItems = NavigationItem::with('children')
            ->whereNull('parent_id')
            ->where('location', 'footer')
            ->orderBy('order')
            ->get();

        $settings = NavigationSetting::first();

        return view('backend.navigation.index', compact('headerItems', 'footerItems', 'settings'));
    }

    public function storeItem(Request $request)
    {
        $validated = $request->validate([
            'parent_id' => 'nullable|exists:navigation_items,id',
            'title' => 'required|string|max:255',
            'url' => 'nullable|string|max:255',
            'route' => 'nullable|string|max:255',
            'type' => 'required|in:link,dropdown,button',
            'order' => 'required|integer',
            'is_active' => 'boolean',
            'location' => 'required|in:header,footer'
        ]);

        try {
            NavigationItem::create($validated);

            return redirect()->back()
                ->with('success', 'Navigation item created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating navigation item: ' . $e->getMessage());
        }
    }

    public function updateItem(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'nullable|string|max:255',
            'route' => 'nullable|string|max:255',
            'type' => 'required|in:link,dropdown,button',
            'order' => 'required|integer',
            'is_active' => 'boolean',
            'location' => 'required|in:header,footer',
            'parent_id' => 'nullable|exists:navigation_items,id'
        ]);

        try {
            $item = NavigationItem::findOrFail($id);
            $item->update($validated);

            return redirect()->back()
                ->with('success', 'Navigation item updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating navigation item: ' . $e->getMessage());
        }
    }

    public function destroyItem($id)
    {
        try {
            $item = NavigationItem::findOrFail($id);
            
            // Delete children first if it's a dropdown
            if ($item->type === 'dropdown') {
                NavigationItem::where('parent_id', $item->id)->delete();
            }
            
            $item->delete();

            return redirect()->back()
                ->with('success', 'Navigation item deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting navigation item: ' . $e->getMessage());
        }
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'brand_text' => 'required|string|max:255',
            'brand_text_color' => 'required|string|max:50',
            'brand_highlight_text' => 'nullable|string|max:255',
            'brand_highlight_color' => 'required|string|max:50',
            'background_color' => 'required|string|max:50',
            'scrolled_background_color' => 'required|string|max:50',
            'button_background_color' => 'required|string|max:50',
            'button_text_color' => 'required|string|max:50',
            'is_active' => 'boolean'
        ]);

        try {
            $settings = NavigationSetting::first();
            if (!$settings) {
                $settings = new NavigationSetting();
            }
            $settings->fill($validated);
            $settings->save();

            return redirect()->back()
                ->with('success', 'Navigation settings updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating navigation settings: ' . $e->getMessage());
        }
    }

    public function toggleActive($id)
    {
        try {
            $item = NavigationItem::findOrFail($id);
            $item->update(['is_active' => !$item->is_active]);

           return redirect()->back()
                ->with('success', 'Navigation item status updated.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating navigation item: ' . $e->getMessage());
        }
    }
}