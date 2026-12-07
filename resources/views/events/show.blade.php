@extends('layouts.app')

@section('title', $event->title . ' - AQDesk')

@section(
    'meta_description',
    \Illuminate\Support\Str::limit(
        \Illuminate\Support\Str::squish(
            strip_tags($event->description)
        ),
        155,
        ''
    )
)

@section(
    'canonical',
    route('events.show', $event)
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
                    'label' => 'Events & Webinars',
                    'url' => route('events.index')
                ],
                [
                    'label' => $event->title
                ]
            ]"
        />


        {{-- =====================================================
             VALIDATION ERRORS
        ====================================================== --}}

        @if($errors->any())

            <div class="alert alert-danger"
                 role="alert">

                <div class="d-flex
                            align-items-center
                            gap-2
                            mb-2">

                    <i class="bi bi-exclamation-triangle"
                       aria-hidden="true"></i>

                    <strong>
                        Please correct the following:
                    </strong>

                </div>

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        <div class="row g-4">

            {{-- =================================================
                 MAIN EVENT DETAILS
            ================================================== --}}

            <div class="col-lg-8">

                <article class="dashboard-card">

                    {{-- Type / Status --}}
                    <div class="d-flex
                                flex-wrap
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


                        <span class="event-status
                                     event-status-published">

                            <i class="bi bi-check-circle me-1"
                               aria-hidden="true"></i>

                            Published

                        </span>

                    </div>


                    {{-- Title --}}
                    <h1 class="h2 fw-bold mb-4">

                        @if($event->type === 'webinar')

                            <i class="bi bi-camera-video
                                      event-detail-title-icon"
                               aria-hidden="true"></i>

                        @else

                            <i class="bi bi-calendar-event
                                      event-detail-title-icon"
                               aria-hidden="true"></i>

                        @endif

                        {{ $event->title }}

                    </h1>


                    {{-- =================================================
                         EVENT META
                    ================================================== --}}

                    <div class="event-detail-meta
                                event-detail-meta-grid
                                mb-4">

                        {{-- Date --}}
                        <div class="event-detail-meta-item">

                            <span class="event-detail-meta-icon"
                                  aria-hidden="true">

                                <i class="bi bi-calendar3"></i>

                            </span>

                            <div>

                                <small>
                                    Date
                                </small>

                                <strong>

                                    {{ $event
                                        ->starts_at
                                        ->format('d M Y')
                                    }}

                                </strong>

                            </div>

                        </div>


                        {{-- Start --}}
                        <div class="event-detail-meta-item">

                            <span class="event-detail-meta-icon"
                                  aria-hidden="true">

                                <i class="bi bi-clock"></i>

                            </span>

                            <div>

                                <small>
                                    Start Time
                                </small>

                                <strong>

                                    {{ $event
                                        ->starts_at
                                        ->format('H:i')
                                    }}

                                </strong>

                            </div>

                        </div>


                        {{-- End --}}
                        @if($event->ends_at)

                            <div class="event-detail-meta-item">

                                <span class="event-detail-meta-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-clock-history"></i>

                                </span>

                                <div>

                                    <small>
                                        End Time
                                    </small>

                                    <strong>

                                        {{ $event
                                            ->ends_at
                                            ->format('H:i')
                                        }}

                                    </strong>

                                </div>

                            </div>

                        @endif


                        {{-- Location / Format --}}
                        <div class="event-detail-meta-item">

                            <span class="event-detail-meta-icon"
                                  aria-hidden="true">

                                @if($event->type === 'event')

                                    <i class="bi bi-geo-alt"></i>

                                @else

                                    <i class="bi bi-globe2"></i>

                                @endif

                            </span>

                            <div>

                                <small>

                                    {{
                                        $event->type === 'event'
                                            ? 'Location'
                                            : 'Format'
                                    }}

                                </small>

                                <strong>

                                    @if($event->type === 'event')

                                        {{ $event->location }}

                                    @else

                                        Online Webinar

                                    @endif

                                </strong>

                            </div>

                        </div>

                    </div>


                    <hr>


                    {{-- =================================================
                         DESCRIPTION
                    ================================================== --}}

                    <div class="event-about-heading">

                        <div class="event-section-icon"
                             aria-hidden="true">

                            <i class="bi bi-card-text"></i>

                        </div>

                        <div>

                            <span class="section-kicker">
                                Event Information
                            </span>

                            <h2 class="h5 fw-bold mb-0">

                                About this {{ $event->type }}

                            </h2>

                        </div>

                    </div>


                    <div class="question-body mt-3">

                        {!! nl2br(
                            e($event->description)
                        ) !!}

                    </div>


                    {{-- =================================================
                         WEBINAR ACCESS
                    ================================================== --}}

                    @if($event->type === 'webinar')

                        <div class="event-webinar-section">

                            <div class="event-about-heading">

                                <div class="event-section-icon
                                            event-section-icon-webinar"
                                     aria-hidden="true">

                                    <i class="bi bi-camera-video"></i>

                                </div>

                                <div>

                                    <span class="section-kicker">
                                        Online Access
                                    </span>

                                    <h2 class="h5 fw-bold mb-0">
                                        Webinar Access
                                    </h2>

                                </div>

                            </div>


                            @if($isRegistered)

                                <div class="alert
                                            alert-success
                                            mt-3
                                            mb-0">

                                    <div class="d-flex
                                                align-items-start
                                                gap-2">

                                        <i class="bi bi-check-circle-fill
                                                   mt-1"
                                           aria-hidden="true"></i>

                                        <div>

                                            <strong>
                                                You are registered.
                                            </strong>

                                            <p class="mb-3 mt-1">
                                                Your webinar access
                                                link is now available.
                                            </p>


                                            <a href="{{ $event->meeting_url }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="btn
                                                      btn-aq-primary
                                                      btn-sm">

                                                <i class="bi bi-camera-video me-1"
                                                   aria-hidden="true"></i>

                                                Join Webinar

                                                <i class="bi bi-box-arrow-up-right
                                                           ms-1"
                                                   aria-hidden="true"></i>

                                            </a>

                                        </div>

                                    </div>

                                </div>


                            @else

                                <div class="alert
                                            alert-light
                                            border
                                            mt-3
                                            mb-0">

                                    <i class="bi bi-lock me-1"
                                       aria-hidden="true"></i>

                                    The webinar meeting link will
                                    be available after successful
                                    registration.

                                </div>

                            @endif

                        </div>

                    @endif

                </article>

            </div>


            {{-- =================================================
                 REGISTRATION SIDEBAR
            ================================================== --}}

            <div class="col-lg-4">

                <aside class="dashboard-card
                              event-registration-card">

                    {{-- Heading --}}
                    <div class="event-registration-heading">

                        <span class="event-registration-heading-icon"
                              aria-hidden="true">

                            <i class="bi bi-ticket-perforated"></i>

                        </span>

                        <div>

                            <h2 class="h5 fw-bold mb-0">
                                Registration
                            </h2>

                            <small class="text-muted">
                                Attendance information
                            </small>

                        </div>

                    </div>


                    {{-- =================================================
                         REGISTERED
                    ================================================== --}}

                    <div class="event-registration-stat">

                        <span>

                            <i class="bi bi-people me-1"
                               aria-hidden="true"></i>

                            Registered

                        </span>

                        <strong>
                            {{ $registeredCount }}
                        </strong>

                    </div>


                    {{-- =================================================
                         CAPACITY
                    ================================================== --}}

                    <div class="event-registration-stat">

                        <span>

                            <i class="bi bi-person-bounding-box me-1"
                               aria-hidden="true"></i>

                            Capacity

                        </span>

                        <strong>

                            {{ $event->capacity ?? 'Unlimited' }}

                        </strong>

                    </div>


                    {{-- =================================================
                         SPACES LEFT
                    ================================================== --}}

                    @if($remainingSpots !== null)

                        <div class="event-registration-stat">

                            <span>

                                <i class="bi bi-person-plus me-1"
                                   aria-hidden="true"></i>

                                Spaces Left

                            </span>

                            <strong>
                                {{ $remainingSpots }}
                            </strong>

                        </div>

                    @endif


                    <hr>


                    {{-- =================================================
                         AUTHENTICATED USER
                    ================================================== --}}

                    @auth


                        {{-- Already Registered --}}
                        @if($isRegistered)

                            <div class="alert
                                        alert-success
                                        event-registration-alert">

                                <i class="bi bi-check-circle-fill"
                                   aria-hidden="true"></i>

                                <div>

                                    <strong>
                                        Registration confirmed
                                    </strong>

                                    <div class="small mt-1">
                                        You are registered for
                                        this {{ $event->type }}.
                                    </div>

                                </div>

                            </div>


                            <form method="POST"
                                  action="{{ route(
                                      'events.cancel',
                                      $event
                                  ) }}">

                                @csrf
                                @method('PATCH')


                                <button type="submit"
                                        class="btn
                                               btn-outline-danger
                                               w-100"
                                        onclick="return confirm(
                                            'Cancel your registration?'
                                        )">

                                    <i class="bi bi-x-circle me-1"
                                       aria-hidden="true"></i>

                                    Cancel Registration

                                </button>

                            </form>


                        {{-- Event Full --}}
                        @elseif($isFull)

                            <div class="alert
                                        alert-warning
                                        event-registration-alert
                                        mb-0">

                                <i class="bi bi-people-fill"
                                   aria-hidden="true"></i>

                                <div>

                                    <strong>
                                        Event Full
                                    </strong>

                                    <div class="small mt-1">

                                        This {{ $event->type }}
                                        has reached its maximum
                                        capacity.

                                    </div>

                                </div>

                            </div>


                        {{-- Event Started / Passed --}}
                        @elseif($event->starts_at->isPast())

                            <div class="alert
                                        alert-secondary
                                        event-registration-alert
                                        mb-0">

                                <i class="bi bi-clock-history"
                                   aria-hidden="true"></i>

                                <div>

                                    <strong>
                                        Registration Closed
                                    </strong>

                                    <div class="small mt-1">
                                        This {{ $event->type }}
                                        has already started.
                                    </div>

                                </div>

                            </div>


                        {{-- Register --}}
                        @else

                            <div class="event-registration-ready">

                                <div class="event-registration-ready-icon"
                                     aria-hidden="true">

                                    <i class="bi bi-calendar-check"></i>

                                </div>

                                <strong>
                                    Ready to join?
                                </strong>

                                <p class="small text-muted">
                                    Register now to reserve your
                                    place for this {{ $event->type }}.
                                </p>

                            </div>


                            <form method="POST"
                                  action="{{ route(
                                      'events.register',
                                      $event
                                  ) }}">

                                @csrf


                                <button type="submit"
                                        class="btn
                                               btn-aq-primary
                                               w-100">

                                    <i class="bi bi-check2-circle me-1"
                                       aria-hidden="true"></i>

                                    Register Now

                                </button>

                            </form>

                        @endif


                    {{-- =================================================
                         GUEST
                    ================================================== --}}

                    @else

                        <div class="event-registration-ready">

                            <div class="event-registration-ready-icon"
                                 aria-hidden="true">

                                <i class="bi bi-person-lock"></i>

                            </div>

                            <strong>
                                Sign in required
                            </strong>

                            <p class="small text-muted">
                                Sign in to register for
                                this {{ $event->type }}.
                            </p>

                        </div>


                        <a href="{{ route('login') }}"
                           class="btn
                                  btn-aq-primary
                                  w-100">

                            <i class="bi bi-box-arrow-in-right me-1"
                               aria-hidden="true"></i>

                            Login to Register

                        </a>

                    @endauth

                </aside>

            </div>

        </div>

    </div>

</section>

@endsection