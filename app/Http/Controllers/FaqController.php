<?php

namespace App\Http\Controllers;
use App\Models\Service;


use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    
    public function adminView()
    {
        $faqs = Faq::with('service')->latest()->get(); // Optional: eager-load related service
        return view('backend.faq.index', compact('faqs'));
    }

    
    public function index($id)
    {
        $service = Service::with('faqs')->findOrFail($id);
        $faqs = $service->faqs; // fetch via relationship
        return view('backend.faq.index', compact('faqs'));
    }


    public function store(Request $request, Service $service)
    {
        try {
            $validated = $request->validate([
                'question' => 'required|string|max:255',
                'answer' => 'required|string',
            ]);
    
            $service->faqs()->create([
                'contractor_id' => auth()->id(),
                'question' => $validated['question'],
                'answer' => $validated['answer'],
                'is_active' => true
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
        return back()->withInput()->with('error', collect($e->errors())->first()[0]);
        
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error updating FAQ: ' . $e->getMessage());
        }

        return back()->with('success', 'FAQ added successfully!');
    }

    public function update(Request $request, $id)
    {
        try {
            $faqs = Faq::findOrFail($id);
        
            $validated = $request->validate([
                'question'  => 'required|string|max:255',
                'answer'    => 'required|string',
                'order'     => 'nullable|integer',
                'is_active' => 'sometimes|boolean',
            ]);

    
            $faqs->update($validated);
        
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withInput()->with('error', collect($e->errors())->first()[0]);
            
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error updating FAQ: ' . $e->getMessage());
        }

        return back()->with('success', 'FAQ updated successfully!');
    }

    public function destroy($id)
    {
        $faqs = Faq::findOrFail($id);
        $faqs->delete();
        return back()->with('success', 'FAQ deleted successfully!');
    }
}