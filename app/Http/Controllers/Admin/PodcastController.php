<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Podcast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class PodcastController extends Controller
{
    public function index()
    {
        $podcasts = Podcast::with('creator')
            ->latest()
            ->paginate(10);

        return view(
            'admin.podcasts.index',
            compact('podcasts')
        );
    }

    public function create()
    {
        return view('admin.podcasts.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatePodcast($request);

        if (
            !$request->hasFile('audio')
            &&
            empty($validated['external_url'])
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'audio' =>
                        'Please upload an audio file or provide an external podcast URL.',
                ]);
        }

        $audioPath = null;

        if ($request->hasFile('audio')) {
            $audioPath = $request
                ->file('audio')
                ->store(
                    'podcasts',
                    'local'
                );
        }

        $baseSlug = Str::slug(
            $validated['title']
        );

        if (!$baseSlug) {
            $baseSlug = 'podcast';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Podcast::where('slug', $slug)->exists()
        ) {
            $slug =
                $baseSlug . '-' . $counter;

            $counter++;
        }

        Podcast::create([
            'created_by' =>
                $request->user()->id,

            'title' =>
                $validated['title'],

            'slug' =>
                $slug,

            'description' =>
                $validated['description'],

            'audio_path' =>
                $audioPath,

            'external_url' =>
                $validated['external_url']
                    ?? null,

            'duration_minutes' =>
                $validated['duration_minutes']
                    ?? null,

            'status' =>
                $validated['status'],

            'published_at' =>
                $validated['status']
                    === 'published'
                    ? now()
                    : null,
        ]);

        return redirect()
            ->route('admin.podcasts.index')
            ->with(
                'success',
                'Podcast created successfully.'
            );
    }

    public function edit(Podcast $podcast)
    {
        return view(
            'admin.podcasts.edit',
            compact('podcast')
        );
    }

    public function update(
        Request $request,
        Podcast $podcast
    ) {
        $validated =
            $this->validatePodcast(
                $request
            );

        if (
            !$request->hasFile('audio')
            &&
            !$podcast->audio_path
            &&
            empty($validated['external_url'])
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'audio' =>
                        'Please upload an audio file or provide an external podcast URL.',
                ]);
        }

        $audioPath =
            $podcast->audio_path;

        if ($request->hasFile('audio')) {

            if (
                $podcast->audio_path
                &&
                Storage::disk('local')->exists(
                    $podcast->audio_path
                )
            ) {
                Storage::disk('local')->delete(
                    $podcast->audio_path
                );
            }

            $audioPath = $request
                ->file('audio')
                ->store(
                    'podcasts',
                    'local'
                );
        }

        $wasPublished =
            $podcast->status === 'published';

        $isPublished =
            $validated['status']
                === 'published';

        $podcast->update([
            'title' =>
                $validated['title'],

            'description' =>
                $validated['description'],

            'audio_path' =>
                $audioPath,

            'external_url' =>
                $validated['external_url']
                    ?? null,

            'duration_minutes' =>
                $validated['duration_minutes']
                    ?? null,

            'status' =>
                $validated['status'],

            'published_at' =>
                $isPublished
                    ? (
                        $wasPublished
                            ? $podcast->published_at
                            : now()
                    )
                    : null,
        ]);

        return redirect()
            ->route('admin.podcasts.index')
            ->with(
                'success',
                'Podcast updated successfully.'
            );
    }

    private function validatePodcast(
        Request $request
    ): array {
        return $request->validate([
            'title' => [
                'required',
                'string',
                'min:5',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
                'min:20',
                'max:10000',
            ],

            'audio' => [
                'nullable',

                File::types([
                    'mp3',
                    'wav',
                    'm4a',
                    'aac',
                ])->max('50mb'),
            ],

            'external_url' => [
                'nullable',
                'url',
                'max:2048',
            ],

            'duration_minutes' => [
                'nullable',
                'integer',
                'min:1',
                'max:10000',
            ],

            'status' => [
                'required',

                Rule::in([
                    'draft',
                    'published',
                ]),
            ],
        ]);
    }
}