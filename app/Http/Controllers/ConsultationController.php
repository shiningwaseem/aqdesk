<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\ConsultationUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $consultations = $request
            ->user()
            ->consultations()
            ->latest()
            ->paginate(10);

        return view(
            'consultations.index',
            compact('consultations')
        );
    }

    public function create()
    {
        return view('consultations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => [
                'required',
                'string',
                'min:5',
                'max:255',
            ],

            'details' => [
                'required',
                'string',
                'min:20',
                'max:10000',
            ],

            'preferred_at' => [
                'nullable',
                'date',
                'after:now',
            ],
        ]);

        $consultation = DB::transaction(
            function () use ($request, $validated) {

                $nextNumber =
                    (Consultation::max('id') ?? 0) + 1;

                $reference = sprintf(
                    'AQ-CONS-%06d',
                    $nextNumber
                );

                while (
                    Consultation::where(
                        'reference',
                        $reference
                    )->exists()
                ) {
                    $nextNumber++;

                    $reference = sprintf(
                        'AQ-CONS-%06d',
                        $nextNumber
                    );
                }

                $consultation =
                    Consultation::create([
                        'reference' => $reference,

                        'user_id' =>
                            $request->user()->id,

                        'subject' =>
                            $validated['subject'],

                        'details' =>
                            $validated['details'],

                        'preferred_at' =>
                            $validated['preferred_at']
                                ?? null,

                        'proposal_status' =>
                            'none',

                        'status' =>
                            'requested',
                    ]);

                ConsultationUpdate::create([
                    'consultation_id' =>
                        $consultation->id,

                    'updated_by' =>
                        $request->user()->id,

                    'status' =>
                        'requested',

                    'note' =>
                        'Consultation request submitted.',
                ]);

                return $consultation;
            }
        );

        return redirect()
            ->route(
                'consultations.show',
                $consultation
            )
            ->with(
                'success',
                'Consultation request submitted successfully.'
            );
    }

    public function show(
        Request $request,
        Consultation $consultation
    ) {
        abort_unless(
            $consultation->user_id
                === $request->user()->id,
            403
        );

        $consultation->load([
            'user',

            'updates' => function ($query) {
                $query
                    ->with('updater')
                    ->oldest();
            },
        ]);

        return view(
            'consultations.show',
            compact('consultation')
        );
    }

    public function acceptProposal(
        Request $request,
        Consultation $consultation
    ) {
        $this->authorizeOwner(
            $request,
            $consultation
        );

        if (
            $consultation->proposal_status
            !== 'pending'
        ) {
            return back()->withErrors([
                'proposal' =>
                    'This proposal is no longer awaiting a decision.',
            ]);
        }

        DB::transaction(
            function () use (
                $request,
                $consultation
            ) {
                $consultation->update([
                    'proposal_status' =>
                        'accepted',
                ]);

                ConsultationUpdate::create([
                    'consultation_id' =>
                        $consultation->id,

                    'updated_by' =>
                        $request->user()->id,

                    'status' =>
                        'proposal_accepted',

                    'note' =>
                        'Client accepted the consultation proposal.',
                ]);
            }
        );

        return back()->with(
            'success',
            'Consultation proposal accepted successfully.'
        );
    }

    public function rejectProposal(
        Request $request,
        Consultation $consultation
    ) {
        $this->authorizeOwner(
            $request,
            $consultation
        );

        if (
            $consultation->proposal_status
            !== 'pending'
        ) {
            return back()->withErrors([
                'proposal' =>
                    'This proposal is no longer awaiting a decision.',
            ]);
        }

        DB::transaction(
            function () use (
                $request,
                $consultation
            ) {
                $consultation->update([
                    'proposal_status' =>
                        'rejected',
                ]);

                ConsultationUpdate::create([
                    'consultation_id' =>
                        $consultation->id,

                    'updated_by' =>
                        $request->user()->id,

                    'status' =>
                        'proposal_rejected',

                    'note' =>
                        'Client rejected the consultation proposal.',
                ]);
            }
        );

        return back()->with(
            'success',
            'Consultation proposal rejected.'
        );
    }

    private function authorizeOwner(
        Request $request,
        Consultation $consultation
    ): void {
        abort_unless(
            $consultation->user_id
                === $request->user()->id,
            403
        );
    }
}