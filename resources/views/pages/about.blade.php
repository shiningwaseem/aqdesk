@extends('layouts.app')

@section('title', 'About AQDesk')

@section(
    'meta_description',
    'Learn about AQDesk, a community-driven platform designed for knowledge sharing, collaboration, education and professional development.'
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
                    'label' => 'About AQDesk'
                ]
            ]"
        />


        <div class="row justify-content-center text-center">

            <div class="col-lg-8">

                <div class="public-hero-icon"
                     aria-hidden="true">

                    <i class="bi bi-people"></i>

                </div>


                <span class="hero-label">

                    <i class="bi bi-info-circle me-1"
                       aria-hidden="true"></i>

                    About AQDesk

                </span>


                <h1 class="display-5 fw-bold mt-3 mb-3">

                    A Community Built Around
                    Knowledge and Collaboration

                </h1>


                <p class="lead text-muted mb-0">

                    AQDesk brings students, educators,
                    researchers and professionals together
                    in one platform to share knowledge,
                    collaborate on projects and discover
                    educational and career opportunities.

                </p>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
     CONTENT
========================================================= --}}

<section class="public-content-section">

    <div class="container">

        <div class="row align-items-center g-5 mb-5">

            {{-- =================================================
                 PURPOSE
            ================================================== --}}

            <div class="col-lg-6">

                <span class="section-kicker">

                    <i class="bi bi-bullseye me-1"
                       aria-hidden="true"></i>

                    Our Purpose

                </span>


                <h2 class="section-heading">
                    Making Knowledge Easier to Share
                </h2>


                <p class="text-muted">

                    AQDesk is designed as a centralized
                    knowledge-sharing community where users
                    can ask questions, provide answers,
                    exchange ideas and learn from people
                    with different academic and professional
                    backgrounds.

                </p>


                <p class="text-muted mb-0">

                    Instead of separating learning,
                    collaboration, career development and
                    professional guidance across different
                    services, AQDesk brings these activities
                    together within a single platform.

                </p>

            </div>


            {{-- =================================================
                 FEATURES
            ================================================== --}}

            <div class="col-lg-6">

                <div class="public-feature-panel">

                    {{-- Knowledge --}}
                    <div class="public-feature-item
                                public-feature-item-modern">

                        <div class="public-feature-leading">

                            <span class="feature-number">
                                01
                            </span>


                            <span class="public-feature-icon"
                                  aria-hidden="true">

                                <i class="bi bi-chat-square-text"></i>

                            </span>

                        </div>


                        <div>

                            <h3 class="h5 fw-bold">
                                Share Knowledge
                            </h3>


                            <p class="text-muted mb-0">

                                Ask questions, post answers,
                                use categories and tags and
                                support useful answers through
                                community voting.

                            </p>

                        </div>

                    </div>


                    {{-- Collaboration --}}
                    <div class="public-feature-item
                                public-feature-item-modern">

                        <div class="public-feature-leading">

                            <span class="feature-number">
                                02
                            </span>


                            <span class="public-feature-icon"
                                  aria-hidden="true">

                                <i class="bi bi-people"></i>

                            </span>

                        </div>


                        <div>

                            <h3 class="h5 fw-bold">
                                Work Together
                            </h3>


                            <p class="text-muted mb-0">

                                Create project spaces,
                                invite collaborators, share
                                files and provide feedback.

                            </p>

                        </div>

                    </div>


                    {{-- Growth --}}
                    <div class="public-feature-item
                                public-feature-item-modern">

                        <div class="public-feature-leading">

                            <span class="feature-number">
                                03
                            </span>


                            <span class="public-feature-icon"
                                  aria-hidden="true">

                                <i class="bi bi-graph-up-arrow"></i>

                            </span>

                        </div>


                        <div>

                            <h3 class="h5 fw-bold">
                                Grow Professionally
                            </h3>


                            <p class="text-muted mb-0">

                                Explore jobs, internships,
                                events, podcasts and
                                consultation opportunities.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             CTA
        ====================================================== --}}

        <div class="public-cta">

            <div class="public-cta-copy">

                <span class="public-cta-icon"
                      aria-hidden="true">

                    <i class="bi bi-people-fill"></i>

                </span>


                <div>

                    <h2 class="h3 fw-bold mb-2">
                        Become Part of the AQDesk Community
                    </h2>


                    <p class="mb-0">

                        Create an account and start learning,
                        sharing and collaborating.

                    </p>

                </div>

            </div>


            @guest

                <a href="{{ route('register') }}"
                   class="btn btn-light px-4">

                    <i class="bi bi-person-plus me-1"
                       aria-hidden="true"></i>

                    Create Account

                </a>

            @else

                <a href="{{ route('dashboard') }}"
                   class="btn btn-light px-4">

                    <i class="bi bi-speedometer2 me-1"
                       aria-hidden="true"></i>

                    Go to Dashboard

                </a>

            @endguest

        </div>

    </div>

</section>

@endsection