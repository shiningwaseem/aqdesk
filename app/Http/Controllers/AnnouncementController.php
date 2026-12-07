<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $announcements = Announcement::query()
            ->where('status', 'published')
            ->whereNotNull('published_at');

        if ($request->filled('search')) {
            $search = trim($request->search);

            $announcements->where(
                function ($query) use ($search) {
                    $query
                        ->where(
                            'title',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'body',
                            'like',
                            '%' . $search . '%'
                        );
                }
            );
        }

        $announcements = $announcements
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        return view(
            'announcements.index',
            compact('announcements')
        );
    }

    public function show(
        Announcement $announcement
    ) {
        abort_unless(
            $announcement->status === 'published'
            && $announcement->published_at !== null,
            404
        );

        $announcement->load('creator');

        return view(
            'announcements.show',
            compact('announcement')
        );
    }
}