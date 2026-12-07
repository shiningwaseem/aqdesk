<?php

namespace App\Http\Controllers;

use App\Models\Podcast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PodcastController extends Controller
{
    public function index(Request $request)
    {
        $podcasts = Podcast::query()
            ->where(
                'status',
                'published'
            );

        if ($request->filled('search')) {

            $search = trim(
                $request->search
            );

            $podcasts->where(
                function ($query) use ($search) {

                    $query
                        ->where(
                            'title',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'description',
                            'like',
                            '%' . $search . '%'
                        );
                }
            );
        }

        $podcasts = $podcasts
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view(
            'podcasts.index',
            compact('podcasts')
        );
    }

    public function show(
        Podcast $podcast
    ) {
        abort_unless(
            $podcast->status
                === 'published',
            404
        );

        $podcast->load('creator');

        return view(
            'podcasts.show',
            compact('podcast')
        );
    }

    public function media(
        Podcast $podcast
    ) {
        abort_unless(
            $podcast->status
                === 'published',
            404
        );

        abort_unless(
            $podcast->audio_path,
            404
        );

        abort_unless(
            Storage::disk('local')
                ->exists(
                    $podcast->audio_path
                ),
            404
        );

        return Storage::disk('local')
            ->response(
                $podcast->audio_path
            );
    }
}