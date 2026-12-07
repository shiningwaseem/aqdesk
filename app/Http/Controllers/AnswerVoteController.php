<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\AnswerVote;
use Illuminate\Http\Request;

class AnswerVoteController extends Controller
{
    public function toggle(
        Request $request,
        Answer $answer
    ) {
        $existingVote = AnswerVote::where(
            'answer_id',
            $answer->id
        )
            ->where(
                'user_id',
                $request->user()->id
            )
            ->first();

        if ($existingVote) {
            $existingVote->delete();

            return back()->with(
                'success',
                'Upvote removed.'
            );
        }

        AnswerVote::create([
            'answer_id' => $answer->id,
            'user_id' => $request->user()->id,
        ]);

        return back()->with(
            'success',
            'Answer upvoted successfully.'
        );
    }
}