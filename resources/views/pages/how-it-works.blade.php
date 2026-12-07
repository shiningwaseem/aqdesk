@extends('layouts.app')

@section('title', 'How AQDesk Works')

@section(
    'meta_description',
    'Learn how AQDesk works, from asking questions and sharing knowledge to collaborating on projects, joining events and finding professional opportunities.'
)

@section('content')

{{-- =========================================================
     PAGE HERO
========================================================= --}}

<section class="public-page-hero">

    <div class="container">

        <x-breadcrumbs
            :items="[
                [
                    'label' => 'Home',
                    'url' => route('home')
                ],
                [
                    'label' => 'How It Works'
                ]
            ]"
        />


        <div class="row justify-content-center text-center">

            <div class="col-lg-8">

                <div class="public-hero-icon"
                     aria-hidden="true">

                    <i class="bi bi-diagram-3"></i>

                </div>


                <span class="hero-label">

                    <i class="bi bi-lightbulb me-1"
                       aria-hidden="true"></i>

                    How It Works

                </span>


                <h1 class="display-5 fw-bold mt-3 mb-3">

                    Everything You Need in One Community

                </h1>


                <p class="lead text-muted mb-0">

                    Join AQDesk, build your profile,
                    participate in the community and access
                    knowledge, collaboration and professional
                    opportunities.

                </p>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
     STEPS
========================================================= --}}

<section class="public-content-section">

    <div class="container">

        <div class="row g-4">

            {{-- =================================================
                 STEP 1
            ================================================== --}}

            <div class="col-md-6 col-xl-3">

                <div class="how-step-card
                            how-step-card-modern">

                    <div class="how-step-card-top">

                        <div class="how-step-number">
                            01
                        </div>


                        <div class="how-step-icon"
                             aria-hidden="true">

                            <i class="bi bi-person-plus"></i>

                        </div>

                    </div>


                    <h2 class="h5 fw-bold">
                        Create Your Account
                    </h2>


                    <p class="text-muted mb-0">

                        Register for AQDesk and create
                        your personal profile to become
                        part of the community.

                    </p>

                </div>

            </div>


            {{-- =================================================
                 STEP 2
            ================================================== --}}

            <div class="col-md-6 col-xl-3">

                <div class="how-step-card
                            how-step-card-modern">

                    <div class="how-step-card-top">

                        <div class="how-step-number">
                            02
                        </div>


                        <div class="how-step-icon"
                             aria-hidden="true">

                            <i class="bi bi-chat-dots"></i>

                        </div>

                    </div>


                    <h2 class="h5 fw-bold">
                        Ask and Answer
                    </h2>


                    <p class="text-muted mb-0">

                        Ask questions, browse topics,
                        contribute answers and upvote
                        useful community responses.

                    </p>

                </div>

            </div>


            {{-- =================================================
                 STEP 3
            ================================================== --}}

            <div class="col-md-6 col-xl-3">

                <div class="how-step-card
                            how-step-card-modern">

                    <div class="how-step-card-top">

                        <div class="how-step-number">
                            03
                        </div>


                        <div class="how-step-icon"
                             aria-hidden="true">

                            <i class="bi bi-kanban"></i>

                        </div>

                    </div>


                    <h2 class="h5 fw-bold">
                        Collaborate
                    </h2>


                    <p class="text-muted mb-0">

                        Create collaborative project
                        spaces, invite other members,
                        share files and exchange feedback.

                    </p>

                </div>

            </div>


            {{-- =================================================
                 STEP 4
            ================================================== --}}

            <div class="col-md-6 col-xl-3">

                <div class="how-step-card
                            how-step-card-modern">

                    <div class="how-step-card-top">

                        <div class="how-step-number">
                            04
                        </div>


                        <div class="how-step-icon"
                             aria-hidden="true">

                            <i class="bi bi-briefcase"></i>

                        </div>

                    </div>


                    <h2 class="h5 fw-bold">
                        Discover Opportunities
                    </h2>


                    <p class="text-muted mb-0">

                        Join events, explore podcasts,
                        apply for jobs and internships
                        and request consultations.

                    </p>

                </div>

            </div>

        </div>


        {{-- =====================================================
             GET STARTED
        ====================================================== --}}

        <div class="how-get-started mt-5">

            <div>

                <span class="section-kicker">

                    <i class="bi bi-rocket-takeoff me-1"
                       aria-hidden="true"></i>

                    Start Today

                </span>


                <h2 class="h4 fw-bold mt-2 mb-1">

                    Ready to participate in AQDesk?

                </h2>


                <p class="text-muted mb-0">

                    Start sharing knowledge and exploring
                    the AQDesk community.

                </p>

            </div>


            <div>

                @guest

                    <a href="{{ route('register') }}"
                       class="btn btn-aq-primary px-4">

                        <i class="bi bi-person-plus me-1"
                           aria-hidden="true"></i>

                        Get Started

                    </a>

                @else

                    <a href="{{ route('questions.index') }}"
                       class="btn btn-aq-primary px-4">

                        <i class="bi bi-search me-1"
                           aria-hidden="true"></i>

                        Explore Questions

                    </a>

                @endguest

            </div>

        </div>

    </div>

</section>

@endsection