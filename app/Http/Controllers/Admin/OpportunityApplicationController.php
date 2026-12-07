<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use App\Models\OpportunityApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OpportunityApplicationController extends Controller
{
    public function index(Opportunity $opportunity)
    {
        $applications = $opportunity
            ->applications()
            ->where('status', '!=', 'draft')
            ->with([
                'user',
                'user.profile',
            ])
            ->latest('submitted_at')
            ->paginate(10);

        return view(
            'admin.applications.index',
            compact('opportunity', 'applications')
        );
    }

    public function show(OpportunityApplication $application)
    {
        abort_if(
            $application->status === 'draft',
            404
        );

        $application->load([
            'user',
            'user.profile',
            'opportunity',
        ]);

        return view(
            'admin.applications.show',
            compact('application')
        );
    }

    public function updateStatus(
        Request $request,
        OpportunityApplication $application
    ) {
        abort_if(
            $application->status === 'draft',
            404
        );

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'submitted',
                    'reviewing',
                    'accepted',
                    'rejected',
                ]),
            ],
        ]);

        $application->update([
            'status' => $validated['status'],
        ]);

        return back()->with(
            'success',
            'Application status updated successfully.'
        );
    }

    public function downloadResume(
        OpportunityApplication $application
    ) {
        abort_if(
            $application->status === 'draft',
            404
        );

        if (
            !$application->resume_path ||
            !Storage::disk('local')->exists(
                $application->resume_path
            )
        ) {
            abort(404, 'Resume file not found.');
        }

        $extension = pathinfo(
            $application->resume_path,
            PATHINFO_EXTENSION
        );

        $fileName =
            Str::slug($application->user->name)
            . '-resume'
            . ($extension ? '.' . $extension : '');

        return Storage::disk('local')->download(
            $application->resume_path,
            $fileName
        );
    }
}