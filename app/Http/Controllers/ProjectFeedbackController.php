<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectFeedback;
use Illuminate\Http\Request;

class ProjectFeedbackController extends Controller
{
    public function store(
        Request $request,
        Project $project
    ) {
        $this->authorizeProjectAccess(
            $request,
            $project
        );

        $validated = $request->validate([
            'body' => [
                'required',
                'string',
                'min:3',
                'max:3000',
            ],
        ]);

        ProjectFeedback::create([
            'project_id' => $project->id,
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return back()->with(
            'success',
            'Feedback posted successfully.'
        );
    }

    public function destroy(
        Request $request,
        ProjectFeedback $feedback
    ) {
        $project = $feedback->project;

        /*
         * Project owner can delete any comment.
         * Comment author can delete their own comment.
         */
        abort_unless(
            $project->owner_id === $request->user()->id
            ||
            $feedback->user_id === $request->user()->id,
            403
        );

        $feedback->delete();

        return back()->with(
            'success',
            'Feedback deleted successfully.'
        );
    }

    private function authorizeProjectAccess(
        Request $request,
        Project $project
    ): void {
        if (
            $project->owner_id === $request->user()->id
        ) {
            return;
        }

        $accepted = $project
            ->members()
            ->where(
                'user_id',
                $request->user()->id
            )
            ->where(
                'status',
                'accepted'
            )
            ->exists();

        abort_unless($accepted, 403);
    }
}