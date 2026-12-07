@extends('layouts.app')

@section('title', 'Dashboard - AQDesk')

@section('content')

<section class="dashboard-wrapper user-dashboard">

    <div class="container">

        {{-- =====================================================
             WELCOME
        ====================================================== --}}
        <div class="user-dashboard-welcome mb-4">

            <div>

                <span class="role-badge">

                    <i class="bi bi-person-circle me-1"
                       aria-hidden="true"></i>

                    User Account

                </span>

                <h1 class="dashboard-title h2 mt-3 mb-1">

                    <i class="bi bi-house-door me-2"
                       aria-hidden="true"></i>

                    Welcome back, {{ $user->name }}

                </h1>

                <p class="dashboard-subtitle mb-0">
                    Here's an overview of your AQDesk
                    activity and what you can do next.
                </p>

            </div>


            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route('questions.create') }}"
                   class="btn btn-aq-primary">

                    <i class="bi bi-plus-circle me-1"
                       aria-hidden="true"></i>

                    Ask Question

                </a>

                <a href="{{ route('profile.show') }}"
                   class="btn btn-aq-outline">

                    <i class="bi bi-person me-1"
                       aria-hidden="true"></i>

                    My Profile

                </a>

            </div>

        </div>


        {{-- =====================================================
             STATS
        ====================================================== --}}
        <div class="row g-3 mb-5">

            {{-- Questions --}}
            <div class="col-6 col-lg-3">

                <a href="{{ route('questions.index') }}"
                   class="dashboard-stat-link">

                    <div class="dashboard-stat-card">

                        <span class="dashboard-stat-icon">

                            <i class="bi bi-question-circle"
                               aria-hidden="true"></i>

                        </span>

                        <div>

                            <div class="dashboard-stat-value">
                                {{ $stats['questions'] }}
                            </div>

                            <div class="dashboard-stat-label">
                                My Questions
                            </div>

                        </div>

                    </div>

                </a>

            </div>


            {{-- Answers --}}
            <div class="col-6 col-lg-3">

                <div class="dashboard-stat-card">

                    <span class="dashboard-stat-icon">

                        <i class="bi bi-chat-left-text"
                           aria-hidden="true"></i>

                    </span>

                    <div>

                        <div class="dashboard-stat-value">
                            {{ $stats['answers'] }}
                        </div>

                        <div class="dashboard-stat-label">
                            My Answers
                        </div>

                    </div>

                </div>

            </div>


            {{-- Applications --}}
            <div class="col-6 col-lg-3">

                <a href="{{ route('applications.mine') }}"
                   class="dashboard-stat-link">

                    <div class="dashboard-stat-card">

                        <span class="dashboard-stat-icon">

                            <i class="bi bi-briefcase"
                               aria-hidden="true"></i>

                        </span>

                        <div>

                            <div class="dashboard-stat-value">
                                {{ $stats['applications'] }}
                            </div>

                            <div class="dashboard-stat-label">
                                Applications
                            </div>

                        </div>

                    </div>

                </a>

            </div>


            {{-- Upvotes --}}
            <div class="col-6 col-lg-3">

                <div class="dashboard-stat-card">

                    <span class="dashboard-stat-icon">

                        <i class="bi bi-hand-thumbs-up"
                           aria-hidden="true"></i>

                    </span>

                    <div>

                        <div class="dashboard-stat-value">
                            {{ $stats['upvotes'] }}
                        </div>

                        <div class="dashboard-stat-label">
                            Upvotes Received
                        </div>

                    </div>

                </div>

            </div>


            {{-- Projects --}}
            <div class="col-6 col-lg-3">

                <a href="{{ route('projects.index') }}"
                   class="dashboard-stat-link">

                    <div class="dashboard-stat-card">

                        <span class="dashboard-stat-icon">

                            <i class="bi bi-kanban"
                               aria-hidden="true"></i>

                        </span>

                        <div>

                            <div class="dashboard-stat-value">
                                {{ $stats['projects'] }}
                            </div>

                            <div class="dashboard-stat-label">
                                Projects
                            </div>

                        </div>

                    </div>

                </a>

            </div>


            {{-- Events --}}
            <div class="col-6 col-lg-3">

                <a href="{{ route('events.index') }}"
                   class="dashboard-stat-link">

                    <div class="dashboard-stat-card">

                        <span class="dashboard-stat-icon">

                            <i class="bi bi-calendar-event"
                               aria-hidden="true"></i>

                        </span>

                        <div>

                            <div class="dashboard-stat-value">
                                {{ $stats['events'] }}
                            </div>

                            <div class="dashboard-stat-label">
                                Event Registrations
                            </div>

                        </div>

                    </div>

                </a>

            </div>


            {{-- Consultations --}}
            <div class="col-6 col-lg-3">

                <a href="{{ route('consultations.index') }}"
                   class="dashboard-stat-link">

                    <div class="dashboard-stat-card">

                        <span class="dashboard-stat-icon">

                            <i class="bi bi-person-workspace"
                               aria-hidden="true"></i>

                        </span>

                        <div>

                            <div class="dashboard-stat-value">
                                {{ $stats['consultations'] }}
                            </div>

                            <div class="dashboard-stat-label">
                                Consultations
                            </div>

                        </div>

                    </div>

                </a>

            </div>


            {{-- Notifications --}}
            <div class="col-6 col-lg-3">

                <a href="{{ route('notifications.index') }}"
                   class="dashboard-stat-link">

                    <div class="dashboard-stat-card">

                        <span class="dashboard-stat-icon">

                            <i class="bi bi-bell"
                               aria-hidden="true"></i>

                        </span>

                        <div>

                            <div class="dashboard-stat-value">
                                {{ $stats['notifications'] }}
                            </div>

                            <div class="dashboard-stat-label">
                                Unread Notifications
                            </div>

                        </div>

                    </div>

                </a>

            </div>

        </div>


        {{-- =====================================================
             QUICK ACTIONS
        ====================================================== --}}
        <div class="dashboard-section-heading">

            <div>

                <span class="section-kicker">

                    <i class="bi bi-lightning-charge me-1"
                       aria-hidden="true"></i>

                    Quick Access

                </span>

                <h2 class="h3 fw-bold mb-1">

                    <i class="bi bi-grid me-2"
                       aria-hidden="true"></i>

                    What would you like to do?

                </h2>

                <p class="text-muted mb-0">
                    Jump directly to the most useful
                    AQDesk features.
                </p>

            </div>

        </div>


        <div class="row g-4 mb-5">

            {{-- Ask Question --}}
            <div class="col-md-6 col-xl">

                <a href="{{ route('questions.create') }}"
                   class="dashboard-action-card">

                    <span class="dashboard-action-icon">

                        <i class="bi bi-patch-question"
                           aria-hidden="true"></i>

                    </span>

                    <strong>
                        Ask Question
                    </strong>

                    <small>
                        Get help from the community.
                    </small>

                </a>

            </div>


            {{-- Create Project --}}
            <div class="col-md-6 col-xl">

                <a href="{{ route('projects.create') }}"
                   class="dashboard-action-card">

                    <span class="dashboard-action-icon">

                        <i class="bi bi-kanban"
                           aria-hidden="true"></i>

                    </span>

                    <strong>
                        Create Project
                    </strong>

                    <small>
                        Start a collaboration workspace.
                    </small>

                </a>

            </div>


            {{-- Events --}}
            <div class="col-md-6 col-xl">

                <a href="{{ route('events.index') }}"
                   class="dashboard-action-card">

                    <span class="dashboard-action-icon">

                        <i class="bi bi-calendar-event"
                           aria-hidden="true"></i>

                    </span>

                    <strong>
                        Browse Events
                    </strong>

                    <small>
                        Find events and webinars.
                    </small>

                </a>

            </div>


            {{-- Opportunities --}}
            <div class="col-md-6 col-xl">

                <a href="{{ route('opportunities.index') }}"
                   class="dashboard-action-card">

                    <span class="dashboard-action-icon">

                        <i class="bi bi-briefcase"
                           aria-hidden="true"></i>

                    </span>

                    <strong>
                        Find Opportunities
                    </strong>

                    <small>
                        Browse jobs and internships.
                    </small>

                </a>

            </div>


            {{-- Consultation --}}
            <div class="col-md-6 col-xl">

                <a href="{{ route('consultations.create') }}"
                   class="dashboard-action-card">

                    <span class="dashboard-action-icon">

                        <i class="bi bi-person-workspace"
                           aria-hidden="true"></i>

                    </span>

                    <strong>
                        Book Consultation
                    </strong>

                    <small>
                        Request professional guidance.
                    </small>

                </a>

            </div>

        </div>


        {{-- =====================================================
             RECENT ACTIVITY
        ====================================================== --}}
        <div class="dashboard-section-heading mb-4">

            <div>

                <span class="section-kicker">

                    <i class="bi bi-clock-history me-1"
                       aria-hidden="true"></i>

                    Activity

                </span>

                <h2 class="h3 fw-bold mb-1">
                    Recent Activity
                </h2>

                <p class="text-muted mb-0">
                    Keep track of your latest activity
                    across AQDesk.
                </p>

            </div>

        </div>


        <div class="row g-4">

            {{-- =================================================
                 QUESTIONS
            ================================================== --}}
            <div class="col-lg-6">

                <div class="dashboard-card dashboard-activity-card">

                    <div class="dashboard-card-heading">

                        <div>

                            <span class="section-kicker">

                                <i class="bi bi-people me-1"
                                   aria-hidden="true"></i>

                                Community

                            </span>

                            <h2 class="h5 fw-bold mb-0">

                                <i class="bi bi-question-circle me-1"
                                   aria-hidden="true"></i>

                                Recent Questions

                            </h2>

                        </div>


                        <a href="{{ route('questions.index') }}">

                            View All

                            <i class="bi bi-arrow-right ms-1"
                               aria-hidden="true"></i>

                        </a>

                    </div>


                    @forelse(
                        $recentQuestions
                        as $question
                    )

                        <div class="dashboard-activity-item">

                            <div>

                                <a href="{{ route(
                                        'questions.show',
                                        $question
                                    ) }}"
                                   class="dashboard-activity-title">

                                    {{ $question->title }}

                                </a>

                                <div class="small text-muted mt-1">

                                    <i class="bi bi-clock me-1"
                                       aria-hidden="true"></i>

                                    {{ $question
                                        ->created_at
                                        ->diffForHumans()
                                    }}

                                </div>

                            </div>


                            <span class="dashboard-mini-status">

                                {{ ucfirst(
                                    $question->status
                                ) }}

                            </span>

                        </div>

                    @empty

                        <div class="dashboard-empty-small">

                            <p class="text-muted mb-2">

                                <i class="bi bi-question-circle me-1"
                                   aria-hidden="true"></i>

                                You haven't asked any questions yet.

                            </p>

                            <a href="{{ route('questions.create') }}">

                                Ask your first question

                                <i class="bi bi-arrow-right ms-1"
                                   aria-hidden="true"></i>

                            </a>

                        </div>

                    @endforelse

                </div>

            </div>


            {{-- =================================================
                 APPLICATIONS
            ================================================== --}}
            <div class="col-lg-6">

                <div class="dashboard-card dashboard-activity-card">

                    <div class="dashboard-card-heading">

                        <div>

                            <span class="section-kicker">

                                <i class="bi bi-briefcase me-1"
                                   aria-hidden="true"></i>

                                Career

                            </span>

                            <h2 class="h5 fw-bold mb-0">

                                <i class="bi bi-file-earmark-person me-1"
                                   aria-hidden="true"></i>

                                Recent Applications

                            </h2>

                        </div>


                        <a href="{{ route('applications.mine') }}">

                            View All

                            <i class="bi bi-arrow-right ms-1"
                               aria-hidden="true"></i>

                        </a>

                    </div>


                    @forelse(
                        $recentApplications
                        as $application
                    )

                        <div class="dashboard-activity-item">

                            <div>

                                <strong class="dashboard-activity-title">

                                    {{ $application
                                        ->opportunity
                                        ?->title
                                        ?? 'Opportunity'
                                    }}

                                </strong>

                                <div class="small text-muted mt-1">

                                    <i class="bi bi-clock-history me-1"
                                       aria-hidden="true"></i>

                                    Updated

                                    {{ $application
                                        ->updated_at
                                        ->diffForHumans()
                                    }}

                                </div>

                            </div>


                            <span class="dashboard-mini-status">

                                {{ ucwords(
                                    str_replace(
                                        '_',
                                        ' ',
                                        $application->status
                                    )
                                ) }}

                            </span>

                        </div>

                    @empty

                        <div class="dashboard-empty-small">

                            <p class="text-muted mb-2">

                                <i class="bi bi-briefcase me-1"
                                   aria-hidden="true"></i>

                                You haven't submitted any
                                applications yet.

                            </p>

                            <a href="{{ route('opportunities.index') }}">

                                Explore opportunities

                                <i class="bi bi-arrow-right ms-1"
                                   aria-hidden="true"></i>

                            </a>

                        </div>

                    @endforelse

                </div>

            </div>


            {{-- =================================================
                 CONSULTATIONS
            ================================================== --}}
            <div class="col-lg-6">

                <div class="dashboard-card dashboard-activity-card">

                    <div class="dashboard-card-heading">

                        <div>

                            <span class="section-kicker">

                                <i class="bi bi-person-workspace me-1"
                                   aria-hidden="true"></i>

                                Consulting

                            </span>

                            <h2 class="h5 fw-bold mb-0">

                                <i class="bi bi-journal-check me-1"
                                   aria-hidden="true"></i>

                                Recent Consultations

                            </h2>

                        </div>


                        <a href="{{ route('consultations.index') }}">

                            View All

                            <i class="bi bi-arrow-right ms-1"
                               aria-hidden="true"></i>

                        </a>

                    </div>


                    @forelse(
                        $recentConsultations
                        as $consultation
                    )

                        <div class="dashboard-activity-item">

                            <div>

                                <a href="{{ route(
                                        'consultations.show',
                                        $consultation
                                    ) }}"
                                   class="dashboard-activity-title">

                                    {{ $consultation->subject }}

                                </a>

                                <div class="small text-muted mt-1">

                                    <i class="bi bi-hash"
                                       aria-hidden="true"></i>

                                    {{ $consultation->reference }}

                                </div>

                            </div>


                            <span class="dashboard-mini-status">

                                {{ ucwords(
                                    str_replace(
                                        '_',
                                        ' ',
                                        $consultation->status
                                    )
                                ) }}

                            </span>

                        </div>

                    @empty

                        <div class="dashboard-empty-small">

                            <p class="text-muted mb-2">

                                <i class="bi bi-person-workspace me-1"
                                   aria-hidden="true"></i>

                                No consultation requests yet.

                            </p>

                            <a href="{{ route('consultations.create') }}">

                                Book consultation

                                <i class="bi bi-arrow-right ms-1"
                                   aria-hidden="true"></i>

                            </a>

                        </div>

                    @endforelse

                </div>

            </div>


            {{-- =================================================
                 UPCOMING EVENT
            ================================================== --}}
            <div class="col-lg-6">

                <div class="dashboard-card dashboard-activity-card">

                    <div class="dashboard-card-heading">

                        <div>

                            <span class="section-kicker">

                                <i class="bi bi-mortarboard me-1"
                                   aria-hidden="true"></i>

                                Learning

                            </span>

                            <h2 class="h5 fw-bold mb-0">

                                <i class="bi bi-calendar-event me-1"
                                   aria-hidden="true"></i>

                                Next Registered Event

                            </h2>

                        </div>


                        <a href="{{ route('events.index') }}">

                            Browse Events

                            <i class="bi bi-arrow-right ms-1"
                               aria-hidden="true"></i>

                        </a>

                    </div>


                    @if(
                        $upcomingEventRegistration
                        &&
                        $upcomingEventRegistration->event
                    )

                        <div class="dashboard-next-event">

                            <div class="dashboard-event-date">

                                <strong>

                                    {{ $upcomingEventRegistration
                                        ->event
                                        ->starts_at
                                        ->format('d')
                                    }}

                                </strong>

                                <span>

                                    {{ strtoupper(
                                        $upcomingEventRegistration
                                            ->event
                                            ->starts_at
                                            ->format('M')
                                    ) }}

                                </span>

                            </div>


                            <div>

                                <a href="{{ route(
                                        'events.show',
                                        $upcomingEventRegistration->event
                                    ) }}"
                                   class="dashboard-activity-title">

                                    {{ $upcomingEventRegistration
                                        ->event
                                        ->title
                                    }}

                                </a>


                                <div class="small text-muted mt-2">

                                    <i class="bi bi-clock me-1"
                                       aria-hidden="true"></i>

                                    {{ $upcomingEventRegistration
                                        ->event
                                        ->starts_at
                                        ->format(
                                            'd M Y, H:i'
                                        )
                                    }}

                                </div>

                            </div>

                        </div>

                    @else

                        <div class="dashboard-empty-small">

                            <p class="text-muted mb-2">

                                <i class="bi bi-calendar-x me-1"
                                   aria-hidden="true"></i>

                                You are not registered for
                                any upcoming events.

                            </p>

                            <a href="{{ route('events.index') }}">

                                Find an event

                                <i class="bi bi-arrow-right ms-1"
                                   aria-hidden="true"></i>

                            </a>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</section>

@endsection