<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | Projects Owned By User
        |--------------------------------------------------------------------------
        |
        | Separate paginator name is important because this page contains
        | two independent paginated project collections.
        |
        */

        $ownedProjects = $user
            ->ownedProjects()
            ->withCount([
                'members',
                'files',
                'feedback',
            ])
            ->latest()
            ->paginate(
                6,
                ['*'],
                'owned_page'
            )
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | Projects User Collaborates On
        |--------------------------------------------------------------------------
        */

        $collaborationProjects = $user
            ->collaborationProjects()
            ->wherePivot(
                'status',
                'accepted'
            )
            ->with('owner')
            ->withCount([
                'members',
                'files',
                'feedback',
            ])
            ->latest('projects.created_at')
            ->paginate(
                6,
                ['*'],
                'collab_page'
            )
            ->withQueryString();


        return view(
            'projects.index',
            compact(
                'ownedProjects',
                'collaborationProjects'
            )
        );
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'min:5',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
                'min:20',
                'max:10000',
            ],

            'action' => [
                'required',
                Rule::in([
                    'draft',
                    'active',
                ]),
            ],
        ]);

        $baseSlug = Str::slug($validated['title']);

        if (!$baseSlug) {
            $baseSlug = 'project';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Project::where('slug', $slug)->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $project = Project::create([
            'owner_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'],
            'status' => $validated['action'],
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with(
                'success',
                $project->status === 'draft'
                    ? 'Project saved as draft successfully.'
                    : 'Project created successfully.'
            );
    }

    public function show(
        Request $request,
        Project $project
    ) {
        $this->authorizeProjectAccess(
            $request,
            $project
        );

        $project->load([
            'owner',
            'members.user',
            'files.uploader',

            'feedback' => function ($query) {
                $query
                    ->with('user')
                    ->latest();
            },
        ]);

        return view(
            'projects.show',
            compact('project')
        );
    }

    public function edit(
        Request $request,
        Project $project
    ) {
        $this->authorizeOwner(
            $request,
            $project
        );

        return view(
            'projects.edit',
            compact('project')
        );
    }

    public function update(
        Request $request,
        Project $project
    ) {
        $this->authorizeOwner(
            $request,
            $project
        );

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'min:5',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
                'min:20',
                'max:10000',
            ],

            'status' => [
                'required',
                Rule::in([
                    'draft',
                    'active',
                    'completed',
                ]),
            ],
        ]);

        $project->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with(
                'success',
                'Project updated successfully.'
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

    private function authorizeProjectAccess(
        Request $request,
        Project $project
    ): void {
        if (
            $project->owner_id === $request->user()->id
        ) {
            return;
        }

        $isCollaborator = $project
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

        abort_unless(
            $isCollaborator,
            403
        );
    }
}