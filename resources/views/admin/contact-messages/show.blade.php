@extends('layouts.app')

@section('title', 'View Contact Message - AQDesk')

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

                    Contact Message

                </h1>


                <p class="dashboard-subtitle mb-0">

                    Review the complete message and update
                    its current status.

                </p>

            </div>


            <a href="{{ route(
                    'admin.contact-messages.index'
                ) }}"
               class="btn btn-aq-outline">

                <i class="bi bi-arrow-left me-1"
                   aria-hidden="true"></i>

                Back to Messages

            </a>

        </div>


        <div class="row g-4">

            {{-- =================================================
                 MESSAGE
            ================================================== --}}

            <div class="col-lg-8">

                <div class="dashboard-card">

                    {{-- Subject / Status --}}
                    <div class="d-flex
                                flex-wrap
                                justify-content-between
                                align-items-start
                                gap-3
                                mb-4">

                        <div class="admin-message-subject-heading">

                            <span class="admin-message-main-icon"
                                  aria-hidden="true">

                                <i class="bi bi-chat-left-text"></i>

                            </span>


                            <div>

                                <span class="section-kicker">

                                    <i class="bi bi-card-heading me-1"
                                       aria-hidden="true"></i>

                                    Subject

                                </span>


                                <h2 class="h4 fw-bold mt-2 mb-0">

                                    {{ $contactMessage->subject }}

                                </h2>

                            </div>

                        </div>


                        <div>

                            @if(
                                $contactMessage->status === 'new'
                            )

                                <span class="application-status
                                             status-pending">

                                    <i class="bi bi-envelope-exclamation me-1"
                                       aria-hidden="true"></i>

                                    New

                                </span>

                            @elseif(
                                $contactMessage->status === 'read'
                            )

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

                        </div>

                    </div>


                    {{-- Sender --}}
                    <div class="profile-info-row
                                profile-info-row-modern">

                        <div class="profile-info-label">

                            <i class="bi bi-person"
                               aria-hidden="true"></i>

                            Sender

                        </div>


                        <div class="profile-info-value">

                            {{ $contactMessage->name }}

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


                        <div class="profile-info-value
                                    admin-message-email">

                            <a href="mailto:{{ $contactMessage->email }}"
                               class="admin-message-email-link">

                                <i class="bi bi-envelope-at me-1"
                                   aria-hidden="true"></i>

                                {{ $contactMessage->email }}

                            </a>

                        </div>

                    </div>


                    {{-- Received --}}
                    <div class="profile-info-row
                                profile-info-row-modern">

                        <div class="profile-info-label">

                            <i class="bi bi-clock-history"
                               aria-hidden="true"></i>

                            Received

                        </div>


                        <div class="profile-info-value">

                            {{ $contactMessage
                                ->created_at
                                ->format('d M Y, h:i A')
                            }}

                        </div>

                    </div>


                    {{-- Message --}}
                    <div class="profile-info-row
                                profile-info-row-modern
                                border-0
                                admin-message-body-row">

                        <div class="profile-info-label">

                            <i class="bi bi-card-text"
                               aria-hidden="true"></i>

                            Message

                        </div>


                        <div class="profile-info-value
                                    admin-message-body">

                            {{ $contactMessage->message }}

                        </div>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 SIDEBAR
            ================================================== --}}

            <div class="col-lg-4">

                {{-- =================================================
                     MESSAGE STATUS
                ================================================== --}}

                <div class="dashboard-card mb-4">

                    <div class="admin-application-status-heading">

                        <span class="admin-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-clipboard-check"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Message Status
                            </h2>


                            <p class="small text-muted mb-0">
                                Update the enquiry workflow.
                            </p>

                        </div>

                    </div>


                    {{-- Current Status --}}
                    <div class="admin-current-status mt-4 mb-3">

                        <span class="small text-muted">
                            Current Status
                        </span>


                        <div class="mt-2">

                            @if(
                                $contactMessage->status === 'new'
                            )

                                <span class="application-status
                                             status-pending">

                                    <i class="bi bi-envelope-exclamation me-1"
                                       aria-hidden="true"></i>

                                    New

                                </span>

                            @elseif(
                                $contactMessage->status === 'read'
                            )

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

                        </div>

                    </div>


                    @if(
                        $contactMessage->status !== 'read'
                    )

                        <form method="POST"
                              action="{{ route(
                                  'admin.contact-messages.status',
                                  $contactMessage
                              ) }}"
                              class="mb-2">

                            @csrf
                            @method('PATCH')


                            <input type="hidden"
                                   name="status"
                                   value="read">


                            <button type="submit"
                                    class="btn
                                           btn-aq-outline
                                           w-100">

                                <i class="bi bi-envelope-open me-1"
                                   aria-hidden="true"></i>

                                Mark as Read

                            </button>

                        </form>

                    @endif


                    @if(
                        $contactMessage->status !== 'resolved'
                    )

                        <form method="POST"
                              action="{{ route(
                                  'admin.contact-messages.status',
                                  $contactMessage
                              ) }}">

                            @csrf
                            @method('PATCH')


                            <input type="hidden"
                                   name="status"
                                   value="resolved">


                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           w-100">

                                <i class="bi bi-check2-circle me-1"
                                   aria-hidden="true"></i>

                                Mark as Resolved

                            </button>

                        </form>

                    @endif


                    @if(
                        $contactMessage->status === 'resolved'
                    )

                        <div class="alert
                                    alert-success
                                    admin-inline-alert
                                    mb-0"
                             role="status">

                            <i class="bi bi-check-circle-fill"
                               aria-hidden="true"></i>


                            <div>

                                This message has been resolved.

                            </div>

                        </div>

                    @endif

                </div>


                {{-- =================================================
                     SENDER ACCOUNT
                ================================================== --}}

                <div class="dashboard-card">

                    <div class="admin-application-status-heading">

                        <span class="admin-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-person-vcard"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Sender Account
                            </h2>


                            <p class="small text-muted mb-0">
                                AQDesk account information.
                            </p>

                        </div>

                    </div>


                    @if($contactMessage->user)

                        <div class="admin-message-account mt-4">

                            <span class="admin-message-account-avatar"
                                  aria-hidden="true">

                                {{ strtoupper(
                                    substr(
                                        $contactMessage->user->name,
                                        0,
                                        1
                                    )
                                ) }}

                            </span>


                            <div>

                                <strong>
                                    {{ $contactMessage->user->name }}
                                </strong>


                                <div class="small
                                            text-muted
                                            admin-message-email">

                                    {{ $contactMessage->user->email }}

                                </div>

                            </div>

                        </div>


                        <div class="mt-3">

                            <span class="badge
                                         text-bg-light
                                         admin-message-user-badge">

                                <i class="bi bi-person-check me-1"
                                   aria-hidden="true"></i>

                                Registered AQDesk User

                            </span>

                        </div>

                    @else

                        <div class="admin-message-guest mt-4">

                            <span class="admin-message-guest-icon"
                                  aria-hidden="true">

                                <i class="bi bi-person"></i>

                            </span>


                            <div>

                                <strong>
                                    Guest Visitor
                                </strong>


                                <p class="small
                                          text-muted
                                          mb-0
                                          mt-1">

                                    This message was submitted
                                    by a guest visitor.

                                </p>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</section>

@endsection