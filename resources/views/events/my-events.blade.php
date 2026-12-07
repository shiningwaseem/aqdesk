@extends('layouts.app')

@section('title', 'My Events - AQDesk')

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
                    'label' => 'Events & Webinars',
                    'url' => route('events.index')
                ],
                [
                    'label' => 'My Events'
                ]
            ]"
        />


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <x-page-header
            kicker="My Activities"
            title="My Events"
            description="View your AQDesk event and webinar registrations and access upcoming learning activities."
            actionText="Browse Events"
            :actionUrl="route('events.index')"
        />


        {{-- =====================================================
             REGISTRATIONS
        ====================================================== --}}

        <div class="row g-4">

            @forelse(
                $registrations as $registration
            )

                <div class="col-lg-6">

                    <article class="aq-event-card
                                    my-event-card
                                    h-100">

                        {{-- =========================================
                             HEADER
                        ========================================== --}}

                        <div class="d-flex
                                    justify-content-between
                                    align-items-start
                                    flex-wrap
                                    gap-2
                                    mb-3">

                            {{-- Event Type --}}
                            <span class="event-type-badge">

                                @if(
                                    $registration
                                        ->event
                                        ->type === 'webinar'
                                )

                                    <i class="bi bi-camera-video me-1"
                                       aria-hidden="true"></i>

                                @else

                                    <i class="bi bi-calendar-event me-1"
                                       aria-hidden="true"></i>

                                @endif


                                {{ ucfirst(
                                    $registration
                                        ->event
                                        ->type
                                ) }}

                            </span>


                            {{-- Registration Status --}}
                            <span class="
                                event-registration-status
                                registration-{{ $registration->status }}
                            ">

                                @if(
                                    $registration->status
                                    === 'registered'
                                )

                                    <i class="bi bi-check-circle me-1"
                                       aria-hidden="true"></i>

                                @elseif(
                                    $registration->status
                                    === 'cancelled'
                                )

                                    <i class="bi bi-x-circle me-1"
                                       aria-hidden="true"></i>

                                @else

                                    <i class="bi bi-clock me-1"
                                       aria-hidden="true"></i>

                                @endif


                                {{ ucfirst(
                                    $registration->status
                                ) }}

                            </span>

                        </div>


                        {{-- =========================================
                             TITLE
                        ========================================== --}}

                        <h2 class="h5 fw-bold mb-3">

                            {{ $registration
                                ->event
                                ->title
                            }}

                        </h2>


                        {{-- =========================================
                             EVENT META
                        ========================================== --}}

                        <div class="my-event-meta mb-3">

                            {{-- Date --}}
                            <div>

                                <i class="bi bi-calendar3"
                                   aria-hidden="true"></i>

                                <span>

                                    {{ $registration
                                        ->event
                                        ->starts_at
                                        ->format('d M Y')
                                    }}

                                </span>

                            </div>


                            {{-- Time --}}
                            <div>

                                <i class="bi bi-clock"
                                   aria-hidden="true"></i>

                                <span>

                                    {{ $registration
                                        ->event
                                        ->starts_at
                                        ->format('H:i')
                                    }}

                                </span>

                            </div>


                            {{-- Location / Webinar --}}
                            <div>

                                @if(
                                    $registration
                                        ->event
                                        ->type === 'webinar'
                                )

                                    <i class="bi bi-globe2"
                                       aria-hidden="true"></i>

                                    <span>
                                        Online Webinar
                                    </span>

                                @else

                                    <i class="bi bi-geo-alt"
                                       aria-hidden="true"></i>

                                    <span>

                                        {{
                                            $registration
                                                ->event
                                                ->location
                                                ?? 'Location not specified'
                                        }}

                                    </span>

                                @endif

                            </div>

                        </div>


                        {{-- =========================================
                             ACTION / STATUS
                        ========================================== --}}

                        <div class="my-event-footer">

                            @if(
                                $registration->status
                                === 'registered'
                                &&
                                $registration
                                    ->event
                                    ->status
                                === 'published'
                            )

                                <a href="{{ route(
                                        'events.show',
                                        $registration->event
                                    ) }}"
                                   class="btn
                                          btn-aq-outline
                                          btn-sm">

                                    <i class="bi bi-box-arrow-up-right me-1"
                                       aria-hidden="true"></i>

                                    View Event

                                </a>


                            @else

                                <span class="my-event-status-message">

                                    <i class="bi bi-info-circle me-1"
                                       aria-hidden="true"></i>

                                    Registration is
                                    {{ $registration->status }}.

                                </span>

                            @endif

                        </div>

                    </article>

                </div>


            @empty

                {{-- =================================================
                     EMPTY STATE
                ================================================== --}}

                <div class="col-12">

                    <div class="dashboard-card
                                text-center
                                py-5">

                        <div class="my-event-empty-icon"
                             aria-hidden="true">

                            <i class="bi bi-calendar-x"></i>

                        </div>


                        <h2 class="h5 fw-bold mb-2">
                            No registrations yet
                        </h2>


                        <p class="text-muted mb-4">

                            You haven't registered for any AQDesk
                            events or webinars yet. Explore upcoming
                            learning activities to get started.

                        </p>


                        <a href="{{ route(
                                'events.index'
                            ) }}"
                           class="btn btn-aq-primary">

                            <i class="bi bi-calendar-event me-1"
                               aria-hidden="true"></i>

                            Browse Events

                        </a>

                    </div>

                </div>

            @endforelse

        </div>


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}

        @if($registrations->hasPages())

            <div class="mt-4">

                {{ $registrations->links() }}

            </div>

        @endif

    </div>

</section>

@endsection