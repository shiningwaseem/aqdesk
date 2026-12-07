<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    public function store(
        Request $request,
        Question $question
    ) {
        abort_unless(
            $question->status === 'published',
            404
        );

        $validated = $request->validate([
            'body' => [
                'required',
                'string',
                'min:10',
                'max:10000',
            ],
        ]);

        $question->answers()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('questions.show', $question)
            ->with('success', 'Your answer has been posted successfully.');
    }
}