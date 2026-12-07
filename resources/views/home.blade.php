@extends('layouts.app')

@section('title', 'AQDesk - Knowledge Sharing Community')

@section(
    'meta_description',
    'AQDesk is a knowledge-sharing community where students, educators, researchers and professionals can ask questions, collaborate, discover events and explore opportunities.'
)

@section('content')


{{-- =========================================================
     HERO
========================================================= --}}

<section class="hero-section">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-7">

                <span class="hero-label">

                    <i class="bi bi-people me-1"
                       aria-hidden="true"></i>

                    Technology Knowledge Community

                </span>


                <h1 class="hero-title">

                    Ask questions.
                    Share knowledge.
                    Grow together.

                </h1>


                <p class="hero-text mt-4">

                    AQDesk is a digital community for students,
                    educators, researchers and technology professionals
                    to exchange knowledge, collaborate and explore
                    professional opportunities.

                </p>


                <div class="d-flex flex-wrap gap-3 mt-4">

                    @guest

                        <a href="{{ route('register') }}"
                           class="btn btn-aq-primary btn-lg px-4">

                            <i class="bi bi-person-plus me-1"
                               aria-hidden="true"></i>

                            Join AQDesk

                        </a>


                        <a href="{{ route('login') }}"
                           class="btn btn-aq-outline btn-lg px-4">

                            <i class="bi bi-box-arrow-in-right me-1"
                               aria-hidden="true"></i>

                            Sign In

                        </a>

                    @else

                        <a href="{{ route('dashboard') }}"
                           class="btn btn-aq-primary btn-lg px-4">

                            <i class="bi bi-speedometer2 me-1"
                               aria-hidden="true"></i>

                            Open Dashboard

                        </a>

                    @endguest

                </div>

            </div>


            <div class="col-lg-5">

                <div class="hero-panel">

                    <div class="mb-4">

                        <small class="text-uppercase
                                      text-muted
                                      fw-bold
                                      home-preview-label">

                            <i class="bi bi-chat-square-text me-1"
                               aria-hidden="true"></i>

                            Community Preview

                        </small>


                        <h2 class="h4 fw-bold mt-2 mb-0">
                            Explore technology discussions
                        </h2>

                    </div>


                    <div class="hero-question">

                        <div class="home-preview-question-icon"
                             aria-hidden="true">

                            <i class="bi bi-question-circle"></i>

                        </div>


                        <div>

                            <strong>
                                How does Laravel middleware work?
                            </strong>


                            <div class="home-preview-topics">

                                <span>
                                    <i class="bi bi-tag"
                                       aria-hidden="true"></i>
                                    Laravel
                                </span>

                                <span>
                                    <i class="bi bi-tag"
                                       aria-hidden="true"></i>
                                    PHP
                                </span>

                                <span>
                                    <i class="bi bi-tag"
                                       aria-hidden="true"></i>
                                    Web Development
                                </span>

                            </div>

                        </div>

                    </div>


                    <div class="hero-question">

                        <div class="home-preview-question-icon"
                             aria-hidden="true">

                            <i class="bi bi-question-circle"></i>

                        </div>


                        <div>

                            <strong>

                                What is the difference between AI
                                and Machine Learning?

                            </strong>


                            <div class="home-preview-topics">

                                <span>
                                    <i class="bi bi-tag"
                                       aria-hidden="true"></i>
                                    Artificial Intelligence
                                </span>

                                <span>
                                    <i class="bi bi-tag"
                                       aria-hidden="true"></i>
                                    ML
                                </span>

                            </div>

                        </div>

                    </div>


                    <div class="hero-question">

                        <div class="home-preview-question-icon"
                             aria-hidden="true">

                            <i class="bi bi-question-circle"></i>

                        </div>


                        <div>

                            <strong>
                                Best practices for MySQL database design?
                            </strong>


                            <div class="home-preview-topics">

                                <span>
                                    <i class="bi bi-tag"
                                       aria-hidden="true"></i>
                                    MySQL
                                </span>

                                <span>
                                    <i class="bi bi-tag"
                                       aria-hidden="true"></i>
                                    Database
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =========================================================
     CORE FEATURES
========================================================= --}}

<section class="feature-section" id="features">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-kicker">
                Explore AQDesk
            </span>


            <h2 class="fw-bold">
                One Platform for Learning and Opportunity
            </h2>


            <p class="text-muted">
                Core AQDesk services in one centralized community.
            </p>

        </div>


        <div class="row g-4">

            {{-- Q&A --}}
            <div class="col-md-6 col-lg-4">

                <div class="feature-card">

                    <div class="feature-icon
                                home-feature-icon">

                        <i class="bi bi-chat-square-text"
                           aria-hidden="true"></i>

                    </div>


                    <h3 class="h5 fw-bold">
                        Community Q&A
                    </h3>


                    <p class="text-muted mb-0">

                        Ask technical questions, publish answers,
                        organize discussions with tags and upvote
                        useful responses.

                    </p>

                </div>

            </div>


            {{-- Jobs --}}
            <div class="col-md-6 col-lg-4">

                <div class="feature-card">

                    <div class="feature-icon
                                home-feature-icon">

                        <i class="bi bi-briefcase"
                           aria-hidden="true"></i>

                    </div>


                    <h3 class="h5 fw-bold">
                        Jobs & Opportunities
                    </h3>


                    <p class="text-muted mb-0">

                        Discover jobs and internships and submit
                        applications directly through AQDesk.

                    </p>

                </div>

            </div>


            {{-- Community --}}
            <div class="col-md-6 col-lg-4">

                <div class="feature-card">

                    <div class="feature-icon
                                home-feature-icon">

                        <i class="bi bi-people"
                           aria-hidden="true"></i>

                    </div>


                    <h3 class="h5 fw-bold">
                        Professional Community
                    </h3>


                    <p class="text-muted mb-0">

                        Build your profile and interact with students,
                        researchers, educators and technology
                        professionals.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =========================================================
     ABOUT PREVIEW
========================================================= --}}

<section class="home-info-section">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <span class="section-kicker">
                    About AQDesk
                </span>


                <h2 class="section-heading">

                    Knowledge, Collaboration and
                    Professional Growth in One Place

                </h2>


                <p class="text-muted">

                    AQDesk brings students, educators, researchers
                    and professionals together in a community where
                    people can exchange knowledge, collaborate on
                    projects and discover new opportunities.

                </p>


                <p class="text-muted">

                    Whether you want to solve a technical problem,
                    contribute your expertise, work with other
                    community members or develop your career,
                    AQDesk gives you the tools to participate.

                </p>


                <a href="{{ route('about') }}"
                   class="btn btn-aq-outline">

                    <i class="bi bi-info-circle me-1"
                       aria-hidden="true"></i>

                    Learn More About AQDesk

                </a>

            </div>


            <div class="col-lg-6">

                <div class="home-about-grid">

                    {{-- Share Knowledge --}}
                    <div class="home-mini-card">

                        <div class="home-mini-icon
                                    home-mini-icon-modern">

                            <i class="bi bi-chat-square-text"
                               aria-hidden="true"></i>

                        </div>


                        <h3 class="h5 fw-bold">
                            Share Knowledge
                        </h3>


                        <p class="text-muted mb-0">

                            Ask questions, publish answers and
                            learn from the AQDesk community.

                        </p>

                    </div>


                    {{-- Collaboration --}}
                    <div class="home-mini-card">

                        <div class="home-mini-icon
                                    home-mini-icon-modern">

                            <i class="bi bi-kanban"
                               aria-hidden="true"></i>

                        </div>


                        <h3 class="h5 fw-bold">
                            Collaborate
                        </h3>


                        <p class="text-muted mb-0">

                            Create project spaces, invite collaborators
                            and exchange files and feedback.

                        </p>

                    </div>


                    {{-- Learning --}}
                    <div class="home-mini-card">

                        <div class="home-mini-icon
                                    home-mini-icon-modern">

                            <i class="bi bi-mortarboard"
                               aria-hidden="true"></i>

                        </div>


                        <h3 class="h5 fw-bold">
                            Keep Learning
                        </h3>


                        <p class="text-muted mb-0">

                            Discover events, webinars, podcasts
                            and educational activities.

                        </p>

                    </div>


                    {{-- Career --}}
                    <div class="home-mini-card">

                        <div class="home-mini-icon
                                    home-mini-icon-modern">

                            <i class="bi bi-briefcase"
                               aria-hidden="true"></i>

                        </div>


                        <h3 class="h5 fw-bold">
                            Grow Your Career
                        </h3>


                        <p class="text-muted mb-0">

                            Explore jobs, internships and
                            professional consulting services.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =========================================================
     HOW IT WORKS PREVIEW
========================================================= --}}

<section class="home-info-section home-section-soft">

    <div class="container">

        <div class="text-center home-section-heading">

            <span class="section-kicker">
                How It Works
            </span>


            <h2 class="section-heading">
                Get Started with AQDesk
            </h2>


            <p class="text-muted mx-auto mb-0">

                Join the community and start learning,
                contributing and collaborating in just a few steps.

            </p>

        </div>


        <div class="row g-4">

            {{-- Step 1 --}}
            <div class="col-md-6 col-xl-3">

                <div class="home-step-card">

                    <div class="home-step-top">

                        <span class="home-step-number">
                            01
                        </span>


                        <span class="home-step-icon"
                              aria-hidden="true">

                            <i class="bi bi-person-plus"></i>

                        </span>

                    </div>


                    <h3 class="h5 fw-bold">
                        Create Your Account
                    </h3>


                    <p class="text-muted mb-0">

                        Register with AQDesk and build your
                        personal community profile.

                    </p>

                </div>

            </div>


            {{-- Step 2 --}}
            <div class="col-md-6 col-xl-3">

                <div class="home-step-card">

                    <div class="home-step-top">

                        <span class="home-step-number">
                            02
                        </span>


                        <span class="home-step-icon"
                              aria-hidden="true">

                            <i class="bi bi-chat-dots"></i>

                        </span>

                    </div>


                    <h3 class="h5 fw-bold">
                        Ask & Answer
                    </h3>


                    <p class="text-muted mb-0">

                        Ask questions, publish helpful answers
                        and participate in community discussions.

                    </p>

                </div>

            </div>


            {{-- Step 3 --}}
            <div class="col-md-6 col-xl-3">

                <div class="home-step-card">

                    <div class="home-step-top">

                        <span class="home-step-number">
                            03
                        </span>


                        <span class="home-step-icon"
                              aria-hidden="true">

                            <i class="bi bi-people"></i>

                        </span>

                    </div>


                    <h3 class="h5 fw-bold">
                        Collaborate
                    </h3>


                    <p class="text-muted mb-0">

                        Create project spaces and work together
                        with other AQDesk members.

                    </p>

                </div>

            </div>


            {{-- Step 4 --}}
            <div class="col-md-6 col-xl-3">

                <div class="home-step-card">

                    <div class="home-step-top">

                        <span class="home-step-number">
                            04
                        </span>


                        <span class="home-step-icon"
                              aria-hidden="true">

                            <i class="bi bi-graph-up-arrow"></i>

                        </span>

                    </div>


                    <h3 class="h5 fw-bold">
                        Discover & Grow
                    </h3>


                    <p class="text-muted mb-0">

                        Explore events, jobs, internships,
                        podcasts and consultation opportunities.

                    </p>

                </div>

            </div>

        </div>


        <div class="text-center mt-5">

            <a href="{{ route('how-it-works') }}"
               class="btn btn-aq-primary px-4">

                <i class="bi bi-diagram-3 me-1"
                   aria-hidden="true"></i>

                See How AQDesk Works

            </a>

        </div>

    </div>

</section>



{{-- =========================================================
     LATEST QUESTIONS
========================================================= --}}

<section class="home-dynamic-section">

    <div class="container">

        <div class="home-section-top">

            <div>

                <span class="section-kicker">
                    Community Knowledge
                </span>


                <h2 class="section-heading mb-2">

                    <i class="bi bi-question-circle
                              home-section-title-icon"
                       aria-hidden="true"></i>

                    Latest Questions

                </h2>


                <p class="text-muted mb-0">

                    Explore recent questions being discussed
                    by the AQDesk community.

                </p>

            </div>


            <a href="{{ route('questions.index') }}"
               class="btn btn-aq-outline">

                <i class="bi bi-arrow-right-circle me-1"
                   aria-hidden="true"></i>

                View All Questions

            </a>

        </div>


        <div class="row g-4">

            @forelse($latestQuestions as $question)

                <div class="col-md-6">

                    <article class="home-question-card">

                        <div class="d-flex
                                    flex-wrap
                                    gap-2
                                    align-items-center
                                    mb-3">

                            @if($question->category)

                                <span class="home-content-badge">

                                    <i class="bi bi-folder2 me-1"
                                       aria-hidden="true"></i>

                                    {{ $question->category->name }}

                                </span>

                            @endif


                            <span class="home-content-meta">

                                <i class="bi bi-clock"
                                   aria-hidden="true"></i>

                                {{ $question
                                    ->created_at
                                    ->diffForHumans()
                                }}

                            </span>

                        </div>


                        <h3 class="h5 fw-bold mb-3">

                            <a href="{{ route(
                                    'questions.show',
                                    $question
                                ) }}"
                               class="home-content-title">

                                {{ $question->title }}

                            </a>

                        </h3>


                        @if($question->tags->isNotEmpty())

                            <div class="d-flex
                                        flex-wrap
                                        gap-2">

                                @foreach(
                                    $question->tags->take(3)
                                    as $tag
                                )

                                    <span class="home-tag">

                                        <i class="bi bi-tag-fill me-1"
                                           aria-hidden="true"></i>

                                        {{ $tag->name }}

                                    </span>

                                @endforeach

                            </div>

                        @endif

                    </article>

                </div>


            @empty

                <div class="col-12">

                    <div class="home-empty-state">

                        <div class="home-empty-icon"
                             aria-hidden="true">

                            <i class="bi bi-question-circle"></i>

                        </div>


                        <h3 class="h5 fw-bold">
                            No questions yet
                        </h3>


                        <p class="text-muted mb-3">

                            Be the first member to start
                            a community discussion.

                        </p>


                        @auth

                            <a href="{{ route(
                                    'questions.create'
                                ) }}"
                               class="btn
                                      btn-aq-primary
                                      btn-sm">

                                <i class="bi bi-plus-circle me-1"
                                   aria-hidden="true"></i>

                                Ask a Question

                            </a>

                        @endauth

                    </div>

                </div>

            @endforelse

        </div>

    </div>

</section>



{{-- =========================================================
     UPCOMING EVENTS & WEBINARS
========================================================= --}}

<section class="home-dynamic-section home-section-soft">

    <div class="container">

        <div class="home-section-top">

            <div>

                <span class="section-kicker">
                    Learn & Participate
                </span>


                <h2 class="section-heading mb-2">

                    <i class="bi bi-calendar-event
                              home-section-title-icon"
                       aria-hidden="true"></i>

                    Upcoming Events & Webinars

                </h2>


                <p class="text-muted mb-0">

                    Discover upcoming learning activities
                    and webinars from AQDesk.

                </p>

            </div>


            <a href="{{ route('events.index') }}"
               class="btn btn-aq-outline">

                <i class="bi bi-calendar2-week me-1"
                   aria-hidden="true"></i>

                View All Events

            </a>

        </div>


        <div class="row g-4">

            @forelse($upcomingEvents as $event)

                <div class="col-md-6 col-lg-4">

                    <article class="home-event-card">

                        <div class="d-flex
                                    justify-content-between
                                    align-items-start
                                    gap-3
                                    mb-4">

                            <span class="home-content-badge">

                                @if($event->type === 'webinar')

                                    <i class="bi bi-camera-video me-1"
                                       aria-hidden="true"></i>

                                @else

                                    <i class="bi bi-calendar-event me-1"
                                       aria-hidden="true"></i>

                                @endif

                                {{ ucfirst($event->type) }}

                            </span>


                            <div class="home-event-date">

                                <strong>

                                    {{ $event
                                        ->starts_at
                                        ->format('d')
                                    }}

                                </strong>

                                <span>

                                    {{ strtoupper(
                                        $event
                                            ->starts_at
                                            ->format('M')
                                    ) }}

                                </span>

                            </div>

                        </div>


                        <h3 class="h5 fw-bold mb-3">

                            <a href="{{ route(
                                    'events.show',
                                    $event
                                ) }}"
                               class="home-content-title">

                                {{ $event->title }}

                            </a>

                        </h3>


                        <div class="home-content-meta mb-4">

                            <i class="bi bi-clock"
                               aria-hidden="true"></i>

                            {{ $event
                                ->starts_at
                                ->format('d M Y, H:i')
                            }}

                        </div>


                        <a href="{{ route(
                                'events.show',
                                $event
                            ) }}"
                           class="home-arrow-link">

                            View Event

                            <i class="bi bi-arrow-right"
                               aria-hidden="true"></i>

                        </a>

                    </article>

                </div>


            @empty

                <div class="col-12">

                    <div class="home-empty-state">

                        <div class="home-empty-icon"
                             aria-hidden="true">

                            <i class="bi bi-calendar-x"></i>

                        </div>


                        <h3 class="h5 fw-bold">
                            No upcoming events
                        </h3>


                        <p class="text-muted mb-0">

                            Upcoming AQDesk events and
                            webinars will appear here.

                        </p>

                    </div>

                </div>

            @endforelse

        </div>

    </div>

</section>



{{-- =========================================================
     LATEST OPPORTUNITIES
========================================================= --}}

<section class="home-dynamic-section">

    <div class="container">

        <div class="home-section-top">

            <div>

                <span class="section-kicker">
                    Career Growth
                </span>


                <h2 class="section-heading mb-2">

                    <i class="bi bi-briefcase
                              home-section-title-icon"
                       aria-hidden="true"></i>

                    Latest Opportunities

                </h2>


                <p class="text-muted mb-0">

                    Explore recently published jobs
                    and internship opportunities.

                </p>

            </div>


            <a href="{{ route('opportunities.index') }}"
               class="btn btn-aq-outline">

                <i class="bi bi-search me-1"
                   aria-hidden="true"></i>

                Explore Opportunities

            </a>

        </div>


        <div class="row g-4">

            @forelse($latestOpportunities as $opportunity)

                <div class="col-md-6 col-lg-4">

                    <article class="home-opportunity-card">

                        <div class="mb-3">

                            <span class="home-content-badge">

                                @if($opportunity->type === 'internship')

                                    <i class="bi bi-mortarboard me-1"
                                       aria-hidden="true"></i>

                                @else

                                    <i class="bi bi-briefcase me-1"
                                       aria-hidden="true"></i>

                                @endif


                                {{ ucwords(
                                    str_replace(
                                        '_',
                                        ' ',
                                        $opportunity->type
                                    )
                                ) }}

                            </span>

                        </div>


                        <h3 class="h5 fw-bold mb-3">

                            <a href="{{ route(
                                    'opportunities.show',
                                    $opportunity
                                ) }}"
                               class="home-content-title">

                                {{ $opportunity->title }}

                            </a>

                        </h3>


                        <div class="home-content-meta mb-4">

                            <i class="bi bi-clock-history"
                               aria-hidden="true"></i>

                            Published

                            {{ $opportunity
                                ->created_at
                                ->diffForHumans()
                            }}

                        </div>


                        <a href="{{ route(
                                'opportunities.show',
                                $opportunity
                            ) }}"
                           class="home-arrow-link">

                            View Opportunity

                            <i class="bi bi-arrow-right"
                               aria-hidden="true"></i>

                        </a>

                    </article>

                </div>


            @empty

                <div class="col-12">

                    <div class="home-empty-state">

                        <div class="home-empty-icon"
                             aria-hidden="true">

                            <i class="bi bi-briefcase"></i>

                        </div>


                        <h3 class="h5 fw-bold">
                            No opportunities available
                        </h3>


                        <p class="text-muted mb-0">

                            New jobs and internships
                            will appear here.

                        </p>

                    </div>

                </div>

            @endforelse

        </div>

    </div>

</section>



{{-- =========================================================
     RECENT ANNOUNCEMENTS
========================================================= --}}

<section class="home-dynamic-section home-section-soft">

    <div class="container">

        <div class="home-section-top">

            <div>

                <span class="section-kicker">
                    Latest Updates
                </span>


                <h2 class="section-heading mb-2">

                    <i class="bi bi-megaphone
                              home-section-title-icon"
                       aria-hidden="true"></i>

                    AQDesk Announcements

                </h2>


                <p class="text-muted mb-0">

                    Keep up with important community
                    news and platform updates.

                </p>

            </div>


            <a href="{{ route('announcements.index') }}"
               class="btn btn-aq-outline">

                <i class="bi bi-megaphone me-1"
                   aria-hidden="true"></i>

                View All Announcements

            </a>

        </div>


        <div class="row g-4">

            @forelse($recentAnnouncements as $announcement)

                <div class="col-md-6 col-lg-4">

                    <article class="home-announcement-card">

                        <div class="d-flex
                                    justify-content-between
                                    align-items-center
                                    flex-wrap
                                    gap-3
                                    mb-3">

                            <span class="home-content-badge">

                                <i class="bi bi-megaphone me-1"
                                   aria-hidden="true"></i>

                                Announcement

                            </span>


                            <span class="home-content-meta">

                                <i class="bi bi-calendar3"
                                   aria-hidden="true"></i>

                                {{ $announcement
                                    ->published_at
                                    ->format('d M Y')
                                }}

                            </span>

                        </div>


                        <h3 class="h5 fw-bold mb-3">

                            <a href="{{ route(
                                    'announcements.show',
                                    $announcement
                                ) }}"
                               class="home-content-title">

                                {{ $announcement->title }}

                            </a>

                        </h3>


                        <p class="text-muted">

                            {{ \Illuminate\Support\Str::limit(
                                $announcement->body,
                                130
                            ) }}

                        </p>


                        <a href="{{ route(
                                'announcements.show',
                                $announcement
                            ) }}"
                           class="home-arrow-link">

                            Read Announcement

                            <i class="bi bi-arrow-right"
                               aria-hidden="true"></i>

                        </a>

                    </article>

                </div>


            @empty

                <div class="col-12">

                    <div class="home-empty-state">

                        <div class="home-empty-icon"
                             aria-hidden="true">

                            <i class="bi bi-megaphone"></i>

                        </div>


                        <h3 class="h5 fw-bold">
                            No announcements yet
                        </h3>


                        <p class="text-muted mb-0">

                            AQDesk community updates
                            will appear here.

                        </p>

                    </div>

                </div>

            @endforelse

        </div>

    </div>

</section>



{{-- =========================================================
     FAQ PREVIEW
========================================================= --}}

<section class="home-info-section">

    <div class="container">

        <div class="row align-items-start g-5">

            <div class="col-lg-5">

                <span class="section-kicker">
                    Frequently Asked Questions
                </span>


                <h2 class="section-heading">
                    Have Questions About AQDesk?
                </h2>


                <p class="text-muted">

                    Find quick answers to some of the most
                    common questions about using AQDesk.

                </p>


                <p class="text-muted">

                    Our complete FAQ page explains community
                    participation, project collaboration,
                    events, opportunities and account features.

                </p>


                <a href="{{ route('faqs') }}"
                   class="btn btn-aq-outline">

                    <i class="bi bi-question-circle me-1"
                       aria-hidden="true"></i>

                    View All FAQs

                </a>

            </div>


            <div class="col-lg-7">

                <div class="home-faq-item
                            home-faq-item-modern">

                    <span class="home-faq-icon"
                          aria-hidden="true">

                        <i class="bi bi-question-circle"></i>

                    </span>


                    <div>

                        <h3 class="h6 fw-bold">
                            What is AQDesk?
                        </h3>


                        <p class="text-muted mb-0">

                            AQDesk is a community platform for
                            knowledge sharing, collaboration,
                            education and professional development.

                        </p>

                    </div>

                </div>


                <div class="home-faq-item
                            home-faq-item-modern">

                    <span class="home-faq-icon"
                          aria-hidden="true">

                        <i class="bi bi-chat-square-text"></i>

                    </span>


                    <div>

                        <h3 class="h6 fw-bold">
                            Can I ask questions and post answers?
                        </h3>


                        <p class="text-muted mb-0">

                            Yes. Registered members can ask questions,
                            contribute answers, use categories and tags
                            and upvote helpful responses.

                        </p>

                    </div>

                </div>


                <div class="home-faq-item
                            home-faq-item-modern">

                    <span class="home-faq-icon"
                          aria-hidden="true">

                        <i class="bi bi-people"></i>

                    </span>


                    <div>

                        <h3 class="h6 fw-bold">
                            Can I work with other AQDesk members?
                        </h3>


                        <p class="text-muted mb-0">

                            Yes. AQDesk includes project collaboration
                            spaces with invitations, file sharing and
                            project feedback.

                        </p>

                    </div>

                </div>


                <div class="home-faq-item
                            home-faq-item-modern">

                    <span class="home-faq-icon"
                          aria-hidden="true">

                        <i class="bi bi-briefcase"></i>

                    </span>


                    <div>

                        <h3 class="h6 fw-bold">
                            Are jobs and internships available?
                        </h3>


                        <p class="text-muted mb-0">

                            Yes. AQDesk includes professional
                            opportunities where registered users can
                            browse and submit applications.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =========================================================
     FINAL CTA
========================================================= --}}

<section class="home-final-cta">

    <div class="container">

        <div class="home-final-cta-inner">

            <div>

                <span class="cta-small-text">

                    <i class="bi bi-people me-1"
                       aria-hidden="true"></i>

                    Join the Community

                </span>


                <h2 class="h2 fw-bold mb-2">
                    Ready to Explore AQDesk?
                </h2>


                <p class="mb-0">

                    Ask questions, share your knowledge,
                    collaborate and discover new opportunities.

                </p>

            </div>


            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route('questions.index') }}"
                   class="btn btn-light px-4">

                    <i class="bi bi-search me-1"
                       aria-hidden="true"></i>

                    Explore Questions

                </a>


                @guest

                    <a href="{{ route('register') }}"
                       class="btn btn-outline-light px-4">

                        <i class="bi bi-person-plus me-1"
                           aria-hidden="true"></i>

                        Create Account

                    </a>

                @else

                    <a href="{{ route('dashboard') }}"
                       class="btn btn-outline-light px-4">

                        <i class="bi bi-speedometer2 me-1"
                           aria-hidden="true"></i>

                        Dashboard

                    </a>

                @endguest

            </div>

        </div>

    </div>

</section>

@endsection