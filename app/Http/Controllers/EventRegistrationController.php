<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventRegistrationController extends Controller
{
    public function index(Request $request)
    {
        $registrations = $request
            ->user()
            ->eventRegistrations()
            ->with('event')
            ->latest('registered_at')
            ->paginate(10);

        return view(
            'events.my-events',
            compact('registrations')
        );
    }

    public function store(
        Request $request,
        Event $event
    ) {
        $result = DB::transaction(
            function () use ($request, $event) {

                /*
                 * Lock event row while checking capacity
                 * and creating registration.
                 */
                $lockedEvent = Event::whereKey(
                    $event->id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $lockedEvent->status
                    !== 'published'
                ) {
                    return [
                        'error' =>
                            'Registration is not available for this event.',
                    ];
                }

                if (
                    $lockedEvent->starts_at->isPast()
                ) {
                    return [
                        'error' =>
                            'Registration has closed because this event has already started.',
                    ];
                }

                $registration =
                    EventRegistration::where(
                        'event_id',
                        $lockedEvent->id
                    )
                        ->where(
                            'user_id',
                            $request->user()->id
                        )
                        ->first();

                if (
                    $registration
                    &&
                    $registration->status
                        === 'registered'
                ) {
                    return [
                        'error' =>
                            'You are already registered for this event.',
                    ];
                }

                $registeredCount =
                    EventRegistration::where(
                        'event_id',
                        $lockedEvent->id
                    )
                        ->where(
                            'status',
                            'registered'
                        )
                        ->count();

                if (
                    $lockedEvent->capacity !== null
                    &&
                    $registeredCount
                        >= $lockedEvent->capacity
                ) {
                    return [
                        'error' =>
                            'This event has reached its maximum capacity.',
                    ];
                }

                if ($registration) {
                    $registration->update([
                        'status' => 'registered',
                        'registered_at' => now(),
                    ]);
                } else {
                    EventRegistration::create([
                        'event_id' =>
                            $lockedEvent->id,

                        'user_id' =>
                            $request->user()->id,

                        'status' =>
                            'registered',

                        'registered_at' =>
                            now(),
                    ]);
                }

                return [
                    'success' => true,
                ];
            }
        );

        if (isset($result['error'])) {
            return back()->withErrors([
                'registration' =>
                    $result['error'],
            ]);
        }

        return back()->with(
            'success',
            'You have registered for the event successfully.'
        );
    }

    public function cancel(
        Request $request,
        Event $event
    ) {
        $registration =
            EventRegistration::where(
                'event_id',
                $event->id
            )
                ->where(
                    'user_id',
                    $request->user()->id
                )
                ->where(
                    'status',
                    'registered'
                )
                ->first();

        if (!$registration) {
            return back()->withErrors([
                'registration' =>
                    'You do not have an active registration for this event.',
            ]);
        }

        $registration->update([
            'status' => 'cancelled',
        ]);

        return back()->with(
            'success',
            'Your event registration has been cancelled.'
        );
    }
}