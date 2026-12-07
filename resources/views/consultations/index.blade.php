@extends('layouts.app')

@section('title', 'My Consultations - AQDesk')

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
                    'label' => 'Consultations'
                ]
            ]"
        />


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <x-page-header
            kicker="Professional Guidance"
            title="My Consultations"
            description="View and manage your consultation requests, proposals, appointments and consultation progress."
            actionText="Book Consultation"
            :actionUrl="route('consultations.create')"
        />


        {{-- =====================================================
             CONSULTATION CARDS
        ====================================================== --}}

        <div class="row g-4">

            @forelse($consultations as $consultation)

                <div class="col-lg-6">

                    <article class="consultation-card
                                    consultation-list-card
                                    h-100">

                        {{-- =========================================
                             HEADER
                        ========================================== --}}

                        <div class="d-flex
                                    justify-content-between
                                    align-items-start
                                    flex-wrap
                                    gap-3
                                    mb-3">

                            {{-- Consultation Status --}}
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


                            {{-- Reference --}}
                            <span class="consultation-reference">

                                <i class="bi bi-hash"
                                   aria-hidden="true"></i>

                                {{ $consultation->reference }}

                            </span>

                        </div>


                        {{-- =========================================
                             MAIN INFORMATION
                        ========================================== --}}

                        <div class="consultation-list-main">

                            <div class="consultation-list-icon"
                                 aria-hidden="true">

                                <i class="bi bi-chat-square-text"></i>

                            </div>


                            <div class="flex-grow-1">

                                {{-- Subject --}}
                                <h2 class="h5 fw-bold mb-2">

                                    <a href="{{ route(
                                            'consultations.show',
                                            $consultation
                                        ) }}"
                                       class="question-title">

                                        {{ $consultation->subject }}

                                    </a>

                                </h2>


                                {{-- Details --}}
                                <p class="text-muted
                                          consultation-list-description
                                          mb-0">

                                    {{ \Illuminate\Support\Str::limit(
                                        $consultation->details,
                                        160
                                    ) }}

                                </p>

                            </div>

                        </div>


                        {{-- =========================================
                             DATE INFORMATION
                        ========================================== --}}

                        <div class="consultation-list-meta">

                            {{-- Requested --}}
                            <div>

                                <span class="consultation-list-meta-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-calendar-plus"></i>

                                </span>


                                <div>

                                    <small>
                                        Requested
                                    </small>

                                    <strong>

                                        {{ $consultation
                                            ->created_at
                                            ->format('d M Y H:i')
                                        }}

                                    </strong>

                                </div>

                            </div>


                            {{-- Preferred --}}
                            @if($consultation->preferred_at)

                                <div>

                                    <span class="consultation-list-meta-icon"
                                          aria-hidden="true">

                                        <i class="bi bi-calendar-heart"></i>

                                    </span>


                                    <div>

                                        <small>
                                            Preferred
                                        </small>

                                        <strong>

                                            {{ $consultation
                                                ->preferred_at
                                                ->format('d M Y H:i')
                                            }}

                                        </strong>

                                    </div>

                                </div>

                            @endif


                            {{-- Scheduled --}}
                            @if($consultation->scheduled_at)

                                <div>

                                    <span class="consultation-list-meta-icon
                                                 consultation-list-meta-icon-scheduled"
                                          aria-hidden="true">

                                        <i class="bi bi-calendar-check"></i>

                                    </span>


                                    <div>

                                        <small>
                                            Scheduled
                                        </small>

                                        <strong>

                                            {{ $consultation
                                                ->scheduled_at
                                                ->format('d M Y H:i')
                                            }}

                                        </strong>

                                    </div>

                                </div>

                            @endif

                        </div>


                        {{-- =========================================
                             FOOTER
                        ========================================== --}}

                        <div class="consultation-list-footer">

                            <span class="consultation-list-progress">

                                <i class="bi bi-activity me-1"
                                   aria-hidden="true"></i>

                                Track request & progress

                            </span>


                            <a href="{{ route(
                                    'consultations.show',
                                    $consultation
                                ) }}"
                               class="btn
                                      btn-aq-outline
                                      btn-sm">

                                <i class="bi bi-arrow-right-circle me-1"
                                   aria-hidden="true"></i>

                                View Details

                            </a>

                        </div>

                    </article>

                </div>


            @empty

                {{-- =================================================
                     EMPTY STATE
                ================================================== --}}

                <div class="col-12">

                    <div class="dashboard-card
                                text-center
                                py-5">

                        <div class="consultation-empty-icon"
                             aria-hidden="true">

                            <i class="bi bi-chat-square-text"></i>

                        </div>


                        <h2 class="h5 fw-bold mb-2">
                            No Consultation Requests
                        </h2>


                        <p class="text-muted mb-4">

                            You haven't requested a consultation
                            yet. Submit a request when you need
                            professional guidance.

                        </p>


                        <a href="{{ route('consultations.create') }}"
                           class="btn btn-aq-primary">

                            <i class="bi bi-calendar-plus me-1"
                               aria-hidden="true"></i>

                            Book Consultation

                        </a>

                    </div>

                </div>

            @endforelse

        </div>


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}

        @if($consultations->hasPages())

            <div class="mt-4">

                {{ $consultations->links() }}

            </div>

        @endif

    </div>

</section>

@endsection