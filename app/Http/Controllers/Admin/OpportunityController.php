<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OpportunityController extends Controller
{
    public function index()
    {
        $opportunities = Opportunity::withCount([
            'applications' => function ($query) {
                $query->where(
                    'status',
                    '!=',
                    'draft'
                );
            },
        ])
            ->latest()
            ->paginate(10);

        return view(
            'admin.opportunities.index',
            compact('opportunities')
        );
    }

    public function create()
    {
        return view(
            'admin.opportunities.create'
        );
    }

    public function store(Request $request)
    {
        $validated = $this->validateOpportunity(
            $request
        );

        Opportunity::create([
            'created_by' => $request->user()->id,
            ...$validated,
        ]);

        return redirect()
            ->route('admin.opportunities.index')
            ->with(
                'success',
                'Opportunity created successfully.'
            );
    }

    public function edit(
        Opportunity $opportunity
    ) {
        return view(
            'admin.opportunities.edit',
            compact('opportunity')
        );
    }

    public function update(
        Request $request,
        Opportunity $opportunity
    ) {
        $validated = $this->validateOpportunity(
            $request
        );

        $opportunity->update($validated);

        return redirect()
            ->route('admin.opportunities.index')
            ->with(
                'success',
                'Opportunity updated successfully.'
            );
    }

    private function validateOpportunity(
        Request $request
    ): array {
        return $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'company_name' => [
                'required',
                'string',
                'max:255',
            ],

            'type' => [
                'required',
                Rule::in([
                    'job',
                    'internship',
                ]),
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
                'max:10000',
            ],

            'requirements' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'deadline' => [
                'nullable',
                'date',
            ],

            'status' => [
                'required',
                Rule::in([
                    'draft',
                    'published',
                    'closed',
                ]),
            ],
        ]);
    }
}