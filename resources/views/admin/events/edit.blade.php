@extends('layouts.app')

@section('title', 'Edit Event - AQDesk')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-9">

                {{-- =================================================
                     HEADER
                ================================================== --}}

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

                            <i class="bi bi-calendar2-check
                                      admin-title-icon"
                               aria-hidden="true"></i>

                            Edit Event / Webinar

                        </h1>


                        <p class="dashboard-subtitle mb-0">

                            @if($event->type === 'webinar')

                                <i class="bi bi-camera-video me-1"
                                   aria-hidden="true"></i>

                            @else

                                <i class="bi bi-calendar-event me-1"
                                   aria-hidden="true"></i>

                            @endif

                            {{ $event->title }}

                        </p>

                    </div>


                    <a href="{{ route(
                            'admin.events.index'
                        ) }}"
                       class="btn btn-aq-outline">

                        <i class="bi bi-arrow-left me-1"
                           aria-hidden="true"></i>

                        Back

                    </a>

                </div>


                {{-- =================================================
                     VALIDATION
                ================================================== --}}

                @if($errors->any())

                    <div class="alert
                                alert-danger
                                admin-alert"
                         role="alert">

                        <i class="bi bi-exclamation-triangle-fill"
                           aria-hidden="true"></i>


                        <div>

                            <strong>
                                Please correct the following:
                            </strong>


                            <ul class="mb-0 mt-2">

                                @foreach($errors->all() as $error)

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    </div>

                @endif


                {{-- =================================================
                     EVENT SUMMARY
                ================================================== --}}

                <div class="admin-event-summary mb-4">

                    <span class="admin-event-summary-icon"
                          aria-hidden="true">

                        @if($event->type === 'webinar')

                            <i class="bi bi-camera-video"></i>

                        @else

                            <i class="bi bi-calendar-event"></i>

                        @endif

                    </span>


                    <div class="flex-grow-1">

                        <strong>
                            {{ $event->title }}
                        </strong>


                        <div class="small text-muted mt-1">

                            <i class="bi bi-clock me-1"
                               aria-hidden="true"></i>

                            {{ $event
                                ->starts_at
                                ->format('d M Y, H:i')
                            }}

                        </div>

                    </div>


                    <span class="
                        event-status
                        event-status-{{ $event->status }}
                    ">

                        {{ ucfirst($event->status) }}

                    </span>

                </div>


                {{-- =================================================
                     FORM CARD
                ================================================== --}}

                <div class="dashboard-card">

                    <div class="admin-form-heading mb-4">

                        <span class="admin-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-calendar2-check"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Event Details
                            </h2>


                            <p class="small text-muted mb-0">

                                Update schedule, access details,
                                capacity or publishing status.

                            </p>

                        </div>

                    </div>


                    <form method="POST"
                          action="{{ route(
                              'admin.events.update',
                              $event
                          ) }}">

                        @csrf
                        @method('PUT')


                        @include('admin.events._form')


                        <div class="d-flex
                                    flex-wrap
                                    gap-2
                                    mt-2">

                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           px-4">

                                <i class="bi bi-check2-circle me-1"
                                   aria-hidden="true"></i>

                                Save Changes

                            </button>


                            <a href="{{ route(
                                    'admin.events.index'
                                ) }}"
                               class="btn
                                      btn-aq-outline
                                      px-4">

                                <i class="bi bi-x-circle me-1"
                                   aria-hidden="true"></i>

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection