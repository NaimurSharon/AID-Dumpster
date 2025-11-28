<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::with(['user.profile', 'category', 'answers'])
            ->where('status', 'open')
            ->latest()
            ->paginate(10);
            
        return view('questions.index', compact('questions'));
    }

    public function create()
    {
        $categories = ServiceCategory::all();
        return view('questions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'nullable|exists:service_categories,id',
        ]);

        $validated['user_id'] = Auth::id();

        Question::create($validated);

        return redirect()->route('questions.index')->with('success', 'Question posted successfully');
    }

    public function show(Question $question)
    {
        $question->load(['user.profile', 'category', 'answers.contractor.user.profile']);
        return view('questions.show', compact('question'));
    }

    public function markAnswered(Question $question)
    {
        $this->authorize('update', $question);
        
        $question->update(['status' => 'answered']);
        return redirect()->back()->with('success', 'Question marked as answered');
    }
}