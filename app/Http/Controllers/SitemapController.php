<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Event;
use App\Models\Opportunity;
use App\Models\Podcast;
use App\Models\Question;

class SitemapController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Static Public Pages
        |--------------------------------------------------------------------------
        */

        $staticUrls = [
            [
                'url' => route('home'),
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            [
                'url' => route('questions.index'),
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
            [
                'url' => route('events.index'),
                'changefreq' => 'daily',
                'priority' => '0.8',
            ],
            [
                'url' => route('podcasts.index'),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
            [
                'url' => route('opportunities.index'),
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
            [
                'url' => route('announcements.index'),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ],
            [
                'url' => route('about'),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ],
            [
                'url' => route('how-it-works'),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ],
            [
                'url' => route('faqs'),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ],
            [
                'url' => route('contact'),
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ],
            [
                'url' => route('privacy'),
                'changefreq' => 'yearly',
                'priority' => '0.3',
            ],
            [
                'url' => route('terms'),
                'changefreq' => 'yearly',
                'priority' => '0.3',
            ],
        ];


        /*
        |--------------------------------------------------------------------------
        | Published Questions
        |--------------------------------------------------------------------------
        */

        $questions = Question::query()
            ->where('status', 'published')
            ->latest('updated_at')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Published Events
        |--------------------------------------------------------------------------
        */

        $events = Event::query()
            ->where('status', 'published')
            ->latest('updated_at')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Published Podcasts
        |--------------------------------------------------------------------------
        */

        $podcasts = Podcast::query()
            ->where('status', 'published')
            ->latest('updated_at')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Published Opportunities
        |--------------------------------------------------------------------------
        */

        $opportunities = Opportunity::query()
            ->where('status', 'published')
            ->latest('updated_at')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Published Announcements
        |--------------------------------------------------------------------------
        */

        $announcements = Announcement::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->latest('updated_at')
            ->get();


        return response()
            ->view(
                'sitemap',
                compact(
                    'staticUrls',
                    'questions',
                    'events',
                    'podcasts',
                    'opportunities',
                    'announcements'
                )
            )
            ->header(
                'Content-Type',
                'application/xml'
            );
    }
}