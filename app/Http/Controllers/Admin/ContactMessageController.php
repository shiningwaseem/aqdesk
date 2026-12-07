<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactMessageController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Contact Messages Listing
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = ContactMessage::with('user')
            ->latest();

        /*
         * Search by sender name, email or subject.
         */
        if ($request->filled('q')) {

            $search = trim($request->q);

            $query->where(function ($q) use ($search) {

                $q->where(
                    'name',
                    'like',
                    '%' . $search . '%'
                )
                ->orWhere(
                    'email',
                    'like',
                    '%' . $search . '%'
                )
                ->orWhere(
                    'subject',
                    'like',
                    '%' . $search . '%'
                );

            });
        }

        /*
         * Status filter.
         */
        if (
            $request->filled('status') &&
            in_array(
                $request->status,
                ['new', 'read', 'resolved'],
                true
            )
        ) {
            $query->where(
                'status',
                $request->status
            );
        }

        $messages = $query
            ->paginate(10)
            ->withQueryString();

        /*
         * Useful status counts for admin overview.
         */
        $statusCounts = [
            'all' => ContactMessage::count(),

            'new' => ContactMessage::where(
                'status',
                'new'
            )->count(),

            'read' => ContactMessage::where(
                'status',
                'read'
            )->count(),

            'resolved' => ContactMessage::where(
                'status',
                'resolved'
            )->count(),
        ];

        return view(
            'admin.contact-messages.index',
            compact(
                'messages',
                'statusCounts'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | View Contact Message
    |--------------------------------------------------------------------------
    */

    public function show(ContactMessage $contactMessage)
    {
        /*
         * Opening a new message automatically marks it as read.
         */
        if ($contactMessage->status === 'new') {

            $contactMessage->update([
                'status' => 'read',
            ]);
        }

        $contactMessage->load('user');

        return view(
            'admin.contact-messages.show',
            compact('contactMessage')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Update Status
    |--------------------------------------------------------------------------
    */

    public function updateStatus(
        Request $request,
        ContactMessage $contactMessage
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'read',
                    'resolved',
                ]),
            ],
        ]);

        $contactMessage->update([
            'status' => $validated['status'],
        ]);

        $message = match ($validated['status']) {

            'resolved' =>
                'Contact message marked as resolved.',

            default =>
                'Contact message marked as read.',
        };

        return back()->with(
            'success',
            $message
        );
    }
}