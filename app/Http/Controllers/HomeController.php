<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Event;
use App\Models\Opportunity;
use App\Models\Announcement;

class HomeController extends Controller
{
    public function index()
    {
        $latestQuestions = Question::query()
            ->with([
                'category',
                'tags',
            ])
            ->where('status', 'published')
            ->latest()
            ->take(4)
            ->get();


        $upcomingEvents = Event::query()
            ->where('status', 'published')
            ->where(
                'starts_at',
                '>=',
                now()
            )
            ->orderBy('starts_at')
            ->take(3)
            ->get();


        $latestOpportunities = Opportunity::query()
            ->where('status', 'published')
            ->latest()
            ->take(3)
            ->get();


        $recentAnnouncements = Announcement::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->take(3)
            ->get();


        return view(
            'home',
            compact(
                'latestQuestions',
                'upcomingEvents',
                'latestOpportunities',
                'recentAnnouncements'
            )
        );
    }
}