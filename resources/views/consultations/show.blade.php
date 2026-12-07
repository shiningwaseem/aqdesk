@extends('layouts.app')

@section(
    'title',
    $consultation->reference . ' - AQDesk'
)

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        {{-- =====================================================
             BREADCRUMBS
        ====================================================== --}}

        <x-breadcrumbs
            :items="[
                [
                    'label' => 'Dashboard',
                    'url' => route('dashboard')
                ],
                [
                    'label' => 'Consultations',
                    'url' => route('consultations.index')
                ],
                [
                    'label' => $consultation->reference
                ]
            ]"
        />


        {{-- =====================================================
             VALIDATION / ACTION ERRORS
        ====================================================== --}}

        @if($errors->any())

            <div class="alert alert-danger"
                 role="alert">

                <div class="d-flex
                            align-items-center
                            gap-2
                            mb-2">

                    <i class="bi bi-exclamation-triangle-fill"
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
                 LEFT COLUMN
            ================================================== --}}

            <div class="col-lg-8">

                {{-- =================================================
                     MAIN CONSULTATION DETAILS
                ================================================== --}}

                <article class="dashboard-card mb-4">

                    {{-- Status / Reference --}}
                    <div class="d-flex
                                flex-wrap
                                justify-content-between
                                align-items-start
                                gap-3
                                mb-3">

                        <span class="
                            consultation-status
                            consultation-status-{{ $consultation->status }}
                        ">

                            @if($consultation->status === 'requested')

                                <i class="bi bi-send me-1"
                                   aria-hidden="true"></i>

                            @elseif($consultation->status === 'proposal_sent')

                                <i class="bi bi-file-earmark-text me-1"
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

                            @else

                                <i class="bi bi-circle me-1"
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


                        <span class="consultation-detail-reference">

                            <i class="bi bi-hash"
                               aria-hidden="true"></i>

                            {{ $consultation->reference }}

                        </span>

                    </div>


                    {{-- Title --}}
                    <div class="consultation-detail-title-wrap">

                        <span class="consultation-detail-title-icon"
                              aria-hidden="true">

                            <i class="bi bi-chat-square-text"></i>

                        </span>


                        <div>

                            <span class="section-kicker">
                                Consultation Request
                            </span>

                            <h1 class="h2 fw-bold mt-2 mb-2">
                                {{ $consultation->subject }}
                            </h1>


                            <div class="consultation-requested-date">

                                <i class="bi bi-calendar-plus"
                                   aria-hidden="true"></i>

                                Requested on

                                {{ $consultation
                                    ->created_at
                                    ->format('d M Y H:i')
                                }}

                            </div>

                        </div>

                    </div>


                    <hr class="my-4">


                    {{-- Requirements --}}
                    <div class="consultation-section-heading">

                        <span class="consultation-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-card-text"></i>

                        </span>


                        <div>

                            <span class="section-kicker">
                                Request Information
                            </span>

                            <h2 class="h5 fw-bold mb-0">
                                Consultation Requirements
                            </h2>

                        </div>

                    </div>


                    <div class="question-body mt-3">

                        {!! nl2br(
                            e($consultation->details)
                        ) !!}

                    </div>

                </article>


                {{-- =================================================
                     PROGRESS TIMELINE
                ================================================== --}}

                <div class="dashboard-card">

                    <div class="consultation-section-heading
                                mt-0
                                mb-4">

                        <span class="consultation-section-icon
                                     consultation-section-icon-progress"
                              aria-hidden="true">

                            <i class="bi bi-activity"></i>

                        </span>


                        <div>

                            <span class="section-kicker">
                                Consultation Activity
                            </span>

                            <h2 class="h5 fw-bold mb-0">
                                Progress Timeline
                            </h2>

                        </div>

                    </div>


                    <div class="consultation-timeline">

                        @forelse(
                            $consultation->updates
                            as $update
                        )

                            <div class="consultation-timeline-item
                                        consultation-timeline-item-modern">

                                <div class="consultation-timeline-dot
                                            consultation-timeline-dot-modern">

                                    <i class="bi bi-check2"
                                       aria-hidden="true"></i>

                                </div>


                                <div class="consultation-timeline-content">

                                    {{-- Update Status --}}
                                    @if($update->status)

                                        <div class="consultation-update-status">

                                            @if($update->status === 'requested')

                                                <i class="bi bi-send"
                                                   aria-hidden="true"></i>

                                            @elseif($update->status === 'proposal_sent')

                                                <i class="bi bi-file-earmark-text"
                                                   aria-hidden="true"></i>

                                            @elseif($update->status === 'scheduled')

                                                <i class="bi bi-calendar-check"
                                                   aria-hidden="true"></i>

                                            @elseif($update->status === 'in_progress')

                                                <i class="bi bi-arrow-repeat"
                                                   aria-hidden="true"></i>

                                            @elseif($update->status === 'completed')

                                                <i class="bi bi-check-circle"
                                                   aria-hidden="true"></i>

                                            @elseif($update->status === 'cancelled')

                                                <i class="bi bi-x-circle"
                                                   aria-hidden="true"></i>

                                            @else

                                                <i class="bi bi-circle"
                                                   aria-hidden="true"></i>

                                            @endif


                                            <strong>

                                                {{ ucwords(
                                                    str_replace(
                                                        '_',
                                                        ' ',
                                                        $update->status
                                                    )
                                                ) }}

                                            </strong>

                                        </div>

                                    @endif


                                    {{-- Update Note --}}
                                    <div class="consultation-update-note">

                                        {{ $update->note }}

                                    </div>


                                    {{-- Meta --}}
                                    <div class="consultation-update-meta">

                                        <span>

                                            <i class="bi bi-clock"
                                               aria-hidden="true"></i>

                                            {{ $update
                                                ->created_at
                                                ->format('d M Y H:i')
                                            }}

                                        </span>


                                        <span>

                                            <i class="bi bi-person-circle"
                                               aria-hidden="true"></i>

                                            {{ $update->updater->name }}

                                        </span>

                                    </div>

                                </div>

                            </div>


                        @empty

                            <div class="consultation-timeline-empty">

                                <span class="consultation-timeline-empty-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-clock-history"></i>

                                </span>


                                <div>

                                    <strong>
                                        No progress updates yet
                                    </strong>

                                    <p class="text-muted mb-0">

                                        Updates will appear here as
                                        your consultation progresses.

                                    </p>

                                </div>

                            </div>

                        @endforelse

                    </div>

                </div>

            </div>


            {{-- =================================================
                 RIGHT COLUMN
            ================================================== --}}

            <div class="col-lg-4">

                {{-- =================================================
                     REQUEST DETAILS
                ================================================== --}}

                <aside class="dashboard-card mb-4">

                    <div class="consultation-sidebar-heading">

                        <span class="consultation-sidebar-heading-icon"
                              aria-hidden="true">

                            <i class="bi bi-info-square"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-0">
                                Request Details
                            </h2>

                            <small class="text-muted">
                                Consultation information
                            </small>

                        </div>

                    </div>


                    {{-- Reference --}}
                    <div class="consultation-detail-row">

                        <span>

                            <i class="bi bi-hash me-1"
                               aria-hidden="true"></i>

                            Reference

                        </span>

                        <strong>
                            {{ $consultation->reference }}
                        </strong>

                    </div>


                    {{-- Status --}}
                    <div class="consultation-detail-row">

                        <span>

                            <i class="bi bi-activity me-1"
                               aria-hidden="true"></i>

                            Status

                        </span>

                        <strong>

                            {{ ucwords(
                                str_replace(
                                    '_',
                                    ' ',
                                    $consultation->status
                                )
                            ) }}

                        </strong>

                    </div>


                    {{-- Preferred --}}
                    <div class="consultation-detail-row">

                        <span>

                            <i class="bi bi-calendar-heart me-1"
                               aria-hidden="true"></i>

                            Preferred Time

                        </span>

                        <strong class="text-end">

                            @if($consultation->preferred_at)

                                {{ $consultation
                                    ->preferred_at
                                    ->format('d M Y H:i')
                                }}

                            @else

                                Not specified

                            @endif

                        </strong>

                    </div>


                    {{-- Scheduled --}}
                    <div class="consultation-detail-row">

                        <span>

                            <i class="bi bi-calendar-check me-1"
                               aria-hidden="true"></i>

                            Scheduled Time

                        </span>

                        <strong class="text-end">

                            @if($consultation->scheduled_at)

                                {{ $consultation
                                    ->scheduled_at
                                    ->format('d M Y H:i')
                                }}

                            @else

                                Not scheduled yet

                            @endif

                        </strong>

                    </div>

                </aside>


                {{-- =================================================
                     PROPOSAL
                ================================================== --}}

                <aside class="dashboard-card">

                    {{-- Proposal Heading --}}
                    <div class="d-flex
                                justify-content-between
                                align-items-start
                                gap-2
                                mb-3">

                        <div class="consultation-sidebar-heading
                                    mb-0">

                            <span class="consultation-sidebar-heading-icon
                                         consultation-sidebar-proposal-icon"
                                  aria-hidden="true">

                                <i class="bi bi-file-earmark-text"></i>

                            </span>


                            <div>

                                <h2 class="h5 fw-bold mb-0">
                                    Proposal
                                </h2>

                                <small class="text-muted">
                                    Consultation offer
                                </small>

                            </div>

                        </div>


                        @if(
                            $consultation->proposal_status
                            !== 'none'
                        )

                            <span class="
                                consultation-proposal
                                proposal-{{ $consultation->proposal_status }}
                            ">

                                @if(
                                    $consultation->proposal_status
                                    === 'pending'
                                )

                                    <i class="bi bi-clock me-1"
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
                                    $consultation->proposal_status
                                ) }}

                            </span>

                        @endif

                    </div>


                    {{-- =================================================
                         NO PROPOSAL
                    ================================================== --}}

                    @if(
                        $consultation->proposal_status
                        === 'none'
                    )

                        <div class="consultation-proposal-empty">

                            <span class="consultation-proposal-empty-icon"
                                  aria-hidden="true">

                                <i class="bi bi-file-earmark"></i>

                            </span>


                            <strong>
                                No proposal yet
                            </strong>


                            <p class="text-muted mb-0">

                                A consultation proposal has not
                                been sent yet.

                            </p>

                        </div>


                    {{-- =================================================
                         PENDING PROPOSAL
                    ================================================== --}}

                    @elseif(
                        $consultation->proposal_status
                        === 'pending'
                    )

                        <div class="alert
                                    alert-warning
                                    consultation-proposal-alert">

                            <i class="bi bi-exclamation-circle-fill"
                               aria-hidden="true"></i>


                            <div>

                                <strong>
                                    Your decision is required
                                </strong>

                                <div class="small mt-1">

                                    Review the proposal below
                                    and accept or reject it.

                                </div>

                            </div>

                        </div>


                        @if($consultation->proposal_text)

                            <div class="consultation-proposal-text mb-4">

                                <div class="consultation-proposal-text-heading">

                                    <i class="bi bi-file-text"
                                       aria-hidden="true"></i>

                                    Proposal Details

                                </div>


                                {!! nl2br(
                                    e($consultation->proposal_text)
                                ) !!}

                            </div>

                        @endif


                        <div class="d-grid gap-2">

                            {{-- Accept --}}
                            <form method="POST"
                                  action="{{ route(
                                      'consultations.proposal.accept',
                                      $consultation
                                  ) }}">

                                @csrf
                                @method('PATCH')


                                <button type="submit"
                                        class="btn
                                               btn-aq-primary
                                               w-100"
                                        onclick="return confirm(
                                            'Accept this consultation proposal?'
                                        )">

                                    <i class="bi bi-check-circle me-1"
                                       aria-hidden="true"></i>

                                    Accept Proposal

                                </button>

                            </form>


                            {{-- Reject --}}
                            <form method="POST"
                                  action="{{ route(
                                      'consultations.proposal.reject',
                                      $consultation
                                  ) }}">

                                @csrf
                                @method('PATCH')


                                <button type="submit"
                                        class="btn
                                               btn-outline-danger
                                               w-100"
                                        onclick="return confirm(
                                            'Reject this consultation proposal?'
                                        )">

                                    <i class="bi bi-x-circle me-1"
                                       aria-hidden="true"></i>

                                    Reject Proposal

                                </button>

                            </form>

                        </div>


                    {{-- =================================================
                         ACCEPTED PROPOSAL
                    ================================================== --}}

                    @elseif(
                        $consultation->proposal_status
                        === 'accepted'
                    )

                        <div class="alert
                                    alert-success
                                    consultation-proposal-alert">

                            <i class="bi bi-check-circle-fill"
                               aria-hidden="true"></i>


                            <div>

                                <strong>
                                    Proposal Accepted
                                </strong>

                                <div class="small mt-1">

                                    You have accepted this consultation
                                    proposal. The administrator can now
                                    schedule the consultation.

                                </div>

                            </div>

                        </div>


                        @if($consultation->proposal_text)

                            <div class="consultation-proposal-text">

                                <div class="consultation-proposal-text-heading">

                                    <i class="bi bi-file-text"
                                       aria-hidden="true"></i>

                                    Accepted Proposal

                                </div>


                                {!! nl2br(
                                    e($consultation->proposal_text)
                                ) !!}

                            </div>

                        @endif


                    {{-- =================================================
                         REJECTED PROPOSAL
                    ================================================== --}}

                    @elseif(
                        $consultation->proposal_status
                        === 'rejected'
                    )

                        <div class="alert
                                    alert-danger
                                    consultation-proposal-alert">

                            <i class="bi bi-x-circle-fill"
                               aria-hidden="true"></i>


                            <div>

                                <strong>
                                    Proposal Rejected
                                </strong>

                                <div class="small mt-1">

                                    You rejected this proposal.
                                    The administrator may revise
                                    and send a new proposal.

                                </div>

                            </div>

                        </div>


                        @if($consultation->proposal_text)

                            <div class="consultation-proposal-text">

                                <div class="consultation-proposal-text-heading">

                                    <i class="bi bi-file-text"
                                       aria-hidden="true"></i>

                                    Rejected Proposal

                                </div>


                                {!! nl2br(
                                    e($consultation->proposal_text)
                                ) !!}

                            </div>

                        @endif

                    @endif

                </aside>

            </div>

        </div>

    </div>

</section>

@endsection