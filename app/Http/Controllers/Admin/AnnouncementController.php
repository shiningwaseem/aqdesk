<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $announcements = Announcement::query()
            ->with('creator');

        if ($request->filled('search')) {
            $search = trim($request->search);

            $announcements->where(function ($query) use ($search) {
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
            });
        }

        if (
            $request->filled('status')
            &&
            in_array(
                $request->status,
                ['draft', 'published'],
                true
            )
        ) {
            $announcements->where(
                'status',
                $request->status
            );
        }

        $announcements = $announcements
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.announcements.index',
            compact('announcements')
        );
    }


    public function create()
    {
        return view(
            'admin.announcements.create'
        );
    }


    public function store(Request $request)
    {
        $validated = $this->validateAnnouncement(
            $request
        );

        $baseSlug = Str::slug(
            $validated['title']
        );

        if (!$baseSlug) {
            $baseSlug = 'announcement';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Announcement::where(
                'slug',
                $slug
            )->exists()
        ) {
            $slug =
                $baseSlug . '-' . $counter;

            $counter++;
        }

        $announcement = Announcement::create([
            'created_by' =>
                $request->user()->id,

            'title' =>
                $validated['title'],

            'slug' =>
                $slug,

            'body' =>
                $validated['body'],

            'status' =>
                $validated['status'],

            'published_at' =>
                $validated['status'] === 'published'
                    ? now()
                    : null,
        ]);

        /*
         * If announcement is created
         * directly as Published,
         * create notifications for users.
         */
        if (
            $announcement->status
            === 'published'
        ) {
            $this->syncNotifications(
                $announcement,
                true
            );
        }

        return redirect()
            ->route(
                'admin.announcements.index'
            )
            ->with(
                'success',
                'Announcement created successfully.'
            );
    }


    public function edit(
        Announcement $announcement
    ) {
        return view(
            'admin.announcements.edit',
            compact('announcement')
        );
    }


    public function update(
        Request $request,
        Announcement $announcement
    ) {
        $validated = $this->validateAnnouncement(
            $request
        );

        $wasPublished =
            $announcement->status
            === 'published';

        $willBePublished =
            $validated['status']
            === 'published';

        $publishedAt = null;

        /*
         * If it stays published,
         * preserve original published date.
         *
         * If Draft -> Published,
         * use current date/time.
         */
        if ($willBePublished) {
            $publishedAt =
                $wasPublished
                    ? $announcement->published_at
                    : now();
        }

        $announcement->update([
            'title' =>
                $validated['title'],

            'body' =>
                $validated['body'],

            'status' =>
                $validated['status'],

            'published_at' =>
                $publishedAt,
        ]);

        /*
         * Draft -> Published
         *
         * Create notifications.
         * Existing matching notifications,
         * if any, become unread again.
         */
        if (
            !$wasPublished
            &&
            $willBePublished
        ) {
            $this->syncNotifications(
                $announcement,
                true
            );
        }

        /*
         * Published -> Published
         *
         * Update notification title/message.
         * Do not reset notifications already read.
         */
        if (
            $wasPublished
            &&
            $willBePublished
        ) {
            $this->syncNotifications(
                $announcement,
                false
            );
        }

        /*
         * Published -> Draft
         *
         * Announcement is no longer public,
         * so remove associated notifications.
         */
        if (
            $wasPublished
            &&
            !$willBePublished
        ) {
            $this->removeNotifications(
                $announcement
            );
        }

        return redirect()
            ->route(
                'admin.announcements.index'
            )
            ->with(
                'success',
                'Announcement updated successfully.'
            );
    }


    private function syncNotifications(
        Announcement $announcement,
        bool $markUnread
    ): void {
        $url =
            '/announcements/'
            . $announcement->slug;

        /*
         * Convert announcement content
         * into a clean short notification message.
         */
        $plainBody = trim(
            preg_replace(
                '/\s+/',
                ' ',
                strip_tags(
                    $announcement->body
                )
            )
        );

        $message = Str::limit(
            $plainBody,
            180
        );

        /*
         * Process users in small chunks.
         */
        User::query()
            ->select('id')
            ->chunkById(
                200,
                function ($users) use (
                    $announcement,
                    $url,
                    $message,
                    $markUnread
                ) {
                    foreach ($users as $user) {

                        /*
                         * Find existing notification
                         * instead of creating duplicates.
                         */
                        $notification =
                            UserNotification::firstOrNew([
                                'user_id' =>
                                    $user->id,

                                'type' =>
                                    'announcement',

                                'url' =>
                                    $url,
                            ]);

                        $isNew =
                            !$notification->exists;

                        $notification->title =
                            $announcement->title;

                        $notification->message =
                            $message;

                        /*
                         * New notification = unread.
                         *
                         * Republished notification = unread.
                         *
                         * Normal Published -> Published edit
                         * preserves existing read status.
                         */
                        if (
                            $markUnread
                            ||
                            $isNew
                        ) {
                            $notification->read_at =
                                null;
                        }

                        $notification->save();
                    }
                }
            );
    }


    private function removeNotifications(
        Announcement $announcement
    ): void {
        UserNotification::where(
            'type',
            'announcement'
        )
            ->where(
                'url',
                '/announcements/'
                . $announcement->slug
            )
            ->delete();
    }


    private function validateAnnouncement(
        Request $request
    ): array {
        return $request->validate([
            'title' => [
                'required',
                'string',
                'min:5',
                'max:255',
            ],

            'body' => [
                'required',
                'string',
                'min:20',
                'max:20000',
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