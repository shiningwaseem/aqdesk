@extends('layouts.app')

@section('title', 'My Projects - AQDesk')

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
                    'label' => 'Projects'
                ]
            ]"
        />


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <x-page-header
            kicker="Collaboration"
            title="My Projects"
            description="Manage the projects you own and the collaborative workspaces you have joined."
            actionText="Create Project"
            :actionUrl="route('projects.create')"
        />


        {{-- =====================================================
             PROJECTS I OWN
        ====================================================== --}}

        <div class="mb-5">

            <div class="project-section-heading">

                <div class="project-section-heading-icon"
                     aria-hidden="true">

                    <i class="bi bi-kanban"></i>

                </div>

                <div>

                    <span class="section-kicker">
                        Ownership
                    </span>

                    <h2 class="h4 fw-bold mb-1">
                        Projects I Own
                    </h2>

                    <p class="small text-muted mb-0">
                        Project workspaces created and managed by you.
                    </p>

                </div>

            </div>


            <div class="row g-4">

                @forelse($ownedProjects as $project)

                    <div class="col-lg-6">

                        <article class="project-card
                                        project-list-card
                                        h-100">

                            {{-- Header --}}
                            <div class="d-flex
                                        justify-content-between
                                        align-items-start
                                        gap-3
                                        mb-3">

                                <span class="project-status
                                             status-{{ $project->status }}">

                                    <i class="bi bi-circle-fill me-1"
                                       aria-hidden="true"></i>

                                    {{ ucfirst($project->status) }}

                                </span>


                                <span class="project-owner-label">

                                    <i class="bi bi-person-check me-1"
                                       aria-hidden="true"></i>

                                    Owner

                                </span>

                            </div>


                            {{-- Title --}}
                            <h3 class="h5 fw-bold mb-2">

                                <a href="{{ route(
                                        'projects.show',
                                        $project
                                    ) }}"
                                   class="question-title">

                                    {{ $project->title }}

                                </a>

                            </h3>


                            {{-- Description --}}
                            <p class="text-muted
                                      project-list-description
                                      mb-4">

                                {{ \Illuminate\Support\Str::limit(
                                    $project->description,
                                    170
                                ) }}

                            </p>


                            {{-- Stats --}}
                            <div class="project-stats">

                                <span>

                                    <i class="bi bi-people"
                                       aria-hidden="true"></i>

                                    <strong>
                                        {{ $project->members_count }}
                                    </strong>

                                    collaborators

                                </span>


                                <span>

                                    <i class="bi bi-folder2-open"
                                       aria-hidden="true"></i>

                                    <strong>
                                        {{ $project->files_count }}
                                    </strong>

                                    files

                                </span>


                                <span>

                                    <i class="bi bi-chat-left-text"
                                       aria-hidden="true"></i>

                                    <strong>
                                        {{ $project->feedback_count }}
                                    </strong>

                                    comments

                                </span>

                            </div>


                            {{-- Action --}}
                            <div class="project-list-actions">

                                <a href="{{ route(
                                        'projects.show',
                                        $project
                                    ) }}"
                                   class="btn
                                          btn-aq-outline
                                          btn-sm">

                                    <i class="bi bi-box-arrow-up-right me-1"
                                       aria-hidden="true"></i>

                                    Open Project

                                </a>

                            </div>

                        </article>

                    </div>


                @empty

                    <div class="col-12">

                        <x-empty-state
                            iconClass="bi-kanban"
                            title="No Projects Created Yet"
                            message="You haven't created a project workspace yet. Start your first AQDesk project and invite other members to collaborate."
                            actionText="Create Project"
                            :actionUrl="route('projects.create')"
                            actionIcon="bi-plus-circle"
                        />

                    </div>

                @endforelse

            </div>


            {{-- Owned Projects Pagination --}}
            @if($ownedProjects->hasPages())

                <div class="mt-4">

                    {{ $ownedProjects->links() }}

                </div>

            @endif

        </div>


        {{-- =====================================================
             COLLABORATION PROJECTS
        ====================================================== --}}

        <div>

            <div class="project-section-heading">

                <div class="project-section-heading-icon
                            project-section-heading-icon-collab"
                     aria-hidden="true">

                    <i class="bi bi-people"></i>

                </div>

                <div>

                    <span class="section-kicker">
                        Collaboration
                    </span>

                    <h2 class="h4 fw-bold mb-1">
                        Collaborating On
                    </h2>

                    <p class="small text-muted mb-0">
                        Projects where another AQDesk member
                        has invited you to collaborate.
                    </p>

                </div>

            </div>


            <div class="row g-4">

                @forelse(
                    $collaborationProjects as $project
                )

                    <div class="col-lg-6">

                        <article class="project-card
                                        project-list-card
                                        h-100">

                            {{-- Status --}}
                            <div class="d-flex
                                        justify-content-between
                                        align-items-start
                                        gap-3
                                        mb-3">

                                <span class="project-status
                                             status-{{ $project->status }}">

                                    <i class="bi bi-circle-fill me-1"
                                       aria-hidden="true"></i>

                                    {{ ucfirst($project->status) }}

                                </span>


                                <span class="project-collaborator-label">

                                    <i class="bi bi-person-workspace me-1"
                                       aria-hidden="true"></i>

                                    Collaborator

                                </span>

                            </div>


                            {{-- Title --}}
                            <h3 class="h5 fw-bold mb-2">

                                <a href="{{ route(
                                        'projects.show',
                                        $project
                                    ) }}"
                                   class="question-title">

                                    {{ $project->title }}

                                </a>

                            </h3>


                            {{-- Owner --}}
                            <div class="project-list-owner
                                        small
                                        text-muted
                                        mb-3">

                                <i class="bi bi-person-circle me-1"
                                   aria-hidden="true"></i>

                                Owner:

                                <strong>
                                    {{ $project->owner->name }}
                                </strong>

                            </div>


                            {{-- Description --}}
                            <p class="text-muted
                                      project-list-description
                                      mb-4">

                                {{ \Illuminate\Support\Str::limit(
                                    $project->description,
                                    170
                                ) }}

                            </p>


                            {{-- Stats --}}
                            <div class="project-stats">

                                <span>

                                    <i class="bi bi-people"
                                       aria-hidden="true"></i>

                                    <strong>
                                        {{ $project->members_count }}
                                    </strong>

                                    collaborators

                                </span>


                                <span>

                                    <i class="bi bi-folder2-open"
                                       aria-hidden="true"></i>

                                    <strong>
                                        {{ $project->files_count }}
                                    </strong>

                                    files

                                </span>


                                <span>

                                    <i class="bi bi-chat-left-text"
                                       aria-hidden="true"></i>

                                    <strong>
                                        {{ $project->feedback_count }}
                                    </strong>

                                    comments

                                </span>

                            </div>


                            {{-- Action --}}
                            <div class="project-list-actions">

                                <a href="{{ route(
                                        'projects.show',
                                        $project
                                    ) }}"
                                   class="btn
                                          btn-aq-outline
                                          btn-sm">

                                    <i class="bi bi-box-arrow-up-right me-1"
                                       aria-hidden="true"></i>

                                    Open Workspace

                                </a>

                            </div>

                        </article>

                    </div>


                @empty

                    <div class="col-12">

                        <x-empty-state
                            iconClass="bi-people"
                            title="No Collaboration Projects Yet"
                            message="You are not currently collaborating on another user's project. When you accept a project invitation, it will appear here."
                        />

                    </div>

                @endforelse

            </div>


            {{-- Collaboration Pagination --}}
            @if($collaborationProjects->hasPages())

                <div class="mt-4">

                    {{ $collaborationProjects->links() }}

                </div>

            @endif

        </div>

    </div>

</section>

@endsection