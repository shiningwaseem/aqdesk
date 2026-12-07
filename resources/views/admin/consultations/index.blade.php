@extends('layouts.app')

@section('title', 'Manage Consultations - AQDesk')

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

                    <i class="bi bi-person-workspace
                              admin-title-icon"
                       aria-hidden="true"></i>

                    Manage Consultations

                </h1>


                <p class="dashboard-subtitle mb-0">

                    Review client consultation requests,
                    proposals and progress.

                </p>

            </div>

        </div>


        {{-- =====================================================
             FILTERS
        ====================================================== --}}

        <div class="dashboard-card mb-4">

            <div class="d-flex
                        align-items-center
                        gap-2
                        mb-3">

                <span class="admin-section-icon"
                      aria-hidden="true">

                    <i class="bi bi-funnel"></i>

                </span>


                <div>

                    <h2 class="h5 fw-bold mb-0">
                        Find Consultations
                    </h2>


                    <p class="small text-muted mb-0">
                        Search by reference, subject or client details.
                    </p>

                </div>

            </div>


            <form method="GET"
                  action="{{ route(
                      'admin.consultations.index'
                  ) }}">

                <div class="row g-3">

                    <div class="col-lg-7">

                        <label for="consultation-search"
                               class="form-label">

                            <i class="bi bi-search me-1"
                               aria-hidden="true"></i>

                            Search

                        </label>


                        <input type="search"
                               name="search"
                               id="consultation-search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Search reference, subject, client or email...">

                    </div>


                    <div class="col-lg-3">

                        <label for="consultation-status"
                               class="form-label">

                            <i class="bi bi-activity me-1"
                               aria-hidden="true"></i>

                            Status

                        </label>


                        <select name="status"
                                id="consultation-status"
                                class="form-select">

                            <option value="">
                                All Statuses
                            </option>


                            @foreach([
                                'requested' => 'Requested',
                                'proposal_sent' => 'Proposal Sent',
                                'scheduled' => 'Scheduled',
                                'in_progress' => 'In Progress',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ] as $value => $label)

                                <option value="{{ $value }}"
                                    @selected(
                                        request('status')
                                        === $value
                                    )>

                                    {{ $label }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div class="col-lg-2
                                d-flex
                                align-items-end">

                        <button type="submit"
                                class="btn
                                       btn-aq-primary
                                       w-100">

                            <i class="bi bi-funnel me-1"
                               aria-hidden="true"></i>

                            Filter

                        </button>

                    </div>

                </div>

            </form>

        </div>


        {{-- =====================================================
             CONSULTATIONS TABLE
        ====================================================== --}}

        <div class="dashboard-card">

            <div class="d-flex
                        align-items-center
                        gap-2
                        mb-3">

                <span class="admin-section-icon"
                      aria-hidden="true">

                    <i class="bi bi-chat-square-text"></i>

                </span>


                <div>

                    <h2 class="h5 fw-bold mb-0">
                        Consultation Requests
                    </h2>


                    <p class="small text-muted mb-0">

                        Review proposals, appointment status
                        and client progress.

                    </p>

                </div>

            </div>


            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>

                                <i class="bi bi-hash me-1"
                                   aria-hidden="true"></i>

                                Reference

                            </th>


                            <th>

                                <i class="bi bi-person me-1"
                                   aria-hidden="true"></i>

                                Client

                            </th>


                            <th>

                                <i class="bi bi-chat-left-text me-1"
                                   aria-hidden="true"></i>

                                Subject

                            </th>


                            <th>

                                <i class="bi bi-activity me-1"
                                   aria-hidden="true"></i>

                                Status

                            </th>


                            <th>

                                <i class="bi bi-file-earmark-text me-1"
                                   aria-hidden="true"></i>

                                Proposal

                            </th>


                            <th>

                                <i class="bi bi-calendar3 me-1"
                                   aria-hidden="true"></i>

                                Requested

                            </th>


                            <th class="text-end">

                                <i class="bi bi-gear me-1"
                                   aria-hidden="true"></i>

                                Action

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse(
                            $consultations
                            as $consultation
                        )

                            <tr>

                                {{-- Reference --}}
                                <td>

                                    <span class="admin-consultation-reference">

                                        <i class="bi bi-hash"
                                           aria-hidden="true"></i>

                                        <strong>
                                            {{ $consultation->reference }}
                                        </strong>

                                    </span>

                                </td>


                                {{-- Client --}}
                                <td>

                                    <div class="admin-user-cell">

                                        <span class="admin-user-avatar"
                                              aria-hidden="true">

                                            {{ strtoupper(
                                                substr(
                                                    $consultation->user->name,
                                                    0,
                                                    1
                                                )
                                            ) }}

                                        </span>


                                        <div>

                                            <strong>
                                                {{ $consultation->user->name }}
                                            </strong>


                                            <div class="small
                                                        text-muted
                                                        admin-user-email">

                                                <i class="bi bi-envelope me-1"
                                                   aria-hidden="true"></i>

                                                {{ $consultation->user->email }}

                                            </div>

                                        </div>

                                    </div>

                                </td>


                                {{-- Subject --}}
                                <td>

                                    <span class="admin-consultation-subject">

                                        <i class="bi bi-chat-left-text"
                                           aria-hidden="true"></i>

                                        {{ \Illuminate\Support\Str::limit(
                                            $consultation->subject,
                                            45
                                        ) }}

                                    </span>

                                </td>


                                {{-- Status --}}
                                <td>

                                    <span class="
                                        consultation-status
                                        consultation-status-{{ $consultation->status }}
                                    ">

                                        @if($consultation->status === 'requested')

                                            <i class="bi bi-inbox me-1"
                                               aria-hidden="true"></i>

                                        @elseif($consultation->status === 'proposal_sent')

                                            <i class="bi bi-send me-1"
                                               aria-hidden="true"></i>

                                        @elseif($consultation->status === 'scheduled')

                                            <i class="bi bi-calendar-check me-1"
                                               aria-hidden="true"></i>

                                        @elseif($consultation->status === 'in_progress')

                                            <i class="bi bi-arrow-repeat me-1"
                                               aria-hidden="true"></i>

                                        @elseif($consultation->status === 'completed')

                                            <i class="bi bi-check-circle me-1"
                                               aria-hidden="true"></i>

                                        @elseif($consultation->status === 'cancelled')

                                            <i class="bi bi-x-circle me-1"
                                               aria-hidden="true"></i>

                                        @endif


                                        {{ ucwords(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $consultation->status
                                            )
                                        ) }}

                                    </span>

                                </td>


                                {{-- Proposal --}}
                                <td>

                                    @if(
                                        $consultation->proposal_status
                                        === 'none'
                                    )

                                        <span class="admin-table-meta">

                                            <i class="bi bi-file-earmark-x"
                                               aria-hidden="true"></i>

                                            Not Sent

                                        </span>

                                    @else

                                        <span class="
                                            consultation-proposal
                                            proposal-{{ $consultation->proposal_status }}
                                        ">

                                            @if(
                                                $consultation->proposal_status
                                                === 'pending'
                                            )

                                                <i class="bi bi-hourglass-split me-1"
                                                   aria-hidden="true"></i>

                                            @elseif(
                                                $consultation->proposal_status
                                                === 'accepted'
                                            )

                                                <i class="bi bi-check-circle me-1"
                                                   aria-hidden="true"></i>

                                            @elseif(
                                                $consultation->proposal_status
                                                === 'rejected'
                                            )

                                                <i class="bi bi-x-circle me-1"
                                                   aria-hidden="true"></i>

                                            @endif


                                            {{ ucfirst(
                                                $consultation
                                                    ->proposal_status
                                            ) }}

                                        </span>

                                    @endif

                                </td>


                                {{-- Requested --}}
                                <td>

                                    <span class="admin-table-meta">

                                        <i class="bi bi-calendar3"
                                           aria-hidden="true"></i>

                                        {{ $consultation
                                            ->created_at
                                            ->format('d M Y')
                                        }}

                                    </span>

                                </td>


                                {{-- Action --}}
                                <td class="text-end">

                                    <a href="{{ route(
                                            'admin.consultations.show',
                                            $consultation
                                        ) }}"
                                       class="btn
                                              btn-aq-outline
                                              btn-sm">

                                        <i class="bi bi-eye me-1"
                                           aria-hidden="true"></i>

                                        Review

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

                                            <i class="bi bi-person-workspace"></i>

                                        </span>


                                        <strong>
                                            No consultation requests found
                                        </strong>


                                        <p class="small
                                                  text-muted
                                                  mb-0">

                                            Try changing your search
                                            or status filter.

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

            {{ $consultations->links() }}

        </div>

    </div>

</section>

@endsection