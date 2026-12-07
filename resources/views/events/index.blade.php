@extends('layouts.app')

@section('title', 'Events & Webinars - AQDesk')

@section(
    'meta_description',
    'Discover upcoming events and webinars on AQDesk covering education, research, professional development and community learning.'
)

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
                    'label' => 'Events & Webinars'
                ]
            ]"
        />


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <x-page-header
            kicker="Learning & Events"
            title="Events & Webinars"
            description="Discover upcoming educational events, webinars and community learning activities available through AQDesk."
        />


        {{-- =====================================================
             SEARCH / FILTERS
        ====================================================== --}}

        <div class="dashboard-card mb-4">

            <div class="d-flex
                        align-items-center
                        gap-2
                        mb-3">

                <span class="event-filter-icon"
                      aria-hidden="true">

                    <i class="bi bi-calendar2-week"></i>

                </span>

                <div>

                    <h2 class="h5 fw-bold mb-0">
                        Find Events
                    </h2>

                    <small class="text-muted">
                        Search upcoming events and webinars.
                    </small>

                </div>

            </div>


            <form method="GET"
                  action="{{ route('events.index') }}">

                <div class="row g-3">

                    {{-- Search --}}
                    <div class="col-lg-7">

                        <label for="event-search"
                               class="form-label">

                            <i class="bi bi-search me-1"
                               aria-hidden="true"></i>

                            Search Events

                        </label>


                        <input type="search"
                               id="event-search"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Search events and webinars...">

                    </div>


                    {{-- Type --}}
                    <div class="col-lg-3">

                        <label for="event-type"
                               class="form-label">

                            <i class="bi bi-funnel me-1"
                               aria-hidden="true"></i>

                            Event Type

                        </label>


                        <select name="type"
                                id="event-type"
                                class="form-select">

                            <option value="">
                                All Types
                            </option>


                            <option value="event"
                                @selected(
                                    request('type') === 'event'
                                )>

                                Events

                            </option>


                            <option value="webinar"
                                @selected(
                                    request('type') === 'webinar'
                                )>

                                Webinars

                            </option>

                        </select>

                    </div>


                    {{-- Search Button --}}
                    <div class="col-lg-2 d-flex align-items-end">

                        <button type="submit"
                                class="btn
                                       btn-aq-primary
                                       w-100">

                            <i class="bi bi-search me-1"
                               aria-hidden="true"></i>

                            Search

                        </button>

                    </div>

                </div>


                {{-- Active Filters --}}
                @if(
                    request()->filled('search')
                    ||
                    request()->filled('type')
                )

                    <div class="d-flex
                                flex-wrap
                                justify-content-between
                                align-items-center
                                gap-2
                                mt-3
                                pt-3
                                border-top">

                        <div class="small text-muted">

                            <i class="bi bi-funnel-fill me-1"
                               aria-hidden="true"></i>

                            Filters are currently applied.

                        </div>


                        <a href="{{ route('events.index') }}"
                           class="btn
                                  btn-sm
                                  btn-aq-outline">

                            <i class="bi bi-x-circle me-1"
                               aria-hidden="true"></i>

                            Clear Filters

                        </a>

                    </div>

                @endif

            </form>

        </div>


        {{-- =====================================================
             EVENT CARDS
        ====================================================== --}}

        <div class="row g-4">

            @forelse($events as $event)

                <div class="col-lg-4 col-md-6">

                    <article class="aq-event-card
                                    event-list-card">

                        {{-- Header --}}
                        <div class="d-flex
                                    justify-content-between
                                    align-items-start
                                    gap-2
                                    mb-3">

                            <span class="event-type-badge">

                                @if($event->type === 'webinar')

                                    <i class="bi bi-camera-video me-1"
                                       aria-hidden="true"></i>

                                @else

                                    <i class="bi bi-calendar-event me-1"
                                       aria-hidden="true"></i>

                                @endif

                                {{ ucfirst($event->type) }}

                            </span>


                            <span class="event-card-date">

                                <i class="bi bi-calendar3 me-1"
                                   aria-hidden="true"></i>

                                {{ $event
                                    ->starts_at
                                    ->format('d M Y')
                                }}

                            </span>

                        </div>


                        {{-- Title --}}
                        <h2 class="h5 fw-bold mb-3">

                            <a href="{{ route(
                                    'events.show',
                                    $event
                                ) }}"
                               class="question-title">

                                {{ $event->title }}

                            </a>

                        </h2>


                        {{-- Meta --}}
                        <div class="event-card-meta mb-3">

                            <div>

                                <i class="bi bi-clock"
                                   aria-hidden="true"></i>

                                {{ $event
                                    ->starts_at
                                    ->format('H:i')
                                }}

                            </div>


                            <div>

                                @if($event->type === 'webinar')

                                    <i class="bi bi-globe2"
                                       aria-hidden="true"></i>

                                    Online Webinar

                                @else

                                    <i class="bi bi-geo-alt"
                                       aria-hidden="true"></i>

                                    {{ $event->location }}

                                @endif

                            </div>

                        </div>


                        {{-- Description --}}
                        <p class="text-muted
                                  event-list-description">

                            {{ \Illuminate\Support\Str::limit(
                                $event->description,
                                150
                            ) }}

                        </p>


                        {{-- Footer --}}
                        <div class="event-list-footer">

                            <small class="event-registration-count">

                                <i class="bi bi-people me-1"
                                   aria-hidden="true"></i>

                                <strong>
                                    {{ $event->registered_count }}
                                </strong>

                                registered

                            </small>


                            <a href="{{ route(
                                    'events.show',
                                    $event
                                ) }}"
                               class="btn
                                      btn-aq-outline
                                      btn-sm">

                                <i class="bi bi-arrow-right-circle me-1"
                                   aria-hidden="true"></i>

                                View Details

                            </a>

                        </div>

                    </article>

                </div>


            @empty

                <div class="col-12">


                    @if(
                        request()->filled('search')
                        ||
                        request()->filled('type')
                    )

                        <div class="dashboard-card
                                    text-center
                                    py-5">

                            <div class="event-empty-icon"
                                 aria-hidden="true">

                                <i class="bi bi-search"></i>

                            </div>


                            <h2 class="h5 fw-bold mb-2">
                                No Matching Events
                            </h2>


                            <p class="text-muted mb-4">
                                We couldn't find any events or
                                webinars matching your current
                                search or event type.
                            </p>


                            <a href="{{ route('events.index') }}"
                               class="btn btn-aq-primary">

                                <i class="bi bi-x-circle me-1"
                                   aria-hidden="true"></i>

                                Clear Filters

                            </a>

                        </div>


                    @else

                        <div class="dashboard-card
                                    text-center
                                    py-5">

                            <div class="event-empty-icon"
                                 aria-hidden="true">

                                <i class="bi bi-calendar-x"></i>

                            </div>


                            <h2 class="h5 fw-bold mb-2">
                                No Upcoming Events
                            </h2>


                            <p class="text-muted mb-4">
                                There are currently no upcoming
                                AQDesk events or webinars available.
                                New learning activities will appear
                                here when published.
                            </p>


                            <a href="{{ route('home') }}"
                               class="btn btn-aq-primary">

                                <i class="bi bi-house-door me-1"
                                   aria-hidden="true"></i>

                                Return Home

                            </a>

                        </div>

                    @endif

                </div>

            @endforelse

        </div>


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}

        @if($events->hasPages())

            <div class="mt-4">

                {{ $events->links() }}

            </div>

        @endif

    </div>

</section>

@endsection