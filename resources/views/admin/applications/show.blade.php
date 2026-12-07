@extends('layouts.app')

@section('title', 'Review Application - AQDesk')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        {{-- =====================================================
             BACK
        ====================================================== --}}

        <div class="mb-4">

            <a href="{{ route(
                    'admin.opportunities.applications.index',
                    $application->opportunity
                ) }}"
               class="admin-back-link">

                <i class="bi bi-arrow-left"
                   aria-hidden="true"></i>

                Back to Applicants

            </a>

        </div>


        <div class="row g-4">

            {{-- =================================================
                 APPLICATION DETAILS
            ================================================== --}}

            <div class="col-lg-8">

                <div class="dashboard-card mb-4">

                    {{-- Opportunity Header --}}
                    <div class="admin-application-header">

                        <span class="admin-application-header-icon"
                              aria-hidden="true">

                            @if(
                                $application->opportunity->type
                                === 'internship'
                            )

                                <i class="bi bi-mortarboard"></i>

                            @else

                                <i class="bi bi-briefcase"></i>

                            @endif

                        </span>


                        <div>

                            <span class="opportunity-type">

                                @if(
                                    $application->opportunity->type
                                    === 'internship'
                                )

                                    <i class="bi bi-mortarboard me-1"
                                       aria-hidden="true"></i>

                                @else

                                    <i class="bi bi-briefcase me-1"
                                       aria-hidden="true"></i>

                                @endif


                                {{ ucfirst(
                                    $application->opportunity->type
                                ) }}

                            </span>


                            <h1 class="h3 fw-bold mt-3 mb-2">

                                {{ $application
                                    ->opportunity
                                    ->title
                                }}

                            </h1>


                            <p class="text-muted mb-0">

                                <i class="bi bi-building me-1"
                                   aria-hidden="true"></i>

                                {{ $application
                                    ->opportunity
                                    ->company_name
                                }}

                            </p>

                        </div>

                    </div>


                    <hr class="my-4">


                    {{-- =================================================
                         APPLICANT
                    ================================================== --}}

                    <div class="admin-application-section-heading">

                        <span class="admin-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-person-vcard"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Applicant
                            </h2>


                            <p class="small text-muted mb-0">
                                Applicant profile and account information.
                            </p>

                        </div>

                    </div>


                    {{-- Name --}}
                    <div class="profile-info-row
                                profile-info-row-modern">

                        <div class="profile-info-label">

                            <i class="bi bi-person"
                               aria-hidden="true"></i>

                            Name

                        </div>


                        <div>
                            {{ $application->user->name }}
                        </div>

                    </div>


                    {{-- Email --}}
                    <div class="profile-info-row
                                profile-info-row-modern">

                        <div class="profile-info-label">

                            <i class="bi bi-envelope"
                               aria-hidden="true"></i>

                            Email

                        </div>


                        <div class="admin-application-value">

                            {{ $application->user->email }}

                        </div>

                    </div>


                    {{-- Headline --}}
                    <div class="profile-info-row
                                profile-info-row-modern">

                        <div class="profile-info-label">

                            <i class="bi bi-briefcase"
                               aria-hidden="true"></i>

                            Headline

                        </div>


                        <div>

                            @if($application->user->profile?->headline)

                                {{ $application
                                    ->user
                                    ->profile
                                    ->headline
                                }}

                            @else

                                <span class="profile-not-provided">

                                    <i class="bi bi-dash-circle me-1"
                                       aria-hidden="true"></i>

                                    Not provided

                                </span>

                            @endif

                        </div>

                    </div>


                    {{-- Institution --}}
                    <div class="profile-info-row
                                profile-info-row-modern">

                        <div class="profile-info-label">

                            <i class="bi bi-building"
                               aria-hidden="true"></i>

                            Institution

                        </div>


                        <div>

                            @if(
                                $application
                                    ->user
                                    ->profile?->institution
                            )

                                {{ $application
                                    ->user
                                    ->profile
                                    ->institution
                                }}

                            @else

                                <span class="profile-not-provided">

                                    <i class="bi bi-dash-circle me-1"
                                       aria-hidden="true"></i>

                                    Not provided

                                </span>

                            @endif

                        </div>

                    </div>


                    {{-- =================================================
                         COVER LETTER
                    ================================================== --}}

                    <div class="admin-application-section-heading
                                mt-5">

                        <span class="admin-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-file-earmark-text"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Cover Letter
                            </h2>


                            <p class="small text-muted mb-0">
                                Message submitted with the application.
                            </p>

                        </div>

                    </div>


                    <div class="question-body
                                admin-cover-letter">

                        <i class="bi bi-quote
                                  admin-cover-letter-icon"
                           aria-hidden="true"></i>


                        <div>

                            {!! nl2br(
                                e(
                                    $application->cover_letter
                                    ?? 'No cover letter provided.'
                                )
                            ) !!}

                        </div>

                    </div>


                    {{-- Resume --}}
                    @if($application->resume_path)

                        <div class="admin-resume-card mt-4">

                            <span class="admin-resume-icon"
                                  aria-hidden="true">

                                <i class="bi bi-file-earmark-person"></i>

                            </span>


                            <div class="flex-grow-1">

                                <strong>
                                    Resume / CV
                                </strong>


                                <div class="small text-muted">
                                    Applicant's uploaded resume file.
                                </div>

                            </div>


                            <a href="{{ route(
                                    'admin.applications.resume',
                                    $application
                                ) }}"
                               class="btn btn-aq-outline">

                                <i class="bi bi-download me-1"
                                   aria-hidden="true"></i>

                                Download Resume / CV

                            </a>

                        </div>

                    @else

                        <div class="admin-resume-card
                                    admin-resume-card-empty
                                    mt-4">

                            <span class="admin-resume-icon"
                                  aria-hidden="true">

                                <i class="bi bi-file-earmark-x"></i>

                            </span>


                            <div>

                                <strong>
                                    No Resume Attached
                                </strong>


                                <div class="small text-muted">
                                    This application does not include a resume.
                                </div>

                            </div>

                        </div>

                    @endif

                </div>

            </div>


            {{-- =================================================
                 STATUS PANEL
            ================================================== --}}

            <div class="col-lg-4">

                <div class="dashboard-card">

                    <div class="admin-application-status-heading">

                        <span class="admin-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-clipboard-check"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Application Status
                            </h2>


                            <p class="small text-muted mb-0">
                                Review and update this application.
                            </p>

                        </div>

                    </div>


                    {{-- Current Status --}}
                    <div class="admin-current-status mt-4 mb-4">

                        <span class="small text-muted">
                            Current Status
                        </span>


                        <div class="mt-2">

                            <span class="application-status
                                status-{{ $application->status }}">

                                @if($application->status === 'submitted')

                                    <i class="bi bi-send-check me-1"
                                       aria-hidden="true"></i>

                                @elseif($application->status === 'reviewing')

                                    <i class="bi bi-search me-1"
                                       aria-hidden="true"></i>

                                @elseif($application->status === 'accepted')

                                    <i class="bi bi-check-circle me-1"
                                       aria-hidden="true"></i>

                                @elseif($application->status === 'rejected')

                                    <i class="bi bi-x-circle me-1"
                                       aria-hidden="true"></i>

                                @endif


                                {{ ucfirst($application->status) }}

                            </span>

                        </div>

                    </div>


                    {{-- Status Form --}}
                    <form method="POST"
                          action="{{ route(
                              'admin.applications.status',
                              $application
                          ) }}">

                        @csrf
                        @method('PATCH')


                        <div class="mb-3">

                            <label for="status"
                                   class="form-label">

                                <i class="bi bi-arrow-repeat me-1"
                                   aria-hidden="true"></i>

                                Change Status

                            </label>


                            <select name="status"
                                    id="status"
                                    class="form-select"
                                    required>

                                <option value="submitted"
                                    @selected(
                                        $application->status
                                        === 'submitted'
                                    )>

                                    Submitted

                                </option>


                                <option value="reviewing"
                                    @selected(
                                        $application->status
                                        === 'reviewing'
                                    )>

                                    Reviewing

                                </option>


                                <option value="accepted"
                                    @selected(
                                        $application->status
                                        === 'accepted'
                                    )>

                                    Accepted

                                </option>


                                <option value="rejected"
                                    @selected(
                                        $application->status
                                        === 'rejected'
                                    )>

                                    Rejected

                                </option>

                            </select>

                        </div>


                        <button type="submit"
                                class="btn
                                       btn-aq-primary
                                       w-100">

                            <i class="bi bi-check2-circle me-1"
                               aria-hidden="true"></i>

                            Update Status

                        </button>

                    </form>


                    {{-- Submitted Date --}}
                    @if($application->submitted_at)

                        <hr>


                        <div class="admin-application-submitted">

                            <i class="bi bi-clock-history"
                               aria-hidden="true"></i>


                            <div>

                                <span>
                                    Submitted
                                </span>


                                <strong>

                                    {{ $application
                                        ->submitted_at
                                        ->format('d M Y H:i')
                                    }}

                                </strong>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</section>

@endsection