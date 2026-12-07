@extends('layouts.app')

@section('title', 'Project Invitations - AQDesk')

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
                    'label' => 'Projects',
                    'url' => route('projects.index')
                ],
                [
                    'label' => 'Invitations'
                ]
            ]"
        />


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <x-page-header
            kicker="Collaboration"
            title="Project Invitations"
            description="Review collaboration invitations from other AQDesk members and choose whether to join their project workspace."
            secondaryText="My Projects"
            :secondaryUrl="route('projects.index')"
        />


        {{-- =====================================================
             INVITATIONS
        ====================================================== --}}

        @forelse($invitations as $invitation)

            <article class="dashboard-card
                            project-invitation-card
                            mb-3">

                <div class="row
                            align-items-center
                            g-4">

                    <div class="col-lg-7">

                        {{-- Status --}}
                        <span class="application-status
                                     status-pending">

                            <i class="bi bi-clock me-1"
                               aria-hidden="true"></i>

                            Pending

                        </span>


                        {{-- Title --}}
                        <div class="project-invitation-title-wrap">

                            <span class="project-invitation-icon"
                                  aria-hidden="true">

                                <i class="bi bi-kanban"></i>

                            </span>


                            <div>

                                <h2 class="h5 fw-bold mb-1">

                                    {{ $invitation->project->title }}

                                </h2>


                                <div class="text-muted">

                                    <i class="bi bi-person-circle me-1"
                                       aria-hidden="true"></i>

                                    Invited by

                                    <strong>
                                        {{ $invitation
                                            ->project
                                            ->owner
                                            ->name }}
                                    </strong>

                                </div>

                            </div>

                        </div>


                        {{-- Date --}}
                        @if($invitation->invited_at)

                            <div class="small
                                        text-muted
                                        project-invitation-meta">

                                <i class="bi bi-clock-history me-1"
                                   aria-hidden="true"></i>

                                Invited

                                {{ $invitation
                                    ->invited_at
                                    ->diffForHumans() }}

                            </div>

                        @endif

                    </div>


                    {{-- Actions --}}
                    <div class="col-lg-5">

                        <div class="project-invitation-actions">

                            {{-- Accept --}}
                            <form method="POST"
                                  action="{{ route(
                                      'projects.invitations.accept',
                                      $invitation
                                  ) }}">

                                @csrf
                                @method('PATCH')


                                <button type="submit"
                                        class="btn btn-aq-primary">

                                    <i class="bi bi-check-circle me-1"
                                       aria-hidden="true"></i>

                                    Accept Invitation

                                </button>

                            </form>


                            {{-- Reject --}}
                            <form method="POST"
                                  action="{{ route(
                                      'projects.invitations.reject',
                                      $invitation
                                  ) }}"
                                  onsubmit="return confirm(
                                      'Are you sure you want to reject this project invitation?'
                                  );">

                                @csrf
                                @method('PATCH')


                                <button type="submit"
                                        class="btn btn-outline-danger">

                                    <i class="bi bi-x-circle me-1"
                                       aria-hidden="true"></i>

                                    Reject

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </article>


        @empty

            <div class="dashboard-card
                        text-center
                        py-5">

                <div class="project-invitation-empty-icon"
                     aria-hidden="true">

                    <i class="bi bi-envelope-open"></i>

                </div>


                <h2 class="h5 fw-bold mb-2">
                    No Pending Invitations
                </h2>


                <p class="text-muted mb-4">

                    You currently have no pending project
                    collaboration invitations. New invitations
                    from AQDesk members will appear here.

                </p>


                <a href="{{ route('projects.index') }}"
                   class="btn btn-aq-primary">

                    <i class="bi bi-kanban me-1"
                       aria-hidden="true"></i>

                    View My Projects

                </a>

            </div>

        @endforelse


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}

        @if($invitations->hasPages())

            <div class="mt-4">

                {{ $invitations->links() }}

            </div>

        @endif

    </div>

</section>

@endsection