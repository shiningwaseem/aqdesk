@extends('layouts.app')

@section(
    'title',
    'Edit Announcement - AQDesk'
)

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

                            <i class="bi bi-pencil-square
                                      admin-title-icon"
                               aria-hidden="true"></i>

                            Edit Announcement

                        </h1>


                        <p class="dashboard-subtitle mb-0">

                            <i class="bi bi-megaphone me-1"
                               aria-hidden="true"></i>

                            {{ $announcement->title }}

                        </p>

                    </div>


                    <a href="{{ route(
                            'admin.announcements.index'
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

                                @foreach(
                                    $errors->all()
                                    as $error
                                )

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    </div>

                @endif


                {{-- =================================================
                     SUMMARY
                ================================================== --}}

                <div class="admin-announcement-summary mb-4">

                    <span class="admin-announcement-summary-icon"
                          aria-hidden="true">

                        <i class="bi bi-megaphone"></i>

                    </span>


                    <div class="flex-grow-1">

                        <strong>
                            {{ $announcement->title }}
                        </strong>


                        <div class="small text-muted mt-1">

                            <i class="bi bi-person me-1"
                               aria-hidden="true"></i>

                            Created by

                            {{ $announcement
                                ->creator
                                ->name
                            }}

                        </div>

                    </div>


                    <span class="
                        announcement-status
                        announcement-status-{{ $announcement->status }}
                    ">

                        @if(
                            $announcement->status
                            === 'published'
                        )

                            <i class="bi bi-check-circle me-1"
                               aria-hidden="true"></i>

                        @else

                            <i class="bi bi-pencil-square me-1"
                               aria-hidden="true"></i>

                        @endif


                        {{ ucfirst(
                            $announcement->status
                        ) }}

                    </span>

                </div>


                {{-- =================================================
                     FORM
                ================================================== --}}

                <div class="dashboard-card">

                    <div class="admin-form-heading mb-4">

                        <span class="admin-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-file-earmark-text"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Announcement Details
                            </h2>


                            <p class="small text-muted mb-0">

                                Update the community content
                                or publishing status.

                            </p>

                        </div>

                    </div>


                    <form method="POST"
                          action="{{ route(
                              'admin.announcements.update',
                              $announcement
                          ) }}">

                        @csrf
                        @method('PUT')


                        @include(
                            'admin.announcements._form'
                        )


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
                                    'admin.announcements.index'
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