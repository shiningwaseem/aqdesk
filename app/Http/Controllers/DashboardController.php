<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Answer;
use App\Models\AnswerVote;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\Opportunity;
use App\Models\Podcast;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | Admin Dashboard
        |--------------------------------------------------------------------------
        */

        if ($user->isAdmin()) {

            /*
             * Main dashboard statistics.
             */
            $stats = [
                'users' => User::count(),

                'questions' => Question::count(),

                'answers' => Answer::count(),

                'opportunities' => Opportunity::count(),

                'contact_messages' => ContactMessage::count(),

                'new_contact_messages' => ContactMessage::where(
                    'status',
                    'new'
                )->count(),
            ];


            /*
            |--------------------------------------------------------------------------
            | Chart 1 — Platform Overview
            |--------------------------------------------------------------------------
            */

            $platformOverview = [
                'labels' => [
                    'Users',
                    'Questions',
                    'Answers',
                    'Opportunities',
                    'Contact Messages',
                ],

                'values' => [
                    $stats['users'],
                    $stats['questions'],
                    $stats['answers'],
                    $stats['opportunities'],
                    $stats['contact_messages'],
                ],
            ];


            /*
            |--------------------------------------------------------------------------
            | Chart 2 — Published Content Distribution
            |--------------------------------------------------------------------------
            |
            | Only content currently published/public on AQDesk is included.
            |
            */

            $contentDistribution = [
                'labels' => [
                    'Questions',
                    'Events',
                    'Podcasts',
                    'Opportunities',
                    'Announcements',
                ],

                'values' => [
                    Question::where(
                        'status',
                        'published'
                    )->count(),

                    Event::where(
                        'status',
                        'published'
                    )->count(),

                    Podcast::where(
                        'status',
                        'published'
                    )->count(),

                    Opportunity::where(
                        'status',
                        'published'
                    )->count(),

                    Announcement::where(
                        'status',
                        'published'
                    )
                        ->whereNotNull(
                            'published_at'
                        )
                        ->count(),
                ],
            ];


            /*
            |--------------------------------------------------------------------------
            | Chart 3 — Platform Growth (Last 6 Months)
            |--------------------------------------------------------------------------
            */

            $growthLabels = [];
            $growthUsers = [];
            $growthQuestions = [];

            for ($monthsAgo = 5; $monthsAgo >= 0; $monthsAgo--) {

                $month = now()
                    ->startOfMonth()
                    ->subMonths($monthsAgo);

                $monthStart = $month->copy()
                    ->startOfMonth();

                $monthEnd = $month->copy()
                    ->endOfMonth();


                /*
                 * Example:
                 * Mar 2026, Apr 2026, etc.
                 */
                $growthLabels[] =
                    $month->format('M Y');


                /*
                 * Users registered during this month.
                 */
                $growthUsers[] = User::whereBetween(
                    'created_at',
                    [
                        $monthStart,
                        $monthEnd,
                    ]
                )->count();


                /*
                 * Questions created during this month.
                 */
                $growthQuestions[] =
                    Question::whereBetween(
                        'created_at',
                        [
                            $monthStart,
                            $monthEnd,
                        ]
                    )->count();
            }


            $platformGrowth = [
                'labels' => $growthLabels,

                'users' => $growthUsers,

                'questions' => $growthQuestions,
            ];


            /*
            |--------------------------------------------------------------------------
            | Complete Admin Chart Data
            |--------------------------------------------------------------------------
            */

            $chartData = [
                'overview' =>
                    $platformOverview,

                'distribution' =>
                    $contentDistribution,

                'growth' =>
                    $platformGrowth,
            ];


            return view(
                'dashboard.admin',
                compact(
                    'user',
                    'stats',
                    'chartData'
                )
            );
        }


        /*
        |--------------------------------------------------------------------------
        | User Dashboard Stats
        |--------------------------------------------------------------------------
        */

        $ownedProjectsCount = $user
            ->ownedProjects()
            ->count();

        $collaborationProjectsCount = $user
            ->collaborationProjects()
            ->wherePivot(
                'status',
                'accepted'
            )
            ->count();


        $stats = [
            'questions' => $user
                ->questions()
                ->count(),

            'answers' => $user
                ->answers()
                ->count(),

            'applications' => $user
                ->opportunityApplications()
                ->count(),

            'upvotes' => AnswerVote::whereHas(
                'answer',
                function ($query) use ($user) {
                    $query->where(
                        'user_id',
                        $user->id
                    );
                }
            )->count(),

            'projects' =>
                $ownedProjectsCount
                +
                $collaborationProjectsCount,

            'events' => $user
                ->eventRegistrations()
                ->where(
                    'status',
                    'registered'
                )
                ->count(),

            'consultations' => $user
                ->consultations()
                ->count(),

            'notifications' => $user
                ->unreadNotifications()
                ->count(),
        ];


        /*
        |--------------------------------------------------------------------------
        | Recent Activity
        |--------------------------------------------------------------------------
        */

        $recentQuestions = $user
            ->questions()
            ->latest()
            ->take(3)
            ->get();


        $recentApplications = $user
            ->opportunityApplications()
            ->with('opportunity')
            ->latest()
            ->take(3)
            ->get();


        $recentConsultations = $user
            ->consultations()
            ->latest()
            ->take(3)
            ->get();


        $upcomingEventRegistration = $user
            ->eventRegistrations()
            ->with('event')
            ->where(
                'status',
                'registered'
            )
            ->whereHas(
                'event',
                function ($query) {
                    $query
                        ->where(
                            'status',
                            'published'
                        )
                        ->where(
                            'starts_at',
                            '>=',
                            now()
                        );
                }
            )
            ->get()
            ->sortBy(
                fn ($registration) =>
                    $registration
                        ->event
                        ->starts_at
            )
            ->first();


        return view(
            'dashboard.user',
            compact(
                'user',
                'stats',
                'recentQuestions',
                'recentApplications',
                'recentConsultations',
                'upcomingEventRegistration'
            )
        );
    }
}