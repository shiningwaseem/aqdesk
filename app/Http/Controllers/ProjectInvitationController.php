<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectInvitationController extends Controller
{
    public function index(Request $request)
    {
        $invitations = $request
            ->user()
            ->projectMemberships()
            ->where('status', 'pending')
            ->with([
                'project.owner',
            ])
            ->latest('invited_at')
            ->paginate(10)
            ->withQueryString();

        return view(
            'projects.invitations',
            compact('invitations')
        );
    }

    public function store(
        Request $request,
        Project $project
    ) {
        $this->authorizeOwner(
            $request,
            $project
        );

        if ($project->status === 'completed') {
            return back()->withErrors([
                'email' =>
                    'Collaborators cannot be invited to a completed project.',
            ]);
        }

        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                'exists:users,email',
            ],
        ]);

        $user = User::where(
            'email',
            $validated['email']
        )->firstOrFail();

        if (!$user->is_active) {
            return back()->withErrors([
                'email' =>
                    'This user account is currently inactive.',
            ]);
        }

        if ($user->id === $project->owner_id) {
            return back()->withErrors([
                'email' =>
                    'You cannot invite yourself to your own project.',
            ]);
        }

        $membership = ProjectMember::where([
            'project_id' => $project->id,
            'user_id' => $user->id,
        ])->first();

        if ($membership) {

            if ($membership->status === 'accepted') {
                return back()->withErrors([
                    'email' =>
                        'This user is already a collaborator.',
                ]);
            }

            if ($membership->status === 'pending') {
                return back()->withErrors([
                    'email' =>
                        'An invitation is already pending for this user.',
                ]);
            }

            /*
             * Previously rejected invitation:
             * allow the project owner to invite again.
             */
            $membership->update([
                'status' => 'pending',
                'invited_at' => now(),
                'responded_at' => null,
            ]);

            return back()->with(
                'success',
                'Collaboration invitation sent again successfully.'
            );
        }

        ProjectMember::create([
            'project_id' => $project->id,
            'user_id' => $user->id,
            'status' => 'pending',
            'invited_at' => now(),
        ]);

        return back()->with(
            'success',
            'Collaboration invitation sent successfully.'
        );
    }

    public function accept(
        Request $request,
        ProjectMember $invitation
    ) {
        $this->authorizeInvitationUser(
            $request,
            $invitation
        );

        abort_unless(
            $invitation->status === 'pending',
            403
        );

        $invitation->update([
            'status' => 'accepted',
            'responded_at' => now(),
        ]);

        return redirect()
            ->route(
                'projects.show',
                $invitation->project
            )
            ->with(
                'success',
                'Project invitation accepted successfully.'
            );
    }

    public function reject(
        Request $request,
        ProjectMember $invitation
    ) {
        $this->authorizeInvitationUser(
            $request,
            $invitation
        );

        abort_unless(
            $invitation->status === 'pending',
            403
        );

        $invitation->update([
            'status' => 'rejected',
            'responded_at' => now(),
        ]);

        return redirect()
            ->route('projects.invitations')
            ->with(
                'success',
                'Project invitation rejected.'
            );
    }

    private function authorizeOwner(
        Request $request,
        Project $project
    ): void {
        abort_unless(
            $project->owner_id === $request->user()->id,
            403
        );
    }

    private function authorizeInvitationUser(
        Request $request,
        ProjectMember $invitation
    ): void {
        abort_unless(
            $invitation->user_id === $request->user()->id,
            403
        );
    }
}