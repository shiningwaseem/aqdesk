<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use Illuminate\Http\Request;

class OpportunityController extends Controller
{
    public function index(Request $request)
    {
        $query = Opportunity::query()
            ->where('status', 'published')
            ->with('creator')
            ->latest();

        if ($request->filled('q')) {
            $search = trim($request->q);

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere(
                        'company_name',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'location',
                        'like',
                        '%' . $search . '%'
                    );
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $opportunities = $query
            ->paginate(10)
            ->withQueryString();

        return view(
            'opportunities.index',
            compact('opportunities')
        );
    }

    public function show(Opportunity $opportunity)
    {
        if ($opportunity->status !== 'published') {
            $user = auth()->user();

            if (!$user || !$user->isAdmin()) {
                abort(404);
            }
        }

        $existingApplication = null;

        if (auth()->check()) {
            $existingApplication = auth()
                ->user()
                ->opportunityApplications()
                ->where(
                    'opportunity_id',
                    $opportunity->id
                )
                ->first();
        }

        return view(
            'opportunities.show',
            compact(
                'opportunity',
                'existingApplication'
            )
        );
    }
}