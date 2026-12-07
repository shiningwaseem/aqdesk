@extends('layouts.app')

@section('title', 'My Applications - AQDesk')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        {{-- =====================================================
             BREADCRUMBS
        ====================================================== --}}

        <x-breadcrumbs
            :items="[
                [
                    'label' => 'Dashboard',
                    'url' => route('dashboard')
                ],
                [
                    'label' => 'My Applications'
                ]
            ]"
        />


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <x-page-header
            kicker="Career"
            title="My Applications"
            description="Track your draft and submitted job or internship applications and review their current status."
            actionText="Browse Opportunities"
            :actionUrl="route('opportunities.index')"
        />


        {{-- =====================================================
             APPLICATIONS
        ====================================================== --}}

        @forelse($applications as $application)

            <article class="dashboard-card
                            my-application-card
                            mb-3">

                <div class="row
                            align-items-center
                            g-4">

                    {{-- =================================================
                         OPPORTUNITY DETAILS
                    ================================================== --}}

                    <div class="col-lg-6">

                        <div class="d-flex
                                    align-items-start
                                    gap-3">

                            {{-- Opportunity Icon --}}
                            <span class="my-application-icon"
                                  aria-hidden="true">

                                @if(
                                    $application
                                        ->opportunity
                                        ->type === 'internship'
                                )

                                    <i class="bi bi-mortarboard"></i>

                                @else

                                    <i class="bi bi-briefcase"></i>

                                @endif

                            </span>


                            <div class="flex-grow-1">

                                {{-- Type --}}
                                <span class="opportunity-type
                                    {{
                                        $application
                                            ->opportunity
                                            ->type === 'internship'
                                                ? 'internship'
                                                : ''
                                    }}">

                                    @if(
                                        $application
                                            ->opportunity
                                            ->type === 'internship'
                                    )

                                        <i class="bi bi-mortarboard me-1"
                                           aria-hidden="true"></i>

                                    @else

                                        <i class="bi bi-briefcase me-1"
                                           aria-hidden="true"></i>

                                    @endif


                                    {{ ucfirst(
                                        $application
                                            ->opportunity
                                            ->type
                                    ) }}

                                </span>


                                {{-- Title --}}
                                <h2 class="h5
                                           fw-bold
                                           mt-3
                                           mb-2">

                                    <a href="{{ route(
                                            'opportunities.show',
                                            $application->opportunity
                                        ) }}"
                                       class="question-title">

                                        {{ $application
                                            ->opportunity
                                            ->title
                                        }}

                                    </a>

                                </h2>


                                {{-- Company --}}
                                <div class="my-application-company">

                                    <i class="bi bi-building"
                                       aria-hidden="true"></i>

                                    <span>

                                        {{ $application
                                            ->opportunity
                                            ->company_name
                                        }}

                                    </span>

                                </div>


                                {{-- Location --}}
                                @if(
                                    $application
                                        ->opportunity
                                        ->location
                                )

                                    <div class="my-application-location">

                                        <i class="bi bi-geo-alt"
                                           aria-hidden="true"></i>

                                        <span>

                                            {{ $application
                                                ->opportunity
                                                ->location
                                            }}

                                        </span>

                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         APPLICATION STATUS
                    ================================================== --}}

                    <div class="col-lg-3">

                        <div class="my-application-status-heading">

                            <i class="bi bi-activity"
                               aria-hidden="true"></i>

                            Application Status

                        </div>


                        <span class="application-status
                                     status-{{ $application->status }}">

                            {{-- Draft --}}
                            @if($application->status === 'draft')

                                <i class="bi bi-file-earmark-text me-1"
                                   aria-hidden="true"></i>


                            {{-- Submitted --}}
                            @elseif($application->status === 'submitted')

                                <i class="bi bi-send-check me-1"
                                   aria-hidden="true"></i>


                            {{-- Reviewed --}}
                            @elseif($application->status === 'reviewed')

                                <i class="bi bi-eye me-1"
                                   aria-hidden="true"></i>


                            {{-- Shortlisted --}}
                            @elseif($application->status === 'shortlisted')

                                <i class="bi bi-star me-1"
                                   aria-hidden="true"></i>


                            {{-- Rejected --}}
                            @elseif($application->status === 'rejected')

                                <i class="bi bi-x-circle me-1"
                                   aria-hidden="true"></i>


                            {{-- Accepted --}}
                            @elseif($application->status === 'accepted')

                                <i class="bi bi-check-circle me-1"
                                   aria-hidden="true"></i>


                            {{-- Generic fallback --}}
                            @else

                                <i class="bi bi-circle me-1"
                                   aria-hidden="true"></i>

                            @endif


                            {{ ucwords(
                                str_replace(
                                    '_',
                                    ' ',
                                    $application->status
                                )
                            ) }}

                        </span>


                        {{-- Submitted Date --}}
                        @if(
                            $application->status !== 'draft'
                            &&
                            $application->submitted_at
                        )

                            <div class="my-application-date">

                                <i class="bi bi-calendar-check"
                                   aria-hidden="true"></i>

                                <span>

                                    Submitted
                                    {{ $application
                                        ->submitted_at
                                        ->format('d M Y')
                                    }}

                                </span>

                            </div>

                        @endif

                    </div>


                    {{-- =================================================
                         ACTIONS
                    ================================================== --}}

                    <div class="col-lg-3">

                        <div class="my-application-actions">

                            {{-- Continue Draft --}}
                            @if($application->status === 'draft')

                                <a href="{{ route(
                                        'applications.create',
                                        $application->opportunity
                                    ) }}"
                                   class="btn
                                          btn-aq-primary
                                          btn-sm">

                                    <i class="bi bi-pencil-square me-1"
                                       aria-hidden="true"></i>

                                    Continue Application

                                </a>

                            @else

                                <div class="my-application-submitted">

                                    <i class="bi bi-check-circle"
                                       aria-hidden="true"></i>

                                    <span>
                                        Application submitted
                                    </span>

                                </div>

                            @endif


                            {{-- View Opportunity --}}
                            <a href="{{ route(
                                    'opportunities.show',
                                    $application->opportunity
                                ) }}"
                               class="btn
                                      btn-aq-outline
                                      btn-sm">

                                <i class="bi bi-box-arrow-up-right me-1"
                                   aria-hidden="true"></i>

                                View Opportunity

                            </a>

                        </div>

                    </div>

                </div>

            </article>


        @empty

            {{-- =================================================
                 EMPTY STATE
            ================================================== --}}

            <div class="dashboard-card
                        text-center
                        py-5">

                <div class="my-application-empty-icon"
                     aria-hidden="true">

                    <i class="bi bi-briefcase"></i>

                </div>


                <h2 class="h5 fw-bold mb-2">
                    No Applications Yet
                </h2>


                <p class="text-muted mb-4">

                    You haven't applied for any jobs or internships
                    yet. Explore available opportunities and submit
                    your first application.

                </p>


                <a href="{{ route('opportunities.index') }}"
                   class="btn btn-aq-primary">

                    <i class="bi bi-search me-1"
                       aria-hidden="true"></i>

                    Browse Opportunities

                </a>

            </div>

        @endforelse


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}

        @if($applications->hasPages())

            <div class="mt-4">

                {{ $applications->links() }}

            </div>

        @endif

    </div>

</section>

@endsection