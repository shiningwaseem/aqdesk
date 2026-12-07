@extends('layouts.app')

@section('title', 'Applicants - AQDesk')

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

                    <i class="bi bi-people
                              admin-title-icon"
                       aria-hidden="true"></i>

                    Applicants

                </h1>


                <p class="dashboard-subtitle mb-0">

                    <i class="bi bi-briefcase me-1"
                       aria-hidden="true"></i>

                    {{ $opportunity->title }}

                    <span class="mx-1">
                        &mdash;
                    </span>

                    <i class="bi bi-building me-1"
                       aria-hidden="true"></i>

                    {{ $opportunity->company_name }}

                </p>

            </div>


            <a href="{{ route(
                    'admin.opportunities.index'
                ) }}"
               class="btn btn-aq-outline">

                <i class="bi bi-arrow-left me-1"
                   aria-hidden="true"></i>

                Back to Opportunities

            </a>

        </div>


        {{-- =====================================================
             OPPORTUNITY SUMMARY
        ====================================================== --}}

        <div class="admin-application-opportunity-summary mb-4">

            <span class="admin-application-summary-icon"
                  aria-hidden="true">

                @if($opportunity->type === 'internship')

                    <i class="bi bi-mortarboard"></i>

                @else

                    <i class="bi bi-briefcase"></i>

                @endif

            </span>


            <div class="flex-grow-1">

                <strong>
                    {{ $opportunity->title }}
                </strong>


                <div class="small text-muted mt-1">

                    <i class="bi bi-building me-1"
                       aria-hidden="true"></i>

                    {{ $opportunity->company_name }}

                </div>

            </div>


            <span class="application-status
                status-{{ $opportunity->status }}">

                {{ ucfirst($opportunity->status) }}

            </span>

        </div>


        {{-- =====================================================
             APPLICATIONS TABLE
        ====================================================== --}}

        <div class="dashboard-card">

            <div class="d-flex
                        align-items-center
                        gap-2
                        mb-3">

                <span class="admin-section-icon"
                      aria-hidden="true">

                    <i class="bi bi-file-earmark-person"></i>

                </span>


                <div>

                    <h2 class="h5 fw-bold mb-0">
                        Submitted Applications
                    </h2>


                    <p class="small text-muted mb-0">
                        Review applicants and their submitted CVs.
                    </p>

                </div>

            </div>


            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>

                                <i class="bi bi-person me-1"
                                   aria-hidden="true"></i>

                                Applicant

                            </th>


                            <th>

                                <i class="bi bi-activity me-1"
                                   aria-hidden="true"></i>

                                Status

                            </th>


                            <th>

                                <i class="bi bi-calendar-check me-1"
                                   aria-hidden="true"></i>

                                Submitted

                            </th>


                            <th>

                                <i class="bi bi-file-earmark-person me-1"
                                   aria-hidden="true"></i>

                                Resume

                            </th>


                            <th class="text-end">

                                <i class="bi bi-gear me-1"
                                   aria-hidden="true"></i>

                                Action

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($applications as $application)

                            <tr>

                                {{-- Applicant --}}
                                <td>

                                    <div class="admin-user-cell">

                                        <span class="admin-user-avatar"
                                              aria-hidden="true">

                                            {{ strtoupper(
                                                substr(
                                                    $application->user->name,
                                                    0,
                                                    1
                                                )
                                            ) }}

                                        </span>


                                        <div>

                                            <strong>
                                                {{ $application->user->name }}
                                            </strong>


                                            <div class="small
                                                        text-muted
                                                        admin-user-email">

                                                <i class="bi bi-envelope me-1"
                                                   aria-hidden="true"></i>

                                                {{ $application->user->email }}

                                            </div>

                                        </div>

                                    </div>

                                </td>


                                {{-- Status --}}
                                <td>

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


                                        {{ ucfirst(
                                            $application->status
                                        ) }}

                                    </span>

                                </td>


                                {{-- Submitted --}}
                                <td>

                                    @if($application->submitted_at)

                                        <span class="admin-table-meta">

                                            <i class="bi bi-clock"
                                               aria-hidden="true"></i>

                                            {{ $application
                                                ->submitted_at
                                                ->format('d M Y H:i')
                                            }}

                                        </span>

                                    @else

                                        <span class="text-muted">

                                            <i class="bi bi-dash-circle me-1"
                                               aria-hidden="true"></i>

                                            Not submitted

                                        </span>

                                    @endif

                                </td>


                                {{-- Resume --}}
                                <td>

                                    @if($application->resume_path)

                                        <a href="{{ route(
                                                'admin.applications.resume',
                                                $application
                                            ) }}"
                                           class="btn
                                                  btn-sm
                                                  btn-aq-outline">

                                            <i class="bi bi-download me-1"
                                               aria-hidden="true"></i>

                                            Download CV

                                        </a>

                                    @else

                                        <span class="admin-table-meta">

                                            <i class="bi bi-file-earmark-x"
                                               aria-hidden="true"></i>

                                            Not attached

                                        </span>

                                    @endif

                                </td>


                                {{-- Action --}}
                                <td class="text-end">

                                    <a href="{{ route(
                                            'admin.applications.show',
                                            $application
                                        ) }}"
                                       class="btn
                                              btn-sm
                                              btn-aq-primary">

                                        <i class="bi bi-eye me-1"
                                           aria-hidden="true"></i>

                                        Review

                                    </a>

                                </td>

                            </tr>


                        @empty

                            <tr>

                                <td colspan="5"
                                    class="py-5">

                                    <div class="admin-table-empty">

                                        <span class="admin-table-empty-icon"
                                              aria-hidden="true">

                                            <i class="bi bi-file-earmark-person"></i>

                                        </span>


                                        <strong>
                                            No submitted applications yet
                                        </strong>


                                        <p class="small
                                                  text-muted
                                                  mb-0">

                                            Submitted applications for this
                                            opportunity will appear here.

                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}

        <div class="mt-4">

            {{ $applications->links() }}

        </div>

    </div>

</section>

@endsection