@extends('layouts.app')

@section('title', 'Manage Opportunities - AQDesk')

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

                    <i class="bi bi-briefcase
                              admin-title-icon"
                       aria-hidden="true"></i>

                    Manage Opportunities

                </h1>


                <p class="dashboard-subtitle mb-0">
                    Create and manage AQDesk jobs and internships.
                </p>

            </div>


            <a href="{{ route(
                    'admin.opportunities.create'
                ) }}"
               class="btn btn-aq-primary px-4">

                <i class="bi bi-plus-circle me-1"
                   aria-hidden="true"></i>

                Create Opportunity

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

                    <i class="bi bi-briefcase-fill"></i>

                </span>


                <div>

                    <h2 class="h5 fw-bold mb-0">
                        Jobs & Internships
                    </h2>

                    <p class="small text-muted mb-0">
                        Review published, draft and closed opportunities.
                    </p>

                </div>

            </div>


            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>

                                <i class="bi bi-briefcase me-1"
                                   aria-hidden="true"></i>

                                Opportunity

                            </th>

                            <th>

                                <i class="bi bi-tag me-1"
                                   aria-hidden="true"></i>

                                Type

                            </th>

                            <th>

                                <i class="bi bi-activity me-1"
                                   aria-hidden="true"></i>

                                Status

                            </th>

                            <th>

                                <i class="bi bi-calendar-event me-1"
                                   aria-hidden="true"></i>

                                Deadline

                            </th>

                            <th>

                                <i class="bi bi-people me-1"
                                   aria-hidden="true"></i>

                                Applications

                            </th>

                            <th class="text-end">

                                <i class="bi bi-gear me-1"
                                   aria-hidden="true"></i>

                                Action

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($opportunities as $opportunity)

                            <tr>

                                {{-- Opportunity --}}
                                <td>

                                    <strong>
                                        {{ $opportunity->title }}
                                    </strong>


                                    <div class="small
                                                text-muted
                                                mt-1">

                                        <i class="bi bi-building me-1"
                                           aria-hidden="true"></i>

                                        {{ $opportunity->company_name }}

                                    </div>

                                </td>


                                {{-- Type --}}
                                <td>

                                    <span class="admin-opportunity-type">

                                        @if($opportunity->type === 'internship')

                                            <i class="bi bi-mortarboard"
                                               aria-hidden="true"></i>

                                        @else

                                            <i class="bi bi-briefcase"
                                               aria-hidden="true"></i>

                                        @endif


                                        {{ ucfirst($opportunity->type) }}

                                    </span>

                                </td>


                                {{-- Status --}}
                                <td>

                                    <span class="application-status
                                        status-{{ $opportunity->status }}">

                                        @if($opportunity->status === 'published')

                                            <i class="bi bi-check-circle me-1"
                                               aria-hidden="true"></i>

                                        @elseif($opportunity->status === 'closed')

                                            <i class="bi bi-lock me-1"
                                               aria-hidden="true"></i>

                                        @else

                                            <i class="bi bi-pencil-square me-1"
                                               aria-hidden="true"></i>

                                        @endif


                                        {{ ucfirst($opportunity->status) }}

                                    </span>

                                </td>


                                {{-- Deadline --}}
                                <td>

                                    <span class="admin-table-meta">

                                        @if($opportunity->deadline)

                                            <i class="bi bi-calendar-check"
                                               aria-hidden="true"></i>

                                            {{ $opportunity
                                                ->deadline
                                                ->format('d M Y')
                                            }}

                                        @else

                                            <i class="bi bi-calendar-x"
                                               aria-hidden="true"></i>

                                            No deadline

                                        @endif

                                    </span>

                                </td>


                                {{-- Applications --}}
                                <td>

                                    <a href="{{ route(
                                            'admin.opportunities.applications.index',
                                            $opportunity
                                        ) }}"
                                       class="btn
                                              btn-sm
                                              btn-aq-outline">

                                        <i class="bi bi-people me-1"
                                           aria-hidden="true"></i>

                                        {{ $opportunity->applications_count }}

                                        Applicants

                                    </a>

                                </td>


                                {{-- Action --}}
                                <td class="text-end">

                                    <a href="{{ route(
                                            'admin.opportunities.edit',
                                            $opportunity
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

                                <td colspan="6"
                                    class="py-5">

                                    <div class="admin-table-empty">

                                        <span class="admin-table-empty-icon"
                                              aria-hidden="true">

                                            <i class="bi bi-briefcase"></i>

                                        </span>


                                        <strong>
                                            No opportunities have been created
                                        </strong>


                                        <p class="text-muted small mb-2">
                                            Create your first AQDesk job or internship.
                                        </p>


                                        <a href="{{ route(
                                                'admin.opportunities.create'
                                            ) }}"
                                           class="btn
                                                  btn-aq-primary
                                                  btn-sm">

                                            <i class="bi bi-plus-circle me-1"
                                               aria-hidden="true"></i>

                                            Create Opportunity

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
            {{ $opportunities->links() }}
        </div>

    </div>

</section>

@endsection