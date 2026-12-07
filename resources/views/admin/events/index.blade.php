@extends('layouts.app')

@section('title', 'Manage Events - AQDesk')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <div class="d-flex
                    flex-column
                    flex-md-row
                    justify-content-between
                    align-items-md-center
                    gap-3
                    mb-4">

            <div>

                <span class="role-badge">

                    <i class="bi bi-shield-lock me-1"
                       aria-hidden="true"></i>

                    Administrator

                </span>


                <h1 class="dashboard-title h2 mt-3 mb-1">

                    <i class="bi bi-calendar-event
                              admin-title-icon"
                       aria-hidden="true"></i>

                    Manage Events

                </h1>


                <p class="dashboard-subtitle mb-0">

                    Create and manage AQDesk
                    events and webinars.

                </p>

            </div>


            <a href="{{ route(
                    'admin.events.create'
                ) }}"
               class="btn btn-aq-primary px-4">

                <i class="bi bi-plus-circle me-1"
                   aria-hidden="true"></i>

                Create Event

            </a>

        </div>


        {{-- =====================================================
             TABLE
        ====================================================== --}}

        <div class="dashboard-card">

            <div class="d-flex
                        align-items-center
                        gap-2
                        mb-3">

                <span class="admin-section-icon"
                      aria-hidden="true">

                    <i class="bi bi-calendar2-week"></i>

                </span>


                <div>

                    <h2 class="h5 fw-bold mb-0">
                        Events & Webinars
                    </h2>


                    <p class="small text-muted mb-0">

                        Review event schedules, registrations,
                        capacity and publishing status.

                    </p>

                </div>

            </div>


            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>

                                <i class="bi bi-calendar-event me-1"
                                   aria-hidden="true"></i>

                                Event

                            </th>


                            <th>

                                <i class="bi bi-tag me-1"
                                   aria-hidden="true"></i>

                                Type

                            </th>


                            <th>

                                <i class="bi bi-clock me-1"
                                   aria-hidden="true"></i>

                                Date

                            </th>


                            <th>

                                <i class="bi bi-activity me-1"
                                   aria-hidden="true"></i>

                                Status

                            </th>


                            <th>

                                <i class="bi bi-people me-1"
                                   aria-hidden="true"></i>

                                Registrations

                            </th>


                            <th>

                                <i class="bi bi-person-check me-1"
                                   aria-hidden="true"></i>

                                Capacity

                            </th>


                            <th class="text-end">

                                <i class="bi bi-gear me-1"
                                   aria-hidden="true"></i>

                                Action

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($events as $event)

                            <tr>

                                {{-- Event --}}
                                <td>

                                    <strong>
                                        {{ $event->title }}
                                    </strong>


                                    <div class="small
                                                text-muted
                                                mt-1">

                                        @if($event->type === 'event')

                                            <i class="bi bi-geo-alt me-1"
                                               aria-hidden="true"></i>

                                            {{ $event->location }}

                                        @else

                                            <i class="bi bi-camera-video me-1"
                                               aria-hidden="true"></i>

                                            Online Webinar

                                        @endif

                                    </div>

                                </td>


                                {{-- Type --}}
                                <td>

                                    <span class="admin-event-type">

                                        @if($event->type === 'webinar')

                                            <i class="bi bi-camera-video"
                                               aria-hidden="true"></i>

                                        @else

                                            <i class="bi bi-calendar-event"
                                               aria-hidden="true"></i>

                                        @endif


                                        {{ ucfirst($event->type) }}

                                    </span>

                                </td>


                                {{-- Date --}}
                                <td>

                                    <span class="admin-event-date">

                                        <i class="bi bi-calendar3"
                                           aria-hidden="true"></i>

                                        {{ $event
                                            ->starts_at
                                            ->format('d M Y')
                                        }}

                                    </span>


                                    <div class="small
                                                text-muted
                                                mt-1">

                                        <i class="bi bi-clock me-1"
                                           aria-hidden="true"></i>

                                        {{ $event
                                            ->starts_at
                                            ->format('H:i')
                                        }}

                                    </div>

                                </td>


                                {{-- Status --}}
                                <td>

                                    <span class="
                                        event-status
                                        event-status-{{ $event->status }}
                                    ">

                                        @if($event->status === 'published')

                                            <i class="bi bi-check-circle me-1"
                                               aria-hidden="true"></i>

                                        @elseif($event->status === 'completed')

                                            <i class="bi bi-flag me-1"
                                               aria-hidden="true"></i>

                                        @elseif($event->status === 'cancelled')

                                            <i class="bi bi-x-circle me-1"
                                               aria-hidden="true"></i>

                                        @else

                                            <i class="bi bi-pencil-square me-1"
                                               aria-hidden="true"></i>

                                        @endif


                                        {{ ucfirst(
                                            $event->status
                                        ) }}

                                    </span>

                                </td>


                                {{-- Registrations --}}
                                <td>

                                    <span class="admin-table-meta">

                                        <i class="bi bi-people"
                                           aria-hidden="true"></i>

                                        {{ $event->registrations_count }}

                                    </span>

                                </td>


                                {{-- Capacity --}}
                                <td>

                                    <span class="admin-table-meta">

                                        @if($event->capacity)

                                            <i class="bi bi-person-check"
                                               aria-hidden="true"></i>

                                            {{ $event->capacity }}

                                        @else

                                            <i class="bi bi-infinity"
                                               aria-hidden="true"></i>

                                            Unlimited

                                        @endif

                                    </span>

                                </td>


                                {{-- Action --}}
                                <td class="text-end">

                                    <a href="{{ route(
                                            'admin.events.edit',
                                            $event
                                        ) }}"
                                       class="btn
                                              btn-aq-outline
                                              btn-sm">

                                        <i class="bi bi-pencil-square me-1"
                                           aria-hidden="true"></i>

                                        Edit

                                    </a>

                                </td>

                            </tr>


                        @empty

                            <tr>

                                <td colspan="7"
                                    class="py-5">

                                    <div class="admin-table-empty">

                                        <span class="admin-table-empty-icon"
                                              aria-hidden="true">

                                            <i class="bi bi-calendar-x"></i>

                                        </span>


                                        <strong>
                                            No events have been created yet
                                        </strong>


                                        <p class="small
                                                  text-muted
                                                  mb-2">

                                            Create your first AQDesk
                                            event or webinar.

                                        </p>


                                        <a href="{{ route(
                                                'admin.events.create'
                                            ) }}"
                                           class="btn
                                                  btn-aq-primary
                                                  btn-sm">

                                            <i class="bi bi-plus-circle me-1"
                                               aria-hidden="true"></i>

                                            Create Event

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Pagination --}}
        <div class="mt-4">

            {{ $events->links() }}

        </div>

    </div>

</section>

@endsection