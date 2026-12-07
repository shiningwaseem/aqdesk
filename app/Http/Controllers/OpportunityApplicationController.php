<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class OpportunityApplicationController extends Controller
{
    public function create(
        Request $request,
        Opportunity $opportunity
    ) {
        abort_unless($opportunity->isOpen(), 404);

        $application = $request
            ->user()
            ->opportunityApplications()
            ->where(
                'opportunity_id',
                $opportunity->id
            )
            ->first();

        if (
            $application &&
            $application->status !== 'draft'
        ) {
            return redirect()
                ->route(
                    'opportunities.show',
                    $opportunity
                )
                ->with(
                    'success',
                    'You have already submitted an application for this opportunity.'
                );
        }

        return view(
            'opportunities.apply',
            compact(
                'opportunity',
                'application'
            )
        );
    }

    public function save(
        Request $request,
        Opportunity $opportunity
    ) {
        abort_unless($opportunity->isOpen(), 404);

        $validated = $request->validate([
            'action' => [
                'required',
                Rule::in([
                    'draft',
                    'submitted',
                ]),
            ],

            'cover_letter' => [
                'required_if:action,submitted',
                'nullable',
                'string',
                'max:5000',
            ],

            'resume' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx',
                'max:2048',
            ],
        ]);

        $application = $request
            ->user()
            ->opportunityApplications()
            ->where(
                'opportunity_id',
                $opportunity->id
            )
            ->first();

        if (
            $application &&
            $application->status !== 'draft'
        ) {
            abort(403);
        }

        $resumePath = $application?->resume_path;

        if ($request->hasFile('resume')) {

            if ($resumePath) {
                Storage::disk('local')
                    ->delete($resumePath);
            }

            $resumePath = $request
                ->file('resume')
                ->store(
                    'resumes',
                    'local'
                );
        }

        $status = $validated['action'];

        $application = $request
            ->user()
            ->opportunityApplications()
            ->updateOrCreate(
                [
                    'opportunity_id'
                        => $opportunity->id,
                ],
                [
                    'cover_letter'
                        => $validated['cover_letter'] ?? null,

                    'resume_path'
                        => $resumePath,

                    'status'
                        => $status,

                    'submitted_at'
                        => $status === 'submitted'
                            ? now()
                            : null,
                ]
            );

        if ($status === 'draft') {
            return redirect()
                ->route('applications.mine')
                ->with(
                    'success',
                    'Application saved as draft.'
                );
        }

        return redirect()
            ->route('applications.mine')
            ->with(
                'success',
                'Application submitted successfully.'
            );
    }

    public function mine(Request $request)
    {
        $applications = $request
            ->user()
            ->opportunityApplications()
            ->with('opportunity')
            ->latest()
            ->paginate(10);

        return view(
            'opportunities.my-applications',
            compact('applications')
        );
    }
}