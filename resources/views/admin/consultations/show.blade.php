@extends('layouts.app')

@section(
    'title',
    $consultation->reference . ' - Admin - AQDesk'
)

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        {{-- =====================================================
             BACK LINK
        ====================================================== --}}

        <div class="mb-3">

            <a href="{{ route('admin.consultations.index') }}"
               class="admin-back-link">

                <i class="bi bi-arrow-left"
                   aria-hidden="true"></i>

                Back to Consultations

            </a>

        </div>


        {{-- =====================================================
             VALIDATION ERRORS
        ====================================================== --}}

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


        <div class="row g-4">

            {{-- =================================================
                 LEFT COLUMN
            ================================================== --}}

            <div class="col-lg-8">

                {{-- =============================================
                     CONSULTATION DETAILS
                ============================================== --}}

                <div class="dashboard-card mb-4">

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


                        <span class="admin-consultation-reference">

                            <i class="bi bi-hash"
                               aria-hidden="true"></i>

                            <strong>
                                {{ $consultation->reference }}
                            </strong>

                        </span>

                    </div>


                    <div class="admin-consultation-main-heading">

                        <span class="admin-consultation-main-icon"
                              aria-hidden="true">

                            <i class="bi bi-person-workspace"></i>

                        </span>


                        <div>

                            <h1 class="h2 fw-bold mb-2">

                                {{ $consultation->subject }}

                            </h1>


                            <div class="small text-muted">

                                <i class="bi bi-calendar3 me-1"
                                   aria-hidden="true"></i>

                                Submitted

                                {{ $consultation
                                    ->created_at
                                    ->format('d M Y H:i')
                                }}

                            </div>

                        </div>

                    </div>


                    <hr class="my-4">


                    <div class="admin-application-section-heading">

                        <span class="admin-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-card-text"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Client Requirements
                            </h2>


                            <p class="small text-muted mb-0">
                                Requirements provided with the consultation request.
                            </p>

                        </div>

                    </div>


                    <div class="question-body
                                admin-consultation-requirements">

                        <i class="bi bi-quote
                                  admin-consultation-quote"
                           aria-hidden="true"></i>


                        <div>

                            {!! nl2br(
                                e($consultation->details)
                            ) !!}

                        </div>

                    </div>

                </div>


                {{-- =============================================
                     CONSULTATION TIMELINE
                ============================================== --}}

                <div class="dashboard-card">

                    <div class="admin-application-section-heading">

                        <span class="admin-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-clock-history"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Consultation Timeline
                            </h2>


                            <p class="small text-muted mb-0">
                                Proposal, scheduling and progress history.
                            </p>

                        </div>

                    </div>


                    <div class="consultation-timeline">

                        @forelse(
                            $consultation->updates
                            as $update
                        )

                            <div class="consultation-timeline-item">

                                <div class="consultation-timeline-dot">
                                </div>


                                <div class="flex-grow-1">

                                    @if($update->status)

                                        <div class="fw-bold
                                                    admin-timeline-status">

                                            <i class="bi bi-check2-circle"
                                               aria-hidden="true"></i>


                                            {{ ucwords(
                                                str_replace(
                                                    '_',
                                                    ' ',
                                                    $update->status
                                                )
                                            ) }}

                                        </div>

                                    @endif


                                    <div class="mt-1">

                                        {{ $update->note }}

                                    </div>


                                    <div class="small
                                                text-muted
                                                mt-2
                                                admin-timeline-meta">

                                        <span>

                                            <i class="bi bi-clock"
                                               aria-hidden="true"></i>

                                            {{ $update
                                                ->created_at
                                                ->format(
                                                    'd M Y H:i'
                                                )
                                            }}

                                        </span>


                                        <span>

                                            <i class="bi bi-person"
                                               aria-hidden="true"></i>

                                            {{ $update
                                                ->updater
                                                ->name
                                            }}

                                        </span>

                                    </div>

                                </div>

                            </div>


                        @empty

                            <div class="admin-consultation-empty">

                                <span aria-hidden="true">

                                    <i class="bi bi-clock-history"></i>

                                </span>


                                <div>

                                    <strong>
                                        No timeline updates
                                    </strong>


                                    <p class="small text-muted mb-0">
                                        Progress activity will appear here.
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

                {{-- =============================================
                     CLIENT DETAILS
                ============================================== --}}

                <div class="dashboard-card mb-4">

                    <div class="admin-application-status-heading">

                        <span class="admin-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-person-vcard"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Client
                            </h2>


                            <p class="small text-muted mb-0">
                                Client and appointment details.
                            </p>

                        </div>

                    </div>


                    <div class="consultation-detail-row">

                        <span>

                            <i class="bi bi-person me-1"
                               aria-hidden="true"></i>

                            Name

                        </span>


                        <strong class="text-end">

                            {{ $consultation->user->name }}

                        </strong>

                    </div>


                    <div class="consultation-detail-row">

                        <span>

                            <i class="bi bi-envelope me-1"
                               aria-hidden="true"></i>

                            Email

                        </span>


                        <strong class="text-end
                                       admin-consultation-email">

                            {{ $consultation->user->email }}

                        </strong>

                    </div>


                    <div class="consultation-detail-row">

                        <span>

                            <i class="bi bi-calendar-heart me-1"
                               aria-hidden="true"></i>

                            Preferred

                        </span>


                        <strong class="text-end">

                            @if($consultation->preferred_at)

                                {{ $consultation
                                    ->preferred_at
                                    ->format(
                                        'd M Y H:i'
                                    )
                                }}

                            @else

                                <span class="text-muted">
                                    Not specified
                                </span>

                            @endif

                        </strong>

                    </div>


                    {{-- Only one Scheduled row --}}
                    <div class="consultation-detail-row">

                        <span>

                            <i class="bi bi-calendar-check me-1"
                               aria-hidden="true"></i>

                            Scheduled

                        </span>


                        <strong class="text-end">

                            @if($consultation->scheduled_at)

                                {{ $consultation
                                    ->scheduled_at
                                    ->format(
                                        'd M Y H:i'
                                    )
                                }}

                            @else

                                <span class="text-muted">
                                    Not scheduled
                                </span>

                            @endif

                        </strong>

                    </div>

                </div>


                {{-- =================================================
                     CONSULTATION PROPOSAL
                ================================================== --}}

                <div class="dashboard-card">

                    <div class="d-flex
                                justify-content-between
                                align-items-start
                                gap-2
                                mb-3">

                        <div class="admin-consultation-panel-heading">

                            <span class="admin-panel-mini-icon"
                                  aria-hidden="true">

                                <i class="bi bi-file-earmark-text"></i>

                            </span>


                            <h2 class="h5 fw-bold mb-0">
                                Consultation Proposal
                            </h2>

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

                    </div>


                    {{-- =============================================
                         ACCEPTED PROPOSAL
                    ============================================== --}}

                    @if(
                        $consultation->proposal_status
                        === 'accepted'
                    )

                        <div class="alert
                                    alert-success
                                    admin-inline-alert
                                    mb-0"
                             role="status">

                            <i class="bi bi-check-circle-fill"
                               aria-hidden="true"></i>


                            <div>
                                The client has accepted
                                this proposal.
                            </div>

                        </div>


                    {{-- =============================================
                         COMPLETED / CANCELLED
                    ============================================== --}}

                    @elseif(
                        in_array(
                            $consultation->status,
                            [
                                'completed',
                                'cancelled'
                            ],
                            true
                        )
                    )

                        <div class="alert
                                    alert-secondary
                                    admin-inline-alert
                                    mb-0">

                            <i class="bi bi-lock-fill"
                               aria-hidden="true"></i>


                            <div>

                                Proposal changes are disabled
                                for this consultation.

                            </div>

                        </div>


                    {{-- =============================================
                         SEND / UPDATE PROPOSAL
                    ============================================== --}}

                    @else

                        @if($consultation->proposal_text)

                            <div class="admin-current-proposal mb-3">

                                <div class="admin-current-proposal-heading">

                                    <i class="bi bi-file-earmark-check"
                                       aria-hidden="true"></i>

                                    <strong>
                                        Current Proposal
                                    </strong>

                                </div>


                                <div class="mt-2">

                                    {!! nl2br(
                                        e(
                                            $consultation
                                                ->proposal_text
                                        )
                                    ) !!}

                                </div>

                            </div>

                        @endif


                        <form method="POST"
                              action="{{ route(
                                  'admin.consultations.proposal',
                                  $consultation
                              ) }}">

                            @csrf


                            <div class="mb-3">

                                <label for="proposal_text"
                                       class="form-label">

                                    <i class="bi bi-file-earmark-text me-1"
                                       aria-hidden="true"></i>

                                    Proposal Details

                                </label>


                                <textarea
                                    name="proposal_text"
                                    id="proposal_text"
                                    class="form-control
                                           @error('proposal_text') is-invalid @enderror"
                                    rows="8"
                                    maxlength="10000"
                                    placeholder="Explain the proposed consultation approach, scope, expected outcome and next steps..."
                                    required>{{ old(
                                        'proposal_text',
                                        $consultation
                                            ->proposal_text
                                    ) }}</textarea>


                                @error('proposal_text')

                                    <div class="aq-form-error">

                                        <i class="bi bi-exclamation-circle me-1"
                                           aria-hidden="true"></i>

                                        {{ $message }}

                                    </div>

                                @enderror

                            </div>


                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           w-100">

                                @if(
                                    $consultation
                                        ->proposal_status
                                    === 'pending'
                                )

                                    <i class="bi bi-arrow-repeat me-1"
                                       aria-hidden="true"></i>

                                    Update Proposal

                                @else

                                    <i class="bi bi-send me-1"
                                       aria-hidden="true"></i>

                                    Send Proposal

                                @endif

                            </button>

                        </form>

                    @endif

                </div>


                {{-- =================================================
                     SCHEDULE CONSULTATION
                     Only after proposal accepted
                ================================================== --}}

                @if(
                    $consultation->proposal_status
                    === 'accepted'
                )

                    <div class="dashboard-card mt-4">

                        <div class="admin-consultation-panel-heading
                                    mb-3">

                            <span class="admin-panel-mini-icon"
                                  aria-hidden="true">

                                <i class="bi bi-calendar-check"></i>

                            </span>


                            <h2 class="h5 fw-bold mb-0">
                                Schedule Consultation
                            </h2>

                        </div>


                        {{-- =========================================
                             COMPLETED / CANCELLED LOCK
                        ========================================== --}}

                        @if(
                            in_array(
                                $consultation->status,
                                [
                                    'completed',
                                    'cancelled'
                                ],
                                true
                            )
                        )

                            <div class="alert
                                        alert-secondary
                                        admin-inline-alert
                                        mb-0">

                                <i class="bi bi-lock-fill"
                                   aria-hidden="true"></i>


                                <div>

                                    Scheduling is disabled because
                                    this consultation is

                                    <strong>

                                        {{ ucwords(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $consultation->status
                                            )
                                        ) }}

                                    </strong>.

                                </div>

                            </div>


                        @else

                            {{-- =====================================
                                 CURRENT APPOINTMENT
                            ====================================== --}}

                            @if(
                                $consultation->scheduled_at
                            )

                                <div class="admin-current-appointment mb-3">

                                    <span aria-hidden="true">

                                        <i class="bi bi-calendar-check"></i>

                                    </span>


                                    <div>

                                        <strong>
                                            Current Appointment
                                        </strong>


                                        <div class="small text-muted mt-1">

                                            {{ $consultation
                                                ->scheduled_at
                                                ->format(
                                                    'd M Y H:i'
                                                )
                                            }}

                                        </div>

                                    </div>

                                </div>

                            @endif


                            {{-- =====================================
                                 SCHEDULE / RESCHEDULE FORM
                            ====================================== --}}

                            <form method="POST"
                                  action="{{ route(
                                      'admin.consultations.schedule',
                                      $consultation
                                  ) }}">

                                @csrf
                                @method('PATCH')


                                <div class="mb-3">

                                    <label
                                        for="scheduled_at"
                                        class="form-label">

                                        <i class="bi bi-calendar-event me-1"
                                           aria-hidden="true"></i>

                                        Appointment Date & Time

                                    </label>


                                    <input
                                        type="datetime-local"
                                        name="scheduled_at"
                                        id="scheduled_at"
                                        class="form-control
                                               @error('scheduled_at') is-invalid @enderror"
                                        value="{{ old(
                                            'scheduled_at',
                                            $consultation->scheduled_at
                                                ? $consultation
                                                    ->scheduled_at
                                                    ->format(
                                                        'Y-m-d\TH:i'
                                                    )
                                                : ''
                                        ) }}"
                                        required>


                                    @error('scheduled_at')

                                        <div class="aq-form-error">

                                            <i class="bi bi-exclamation-circle me-1"
                                               aria-hidden="true"></i>

                                            {{ $message }}

                                        </div>

                                    @enderror

                                </div>


                                <button
                                    type="submit"
                                    class="btn
                                           btn-aq-primary
                                           w-100">

                                    @if(
                                        $consultation
                                            ->scheduled_at
                                    )

                                        <i class="bi bi-calendar2-check me-1"
                                           aria-hidden="true"></i>

                                        Reschedule Consultation

                                    @else

                                        <i class="bi bi-calendar-plus me-1"
                                           aria-hidden="true"></i>

                                        Schedule Consultation

                                    @endif

                                </button>

                            </form>

                        @endif

                    </div>

                @endif


                {{-- =================================================
                     PROGRESS MANAGEMENT
                     Only after proposal accepted
                ================================================== --}}

                @if(
                    $consultation->proposal_status
                    === 'accepted'
                )

                    <div class="dashboard-card mt-4">

                        <div class="admin-consultation-panel-heading
                                    mb-3">

                            <span class="admin-panel-mini-icon"
                                  aria-hidden="true">

                                <i class="bi bi-graph-up-arrow"></i>

                            </span>


                            <h2 class="h5 fw-bold mb-0">
                                Progress Management
                            </h2>

                        </div>


                        {{-- =========================================
                             COMPLETED / CANCELLED LOCK
                        ========================================== --}}

                        @if(
                            in_array(
                                $consultation->status,
                                [
                                    'completed',
                                    'cancelled'
                                ],
                                true
                            )
                        )

                            <div class="alert
                                        alert-secondary
                                        admin-inline-alert
                                        mb-0">

                                <i class="bi bi-lock-fill"
                                   aria-hidden="true"></i>


                                <div>

                                    This consultation is

                                    <strong>

                                        {{ ucwords(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $consultation->status
                                            )
                                        ) }}

                                    </strong>

                                    and no further progress
                                    updates can be added.

                                </div>

                            </div>


                        @else

                            <form method="POST"
                                  action="{{ route(
                                      'admin.consultations.progress',
                                      $consultation
                                  ) }}">

                                @csrf


                                {{-- STATUS --}}
                                <div class="mb-3">

                                    <label
                                        for="new_status"
                                        class="form-label">

                                        <i class="bi bi-activity me-1"
                                           aria-hidden="true"></i>

                                        Change Status

                                    </label>


                                    <select
                                        name="new_status"
                                        id="new_status"
                                        class="form-select
                                               @error('new_status') is-invalid @enderror">

                                        <option value="">
                                            Keep Current Status
                                        </option>


                                        <option
                                            value="in_progress"
                                            @selected(
                                                old('new_status')
                                                === 'in_progress'
                                            )>

                                            In Progress

                                        </option>


                                        <option
                                            value="completed"
                                            @selected(
                                                old('new_status')
                                                === 'completed'
                                            )>

                                            Completed

                                        </option>


                                        <option
                                            value="cancelled"
                                            @selected(
                                                old('new_status')
                                                === 'cancelled'
                                            )>

                                            Cancelled

                                        </option>

                                    </select>


                                    @error('new_status')

                                        <div class="aq-form-error">

                                            <i class="bi bi-exclamation-circle me-1"
                                               aria-hidden="true"></i>

                                            {{ $message }}

                                        </div>

                                    @enderror


                                    <div class="form-text
                                                admin-consultation-helper">

                                        <i class="bi bi-info-circle"
                                           aria-hidden="true"></i>


                                        <span>

                                            Current status:

                                            <strong>

                                                {{ ucwords(
                                                    str_replace(
                                                        '_',
                                                        ' ',
                                                        $consultation->status
                                                    )
                                                ) }}

                                            </strong>

                                        </span>

                                    </div>

                                </div>


                                {{-- PROGRESS NOTE --}}
                                <div class="mb-3">

                                    <label
                                        for="note"
                                        class="form-label">

                                        <i class="bi bi-journal-text me-1"
                                           aria-hidden="true"></i>

                                        Progress Note

                                    </label>


                                    <textarea
                                        name="note"
                                        id="note"
                                        class="form-control
                                               @error('note') is-invalid @enderror"
                                        rows="5"
                                        maxlength="5000"
                                        placeholder="Add an update about consultation progress..."
                                        required>{{ old('note') }}</textarea>


                                    @error('note')

                                        <div class="aq-form-error">

                                            <i class="bi bi-exclamation-circle me-1"
                                               aria-hidden="true"></i>

                                            {{ $message }}

                                        </div>

                                    @enderror

                                </div>


                                <button
                                    type="submit"
                                    class="btn
                                           btn-aq-primary
                                           w-100">

                                    <i class="bi bi-plus-circle me-1"
                                       aria-hidden="true"></i>

                                    Add Progress Update

                                </button>

                            </form>

                        @endif

                    </div>

                @endif

            </div>

        </div>

    </div>

</section>

@endsection