<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::withCount([
            'registrations' => function ($query) {
                $query->where(
                    'status',
                    'registered'
                );
            },
        ])
            ->latest('starts_at')
            ->paginate(10);

        return view(
            'admin.events.index',
            compact('events')
        );
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateEvent(
            $request
        );

        $baseSlug = Str::slug(
            $validated['title']
        );

        if (!$baseSlug) {
            $baseSlug = 'event';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Event::where('slug', $slug)->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        Event::create([
            'created_by' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => $slug,
            'type' => $validated['type'],
            'description' => $validated['description'],

            'location' =>
                $validated['type'] === 'event'
                    ? $validated['location']
                    : null,

            'meeting_url' =>
                $validated['type'] === 'webinar'
                    ? $validated['meeting_url']
                    : null,

            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'] ?? null,
            'capacity' => $validated['capacity'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.events.index')
            ->with(
                'success',
                'Event created successfully.'
            );
    }

    public function edit(Event $event)
    {
        return view(
            'admin.events.edit',
            compact('event')
        );
    }

    public function update(
        Request $request,
        Event $event
    ) {
        $validated = $this->validateEvent(
            $request
        );

        $event->update([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'description' => $validated['description'],

            'location' =>
                $validated['type'] === 'event'
                    ? $validated['location']
                    : null,

            'meeting_url' =>
                $validated['type'] === 'webinar'
                    ? $validated['meeting_url']
                    : null,

            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'] ?? null,
            'capacity' => $validated['capacity'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.events.index')
            ->with(
                'success',
                'Event updated successfully.'
            );
    }

    private function validateEvent(
        Request $request
    ): array {
        return $request->validate([
            'title' => [
                'required',
                'string',
                'min:5',
                'max:255',
            ],

            'type' => [
                'required',
                Rule::in([
                    'event',
                    'webinar',
                ]),
            ],

            'description' => [
                'required',
                'string',
                'min:20',
                'max:10000',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
                'required_if:type,event',
            ],

            'meeting_url' => [
                'nullable',
                'url',
                'max:2048',
                'required_if:type,webinar',
            ],

            'starts_at' => [
                'required',
                'date',
            ],

            'ends_at' => [
                'nullable',
                'date',
                'after:starts_at',
            ],

            'capacity' => [
                'nullable',
                'integer',
                'min:1',
                'max:100000',
            ],

            'status' => [
                'required',
                Rule::in([
                    'draft',
                    'published',
                    'completed',
                    'cancelled',
                ]),
            ],
        ]);
    }
}