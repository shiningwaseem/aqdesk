<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::query()
            ->where('status', 'published')
            ->where('starts_at', '>=', now())
            ->withCount([
                'registrations as registered_count' => function ($query) {
                    $query->where('status', 'registered');
                },
            ]);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $events->where(function ($query) use ($search) {
                $query
                    ->where('title', 'like', '%' . $search . '%')
                    ->orWhere(
                        'description',
                        'like',
                        '%' . $search . '%'
                    );
            });
        }

        if (
            $request->filled('type')
            &&
            in_array(
                $request->type,
                ['event', 'webinar'],
                true
            )
        ) {
            $events->where(
                'type',
                $request->type
            );
        }

        $events = $events
            ->orderBy('starts_at')
            ->paginate(9)
            ->withQueryString();

        return view(
            'events.index',
            compact('events')
        );
    }

    public function show(
        Request $request,
        Event $event
    ) {
        abort_unless(
            $event->status === 'published',
            404
        );

        $event->load('creator');

        $registeredCount = $event
            ->registrations()
            ->where('status', 'registered')
            ->count();

        $registration = null;
        $isRegistered = false;

        if ($request->user()) {
            $registration = EventRegistration::where(
                'event_id',
                $event->id
            )
                ->where(
                    'user_id',
                    $request->user()->id
                )
                ->first();

            $isRegistered =
                $registration?->status === 'registered';
        }

        $isFull =
            $event->capacity !== null
            &&
            $registeredCount >= $event->capacity;

        $remainingSpots = null;

        if ($event->capacity !== null) {
            $remainingSpots = max(
                $event->capacity - $registeredCount,
                0
            );
        }

        return view(
            'events.show',
            compact(
                'event',
                'registeredCount',
                'registration',
                'isRegistered',
                'isFull',
                'remainingSpots'
            )
        );
    }
}