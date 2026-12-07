@extends('layouts.app')

@section('title', 'Contact Messages - AQDesk')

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

                    <i class="bi bi-envelope-paper
                              admin-title-icon"
                       aria-hidden="true"></i>

                    Contact Messages

                </h1>


                <p class="dashboard-subtitle mb-0">

                    Review and manage messages submitted
                    through the AQDesk contact form.

                </p>

            </div>

        </div>


        {{-- =====================================================
             STATUS OVERVIEW
        ====================================================== --}}

        <div class="row g-3 mb-4">

            {{-- All --}}
            <div class="col-6 col-lg-3">

                <div class="dashboard-card
                            admin-message-stat
                            h-100">

                    <span class="admin-message-stat-icon"
                          aria-hidden="true">

                        <i class="bi bi-inbox"></i>

                    </span>


                    <div>

                        <div class="small text-muted mb-1">
                            All Messages
                        </div>


                        <div class="h4 fw-bold mb-0">
                            {{ $statusCounts['all'] }}
                        </div>

                    </div>

                </div>

            </div>


            {{-- New --}}
            <div class="col-6 col-lg-3">

                <div class="dashboard-card
                            admin-message-stat
                            h-100">

                    <span class="admin-message-stat-icon"
                          aria-hidden="true">

                        <i class="bi bi-envelope-exclamation"></i>

                    </span>


                    <div>

                        <div class="small text-muted mb-1">
                            New
                        </div>


                        <div class="h4 fw-bold mb-0">
                            {{ $statusCounts['new'] }}
                        </div>

                    </div>

                </div>

            </div>


            {{-- Read --}}
            <div class="col-6 col-lg-3">

                <div class="dashboard-card
                            admin-message-stat
                            h-100">

                    <span class="admin-message-stat-icon"
                          aria-hidden="true">

                        <i class="bi bi-envelope-open"></i>

                    </span>


                    <div>

                        <div class="small text-muted mb-1">
                            Read
                        </div>


                        <div class="h4 fw-bold mb-0">
                            {{ $statusCounts['read'] }}
                        </div>

                    </div>

                </div>

            </div>


            {{-- Resolved --}}
            <div class="col-6 col-lg-3">

                <div class="dashboard-card
                            admin-message-stat
                            h-100">

                    <span class="admin-message-stat-icon"
                          aria-hidden="true">

                        <i class="bi bi-check2-circle"></i>

                    </span>


                    <div>

                        <div class="small text-muted mb-1">
                            Resolved
                        </div>


                        <div class="h4 fw-bold mb-0">
                            {{ $statusCounts['resolved'] }}
                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             SEARCH / FILTERS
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
                        Find Messages
                    </h2>


                    <p class="small text-muted mb-0">

                        Search by sender details or
                        filter by message status.

                    </p>

                </div>

            </div>


            <form method="GET"
                  action="{{ route(
                      'admin.contact-messages.index'
                  ) }}">

                <div class="row g-3">

                    <div class="col-lg-7">

                        <label for="q"
                               class="form-label">

                            <i class="bi bi-search me-1"
                               aria-hidden="true"></i>

                            Search Messages

                        </label>


                        <input type="search"
                               name="q"
                               id="q"
                               class="form-control"
                               value="{{ request('q') }}"
                               placeholder="Search by name, email or subject">

                    </div>


                    <div class="col-lg-3">

                        <label for="status"
                               class="form-label">

                            <i class="bi bi-activity me-1"
                               aria-hidden="true"></i>

                            Status

                        </label>


                        <select name="status"
                                id="status"
                                class="form-select">

                            <option value="">
                                All Statuses
                            </option>


                            <option value="new"
                                @selected(
                                    request('status') === 'new'
                                )>

                                New

                            </option>


                            <option value="read"
                                @selected(
                                    request('status') === 'read'
                                )>

                                Read

                            </option>


                            <option value="resolved"
                                @selected(
                                    request('status') === 'resolved'
                                )>

                                Resolved

                            </option>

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


                @if(
                    request()->filled('q')
                    || request()->filled('status')
                )

                    <div class="mt-3">

                        <a href="{{ route(
                                'admin.contact-messages.index'
                            ) }}"
                           class="btn
                                  btn-aq-outline
                                  btn-sm">

                            <i class="bi bi-x-circle me-1"
                               aria-hidden="true"></i>

                            Clear Filters

                        </a>

                    </div>

                @endif

            </form>

        </div>


        {{-- =====================================================
             MESSAGES TABLE
        ====================================================== --}}

        <div class="dashboard-card">

            <div class="d-flex
                        align-items-center
                        gap-2
                        mb-3">

                <span class="admin-section-icon"
                      aria-hidden="true">

                    <i class="bi bi-envelope-paper-fill"></i>

                </span>


                <div>

                    <h2 class="h5 fw-bold mb-0">
                        Submitted Messages
                    </h2>


                    <p class="small text-muted mb-0">

                        Review sender enquiries and
                        update their status.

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

                                Sender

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

                                <i class="bi bi-clock-history me-1"
                                   aria-hidden="true"></i>

                                Received

                            </th>


                            <th class="text-end">

                                <i class="bi bi-gear me-1"
                                   aria-hidden="true"></i>

                                Action

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($messages as $message)

                            <tr>

                                {{-- Sender --}}
                                <td>

                                    <div class="admin-user-cell">

                                        <span class="admin-user-avatar"
                                              aria-hidden="true">

                                            {{ strtoupper(
                                                substr(
                                                    $message->name,
                                                    0,
                                                    1
                                                )
                                            ) }}

                                        </span>


                                        <div>

                                            <strong>
                                                {{ $message->name }}
                                            </strong>


                                            <div class="small
                                                        text-muted
                                                        admin-user-email">

                                                <i class="bi bi-envelope me-1"
                                                   aria-hidden="true"></i>

                                                {{ $message->email }}

                                            </div>


                                            @if($message->user)

                                                <div class="small mt-1">

                                                    <span class="badge
                                                                 text-bg-light
                                                                 admin-message-user-badge">

                                                        <i class="bi bi-person-check me-1"
                                                           aria-hidden="true"></i>

                                                        Registered User

                                                    </span>

                                                </div>

                                            @endif

                                        </div>

                                    </div>

                                </td>


                                {{-- Subject --}}
                                <td>

                                    <div class="fw-semibold">

                                        <i class="bi bi-chat-left-text me-1
                                                  text-secondary"
                                           aria-hidden="true"></i>

                                        {{ \Illuminate\Support\Str::limit(
                                            $message->subject,
                                            65
                                        ) }}

                                    </div>


                                    <div class="small
                                                text-muted
                                                mt-1
                                                admin-message-preview">

                                        {{ \Illuminate\Support\Str::limit(
                                            $message->message,
                                            80
                                        ) }}

                                    </div>

                                </td>


                                {{-- Status --}}
                                <td>

                                    @if($message->status === 'new')

                                        <span class="application-status
                                                     status-pending">

                                            <i class="bi bi-envelope-exclamation me-1"
                                               aria-hidden="true"></i>

                                            New

                                        </span>

                                    @elseif($message->status === 'read')

                                        <span class="application-status
                                                     status-accepted">

                                            <i class="bi bi-envelope-open me-1"
                                               aria-hidden="true"></i>

                                            Read

                                        </span>

                                    @else

                                        <span class="application-status
                                                     status-rejected">

                                            <i class="bi bi-check2-circle me-1"
                                               aria-hidden="true"></i>

                                            Resolved

                                        </span>

                                    @endif

                                </td>


                                {{-- Received --}}
                                <td>

                                    <span class="admin-table-meta">

                                        <i class="bi bi-calendar3"
                                           aria-hidden="true"></i>

                                        {{ $message->created_at->format(
                                            'd M Y'
                                        ) }}

                                    </span>


                                    <div class="small
                                                text-muted
                                                mt-1">

                                        <i class="bi bi-clock me-1"
                                           aria-hidden="true"></i>

                                        {{ $message->created_at->format(
                                            'h:i A'
                                        ) }}

                                    </div>

                                </td>


                                {{-- Action --}}
                                <td class="text-end">

                                    <a href="{{ route(
                                            'admin.contact-messages.show',
                                            $message
                                        ) }}"
                                       class="btn
                                              btn-aq-outline
                                              btn-sm">

                                        <i class="bi bi-eye me-1"
                                           aria-hidden="true"></i>

                                        View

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

                                            <i class="bi bi-inbox"></i>

                                        </span>


                                        <strong>
                                            No contact messages found
                                        </strong>


                                        <p class="small
                                                  text-muted
                                                  mb-0">

                                            New contact form submissions
                                            will appear here.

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

        @if($messages->hasPages())

            <div class="mt-4">

                {{ $messages->links() }}

            </div>

        @endif

    </div>

</section>

@endsection