<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\ConsultationUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $consultations = Consultation::query()
            ->with('user');

        if ($request->filled('search')) {
            $search = trim($request->search);

            $consultations->where(function ($query) use ($search) {
                $query
                    ->where(
                        'reference',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'subject',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhereHas(
                        'user',
                        function ($userQuery) use ($search) {
                            $userQuery
                                ->where(
                                    'name',
                                    'like',
                                    '%' . $search . '%'
                                )
                                ->orWhere(
                                    'email',
                                    'like',
                                    '%' . $search . '%'
                                );
                        }
                    );
            });
        }

        $allowedStatuses = [
            'requested',
            'proposal_sent',
            'scheduled',
            'in_progress',
            'completed',
            'cancelled',
        ];

        if (
            $request->filled('status')
            &&
            in_array(
                $request->status,
                $allowedStatuses,
                true
            )
        ) {
            $consultations->where(
                'status',
                $request->status
            );
        }

        $consultations = $consultations
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.consultations.index',
            compact('consultations')
        );
    }


    public function show(
        Consultation $consultation
    ) {
        $consultation->load([
            'user',
            'updates' => function ($query) {
                $query
                    ->with('updater')
                    ->oldest();
            },
        ]);

        return view(
            'admin.consultations.show',
            compact('consultation')
        );
    }


    public function sendProposal(
        Request $request,
        Consultation $consultation
    ) {
        if (
            in_array(
                $consultation->status,
                [
                    'completed',
                    'cancelled',
                ],
                true
            )
        ) {
            return back()->withErrors([
                'proposal_text' =>
                    'A proposal cannot be sent for a completed or cancelled consultation.',
            ]);
        }

        if (
            $consultation->proposal_status
            === 'accepted'
        ) {
            return back()->withErrors([
                'proposal_text' =>
                    'The client has already accepted this proposal.',
            ]);
        }

        $validated = $request->validate([
            'proposal_text' => [
                'required',
                'string',
                'min:20',
                'max:10000',
            ],
        ]);

        DB::transaction(
            function () use (
                $request,
                $consultation,
                $validated
            ) {
                $consultation->update([
                    'proposal_text' =>
                        $validated['proposal_text'],

                    'proposal_status' =>
                        'pending',

                    'status' =>
                        'proposal_sent',
                ]);

                ConsultationUpdate::create([
                    'consultation_id' =>
                        $consultation->id,

                    'updated_by' =>
                        $request->user()->id,

                    'status' =>
                        'proposal_sent',

                    'note' =>
                        'Consultation proposal sent to the client.',
                ]);
            }
        );

        return redirect()
            ->route(
                'admin.consultations.show',
                $consultation
            )
            ->with(
                'success',
                'Consultation proposal sent successfully.'
            );
    }


    public function schedule(
        Request $request,
        Consultation $consultation
    ) {
        /*
         * Proposal must be accepted before
         * the consultation can be scheduled.
         */
        if (
            $consultation->proposal_status
            !== 'accepted'
        ) {
            return back()->withErrors([
                'scheduled_at' =>
                    'The consultation can only be scheduled after the client accepts the proposal.',
            ]);
        }

        /*
         * Completed or cancelled consultations
         * cannot be scheduled again.
         */
        if (
            in_array(
                $consultation->status,
                [
                    'completed',
                    'cancelled',
                ],
                true
            )
        ) {
            return back()->withErrors([
                'scheduled_at' =>
                    'A completed or cancelled consultation cannot be scheduled.',
            ]);
        }

        $validated = $request->validate([
            'scheduled_at' => [
                'required',
                'date',
                'after:now',
            ],
        ]);

        DB::transaction(
            function () use (
                $request,
                $consultation,
                $validated
            ) {
                $consultation->update([
                    'scheduled_at' =>
                        $validated['scheduled_at'],

                    'status' =>
                        'scheduled',
                ]);

                /*
                 * Refresh model so scheduled_at
                 * is available as a Carbon date.
                 */
                $consultation->refresh();

                ConsultationUpdate::create([
                    'consultation_id' =>
                        $consultation->id,

                    'updated_by' =>
                        $request->user()->id,

                    'status' =>
                        'scheduled',

                    'note' =>
                        'Consultation scheduled for '
                        . $consultation
                            ->scheduled_at
                            ->format('d M Y H:i')
                        . '.',
                ]);
            }
        );

        return back()->with(
            'success',
            'Consultation scheduled successfully.'
        );
    }


    public function progress(
        Request $request,
        Consultation $consultation
    ) {
        /*
         * Completed or cancelled consultations
         * cannot receive further updates.
         */
        if (
            in_array(
                $consultation->status,
                [
                    'completed',
                    'cancelled',
                ],
                true
            )
        ) {
            return back()->withErrors([
                'note' =>
                    'No further progress updates can be added to a completed or cancelled consultation.',
            ]);
        }

        /*
         * Proposal must first be accepted.
         */
        if (
            $consultation->proposal_status
            !== 'accepted'
        ) {
            return back()->withErrors([
                'note' =>
                    'Progress tracking can begin only after the proposal has been accepted.',
            ]);
        }

        $validated = $request->validate([
            'note' => [
                'required',
                'string',
                'min:3',
                'max:5000',
            ],

            'new_status' => [
                'nullable',

                Rule::in([
                    'in_progress',
                    'completed',
                    'cancelled',
                ]),
            ],
        ]);

        $newStatus =
            $validated['new_status']
            ?? null;

        /*
         * Must be scheduled before moving
         * into In Progress.
         */
        if (
            $newStatus === 'in_progress'
            &&
            !in_array(
                $consultation->status,
                [
                    'scheduled',
                    'in_progress',
                ],
                true
            )
        ) {
            return back()->withErrors([
                'new_status' =>
                    'Schedule the consultation before marking it as in progress.',
            ]);
        }

        /*
         * Consultation must be scheduled
         * or in progress before completion.
         */
        if (
            $newStatus === 'completed'
            &&
            !in_array(
                $consultation->status,
                [
                    'scheduled',
                    'in_progress',
                ],
                true
            )
        ) {
            return back()->withErrors([
                'new_status' =>
                    'The consultation must be scheduled or in progress before it can be completed.',
            ]);
        }

        DB::transaction(
            function () use (
                $request,
                $consultation,
                $validated,
                $newStatus
            ) {
                if ($newStatus) {
                    $consultation->update([
                        'status' =>
                            $newStatus,
                    ]);
                }

                /*
                 * Refresh so current status is
                 * accurate before timeline entry.
                 */
                $consultation->refresh();

                ConsultationUpdate::create([
                    'consultation_id' =>
                        $consultation->id,

                    'updated_by' =>
                        $request->user()->id,

                    'status' =>
                        $newStatus
                        ?? $consultation->status,

                    'note' =>
                        $validated['note'],
                ]);
            }
        );

        return back()->with(
            'success',
            $newStatus
                ? 'Consultation status and progress updated successfully.'
                : 'Consultation progress note added successfully.'
        );
    }
}