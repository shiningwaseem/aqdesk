@extends('layouts.app')

@section('title', $opportunity->title . ' - AQDesk')

@section(
    'meta_description',
    \Illuminate\Support\Str::limit(
        \Illuminate\Support\Str::squish(
            strip_tags($opportunity->description)
        ),
        155,
        ''
    )
)

@section(
    'canonical',
    route('opportunities.show', $opportunity)
)

@section('og_type', 'article')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        {{-- =====================================================
             BREADCRUMBS
        ====================================================== --}}

        <x-breadcrumbs
            :items="[
                [
                    'label' => 'Home',
                    'url' => route('home')
                ],
                [
                    'label' => 'Opportunities',
                    'url' => route('opportunities.index')
                ],
                [
                    'label' => $opportunity->title
                ]
            ]"
        />


        <div class="row g-4">

            {{-- =================================================
                 MAIN OPPORTUNITY
            ================================================== --}}

            <div class="col-lg-8">

                <article class="dashboard-card">

                    {{-- Type / Deadline --}}
                    <div class="d-flex
                                flex-wrap
                                justify-content-between
                                align-items-center
                                gap-2
                                mb-3">

                        <span class="opportunity-type
                            {{
                                $opportunity->type === 'internship'
                                    ? 'internship'
                                    : ''
                            }}">

                            @if($opportunity->type === 'internship')

                                <i class="bi bi-mortarboard me-1"
                                   aria-hidden="true"></i>

                            @else

                                <i class="bi bi-briefcase me-1"
                                   aria-hidden="true"></i>

                            @endif

                            {{ ucfirst($opportunity->type) }}

                        </span>


                        @if($opportunity->deadline)

                            <span class="opportunity-detail-deadline">

                                <i class="bi bi-calendar-event me-1"
                                   aria-hidden="true"></i>

                                Application deadline:

                                <strong>
                                    {{ $opportunity
                                        ->deadline
                                        ->format('d M Y')
                                    }}
                                </strong>

                            </span>

                        @endif

                    </div>


                    {{-- Title --}}
                    <h1 class="h2 fw-bold mb-3">

                        @if($opportunity->type === 'internship')

                            <i class="bi bi-mortarboard
                                      opportunity-detail-title-icon"
                               aria-hidden="true"></i>

                        @else

                            <i class="bi bi-briefcase
                                      opportunity-detail-title-icon"
                               aria-hidden="true"></i>

                        @endif

                        {{ $opportunity->title }}

                    </h1>


                    {{-- Company / Location --}}
                    <div class="opportunity-detail-meta mb-4">

                        <div>

                            <span class="opportunity-detail-meta-icon"
                                  aria-hidden="true">

                                <i class="bi bi-building"></i>

                            </span>

                            <div>

                                <small>
                                    Company
                                </small>

                                <strong>
                                    {{ $opportunity->company_name }}
                                </strong>

                            </div>

                        </div>


                        @if($opportunity->location)

                            <div>

                                <span class="opportunity-detail-meta-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-geo-alt"></i>

                                </span>

                                <div>

                                    <small>
                                        Location
                                    </small>

                                    <strong>
                                        {{ $opportunity->location }}
                                    </strong>

                                </div>

                            </div>

                        @endif

                    </div>


                    <hr>


                    {{-- =================================================
                         DESCRIPTION
                    ================================================== --}}

                    <div class="opportunity-section-heading">

                        <span class="opportunity-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-card-text"></i>

                        </span>

                        <div>

                            <span class="section-kicker">
                                Overview
                            </span>

                            <h2 class="h5 fw-bold mb-0">
                                Opportunity Description
                            </h2>

                        </div>

                    </div>


                    <div class="question-body mt-3">

                        {!! nl2br(
                            e($opportunity->description)
                        ) !!}

                    </div>


                    {{-- =================================================
                         REQUIREMENTS
                    ================================================== --}}

                    @if($opportunity->requirements)

                        <div class="opportunity-section-heading
                                    mt-5">

                            <span class="opportunity-section-icon
                                         opportunity-section-icon-requirements"
                                  aria-hidden="true">

                                <i class="bi bi-list-check"></i>

                            </span>

                            <div>

                                <span class="section-kicker">
                                    Candidate Profile
                                </span>

                                <h2 class="h5 fw-bold mb-0">
                                    Requirements
                                </h2>

                            </div>

                        </div>


                        <div class="question-body mt-3">

                            {!! nl2br(
                                e($opportunity->requirements)
                            ) !!}

                        </div>

                    @endif

                </article>

            </div>


            {{-- =================================================
                 APPLICATION SIDEBAR
            ================================================== --}}

            <div class="col-lg-4">

                <aside class="dashboard-card
                              opportunity-apply-card">

                    {{-- Heading --}}
                    <div class="opportunity-apply-heading">

                        <span class="opportunity-apply-heading-icon"
                              aria-hidden="true">

                            <i class="bi bi-send-check"></i>

                        </span>

                        <div>

                            <h2 class="h5 fw-bold mb-0">
                                Apply for this opportunity
                            </h2>

                            <small class="text-muted">
                                Application status and actions
                            </small>

                        </div>

                    </div>


                    {{-- =================================================
                         OPPORTUNITY CLOSED
                    ================================================== --}}

                    @if(!$opportunity->isOpen())

                        <div class="alert
                                    alert-secondary
                                    opportunity-state-alert
                                    mb-0">

                            <i class="bi bi-lock-fill"
                               aria-hidden="true"></i>

                            <div>

                                <strong>
                                    Applications Closed
                                </strong>

                                <div class="small mt-1">

                                    Applications for this
                                    opportunity are closed.

                                </div>

                            </div>

                        </div>


                    {{-- =================================================
                         EXISTING APPLICATION
                    ================================================== --}}

                    @elseif($existingApplication)


                        {{-- Draft --}}
                        @if($existingApplication->status === 'draft')

                            <div class="opportunity-application-state">

                                <div class="opportunity-application-state-icon
                                            opportunity-application-state-draft"
                                     aria-hidden="true">

                                    <i class="bi bi-file-earmark-text"></i>

                                </div>


                                <strong>
                                    Draft Application
                                </strong>


                                <p class="text-muted small mb-0">

                                    You have a saved draft application
                                    for this opportunity.

                                </p>

                            </div>


                            <a href="{{ route(
                                    'applications.create',
                                    $opportunity
                                ) }}"
                               class="btn
                                      btn-aq-primary
                                      w-100">

                                <i class="bi bi-pencil-square me-1"
                                   aria-hidden="true"></i>

                                Continue Application

                            </a>


                        {{-- Submitted / Other Status --}}
                        @else

                            <div class="alert
                                        alert-success
                                        opportunity-state-alert">

                                <i class="bi bi-check-circle-fill"
                                   aria-hidden="true"></i>

                                <div>

                                    <strong>
                                        Application Submitted
                                    </strong>

                                    <div class="small mt-1">
                                        Your application has
                                        already been submitted.
                                    </div>

                                </div>

                            </div>


                            <div class="opportunity-application-status-box">

                                <span>

                                    <i class="bi bi-activity me-1"
                                       aria-hidden="true"></i>

                                    Current Status

                                </span>


                                <strong>

                                    {{ ucfirst(
                                        $existingApplication->status
                                    ) }}

                                </strong>

                            </div>


                            <a href="{{ route('applications.mine') }}"
                               class="btn
                                      btn-aq-outline
                                      w-100
                                      mt-3">

                                <i class="bi bi-folder2-open me-1"
                                   aria-hidden="true"></i>

                                View My Applications

                            </a>

                        @endif


                    {{-- =================================================
                         NO EXISTING APPLICATION
                    ================================================== --}}

                    @else

                        @auth

                            <div class="opportunity-application-state">

                                <div class="opportunity-application-state-icon"
                                     aria-hidden="true">

                                    <i class="bi bi-send"></i>

                                </div>


                                <strong>
                                    Ready to apply?
                                </strong>


                                <p class="text-muted small mb-0">

                                    Submit your application directly
                                    through AQDesk.

                                </p>

                            </div>


                            <a href="{{ route(
                                    'applications.create',
                                    $opportunity
                                ) }}"
                               class="btn
                                      btn-aq-primary
                                      w-100">

                                <i class="bi bi-send-check me-1"
                                   aria-hidden="true"></i>

                                Apply Now

                            </a>


                        @else

                            <div class="opportunity-application-state">

                                <div class="opportunity-application-state-icon"
                                     aria-hidden="true">

                                    <i class="bi bi-person-lock"></i>

                                </div>


                                <strong>
                                    Sign in required
                                </strong>


                                <p class="text-muted small mb-0">

                                    Sign in before applying for
                                    this opportunity.

                                </p>

                            </div>


                            <a href="{{ route('login') }}"
                               class="btn
                                      btn-aq-primary
                                      w-100">

                                <i class="bi bi-box-arrow-in-right me-1"
                                   aria-hidden="true"></i>

                                Sign In to Apply

                            </a>

                        @endauth

                    @endif


                    {{-- =================================================
                         POSTED BY
                    ================================================== --}}

                    <hr>


                    <div class="opportunity-posted-by">

                        <span class="opportunity-posted-by-icon"
                              aria-hidden="true">

                            <i class="bi bi-person-circle"></i>

                        </span>


                        <div>

                            <small class="text-muted d-block">
                                Posted by
                            </small>

                            <strong>

                                {{
                                    $opportunity->creator->name
                                    ?? 'AQDesk'
                                }}

                            </strong>

                        </div>

                    </div>

                </aside>

            </div>

        </div>

    </div>

</section>

@endsection