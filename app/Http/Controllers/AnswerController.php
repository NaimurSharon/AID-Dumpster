<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnswerController extends Controller
{
    public function store(Request $request, Question $question)
    {
        $this->authorize('answer', $question);

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        Answer::create([
            'question_id' => $question->id,
            'contractor_id' => Auth::user()->contractorProfile->id,
            'content' => $validated['content'],
        ]);

        return redirect()->route('questions.show', $question)
            ->with('success', 'Answer submitted successfully');
    }

    public function verify(Answer $answer)
    {
        $this->authorize('update', $answer->question);

        $answer->verify();

        return redirect()->back()->with('success', 'Answer verified successfully');
    }
}