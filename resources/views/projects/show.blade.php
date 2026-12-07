@extends('layouts.app')

@section('title', $project->title . ' - AQDesk')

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
                    'label' => $project->title
                ]
            ]"
        />


        {{-- =====================================================
             VALIDATION ERRORS
        ====================================================== --}}

        @if($errors->any())

            <div class="alert alert-danger"
                 role="alert">

                <div class="d-flex
                            align-items-center
                            gap-2
                            mb-2">

                    <i class="bi bi-exclamation-triangle"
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
                 MAIN PROJECT DETAILS
            ================================================== --}}

            <div class="col-lg-8">

                <div class="dashboard-card">

                    {{-- Status / Edit --}}
                    <div class="d-flex
                                flex-wrap
                                justify-content-between
                                align-items-center
                                gap-2
                                mb-3">

                        <span class="project-status
                                     status-{{ $project->status }}">

                            <i class="bi bi-circle-fill me-1"
                               aria-hidden="true"></i>

                            {{ ucfirst($project->status) }}

                        </span>


                        @if(auth()->id() === $project->owner_id)

                            <a href="{{ route(
                                    'projects.edit',
                                    $project
                                ) }}"
                               class="btn
                                      btn-aq-outline
                                      btn-sm">

                                <i class="bi bi-pencil-square me-1"
                                   aria-hidden="true"></i>

                                Edit Project

                            </a>

                        @endif

                    </div>


                    {{-- Title --}}
                    <h1 class="h2 fw-bold mb-3">

                        <i class="bi bi-kanban
                                  project-workspace-title-icon"
                           aria-hidden="true"></i>

                        {{ $project->title }}

                    </h1>


                    {{-- Metadata --}}
                    <div class="project-workspace-meta
                                text-muted
                                mb-4">

                        <span>

                            <i class="bi bi-person-circle me-1"
                               aria-hidden="true"></i>

                            Created by

                            <strong>
                                {{ $project->owner->name }}
                            </strong>

                        </span>


                        <span>

                            <i class="bi bi-calendar3 me-1"
                               aria-hidden="true"></i>

                            {{ $project->created_at->format('d M Y') }}

                        </span>

                    </div>


                    <hr>


                    {{-- Description --}}
                    <div class="project-description-heading">

                        <div class="project-workspace-section-icon"
                             aria-hidden="true">

                            <i class="bi bi-card-text"></i>

                        </div>

                        <div>

                            <span class="section-kicker">
                                Overview
                            </span>

                            <h2 class="h5 fw-bold mb-0">
                                Project Description
                            </h2>

                        </div>

                    </div>


                    <div class="question-body mt-3">

                        {!! nl2br(
                            e($project->description)
                        ) !!}

                    </div>

                </div>

            </div>


            {{-- =================================================
                 RIGHT SIDEBAR
            ================================================== --}}

            <div class="col-lg-4">


                {{-- =================================================
                     COLLABORATORS
                ================================================== --}}

                <div class="dashboard-card mb-4">

                    <div class="project-sidebar-heading">

                        <div class="project-sidebar-heading-main">

                            <span class="project-sidebar-icon"
                                  aria-hidden="true">

                                <i class="bi bi-people"></i>

                            </span>

                            <div>

                                <h2 class="h5 fw-bold mb-0">
                                    Collaborators
                                </h2>

                                <small class="text-muted">
                                    Project team members
                                </small>

                            </div>

                        </div>


                        <span class="project-sidebar-count">

                            <i class="bi bi-person-check me-1"
                               aria-hidden="true"></i>

                            {{
                                $project->members
                                    ->where(
                                        'status',
                                        'accepted'
                                    )
                                    ->count()
                            }}

                            joined

                        </span>

                    </div>


                    {{-- =============================================
                         INVITE COLLABORATOR — OWNER ONLY
                    ============================================== --}}

                    @if(auth()->id() === $project->owner_id)

                        <div class="project-sidebar-form">

                            <form method="POST"
                                  action="{{ route(
                                      'projects.invite',
                                      $project
                                  ) }}">

                                @csrf


                                <label for="email"
                                       class="form-label">

                                    <i class="bi bi-person-plus me-1"
                                       aria-hidden="true"></i>

                                    Invite Collaborator

                                </label>


                                <div class="input-group">

                                    <span class="input-group-text"
                                          aria-hidden="true">

                                        <i class="bi bi-envelope"></i>

                                    </span>


                                    <input type="email"
                                           class="form-control"
                                           id="email"
                                           name="email"
                                           value="{{ old('email') }}"
                                           placeholder="Registered user's email"
                                           required>


                                    <button type="submit"
                                            class="btn btn-aq-primary">

                                        <i class="bi bi-send me-1"
                                           aria-hidden="true"></i>

                                        Invite

                                    </button>

                                </div>


                                <div class="form-text">

                                    <i class="bi bi-info-circle me-1"
                                       aria-hidden="true"></i>

                                    Enter the email address of an
                                    existing AQDesk user.

                                </div>

                            </form>

                        </div>

                    @endif


                    {{-- =============================================
                         EXISTING MEMBERS
                    ============================================== --}}

                    <div class="project-members-list">

                        @forelse($project->members as $member)

                            <div class="project-member-row">

                                <div class="project-member-info">

                                    <span class="project-member-avatar"
                                          aria-hidden="true">

                                        <i class="bi bi-person"></i>

                                    </span>


                                    <div>

                                        <strong>

                                            {{ $member->user->name }}

                                        </strong>


                                        <div class="small text-muted">

                                            {{ $member->user->email }}

                                        </div>

                                    </div>

                                </div>


                                <span class="application-status
                                             status-{{ $member->status }}">

                                    @if($member->status === 'accepted')

                                        <i class="bi bi-check-circle me-1"
                                           aria-hidden="true"></i>

                                    @elseif($member->status === 'pending')

                                        <i class="bi bi-clock me-1"
                                           aria-hidden="true"></i>

                                    @else

                                        <i class="bi bi-x-circle me-1"
                                           aria-hidden="true"></i>

                                    @endif

                                    {{ ucfirst($member->status) }}

                                </span>

                            </div>

                        @empty

                            <div class="project-sidebar-empty">

                                <i class="bi bi-people"
                                   aria-hidden="true"></i>

                                <span>
                                    No collaborators have been
                                    invited yet.
                                </span>

                            </div>

                        @endforelse

                    </div>

                </div>


                {{-- =================================================
                     SHARED FILES
                ================================================== --}}

                <div class="dashboard-card mb-4">

                    <div class="project-sidebar-heading">

                        <div class="project-sidebar-heading-main">

                            <span class="project-sidebar-icon
                                         project-sidebar-icon-files"
                                  aria-hidden="true">

                                <i class="bi bi-folder2-open"></i>

                            </span>


                            <div>

                                <h2 class="h5 fw-bold mb-0">
                                    Shared Files
                                </h2>

                                <small class="text-muted">
                                    Project documents
                                </small>

                            </div>

                        </div>


                        <span class="project-sidebar-count">

                            <i class="bi bi-files me-1"
                               aria-hidden="true"></i>

                            {{ $project->files->count() }}

                            {{
                                $project->files->count() === 1
                                    ? 'file'
                                    : 'files'
                            }}

                        </span>

                    </div>


                    {{-- =============================================
                         FILE UPLOAD
                    ============================================== --}}

                    <div class="project-sidebar-form">

                        <form method="POST"
                              enctype="multipart/form-data"
                              action="{{ route(
                                  'projects.files.store',
                                  $project
                              ) }}">

                            @csrf


                            <label for="file"
                                   class="form-label">

                                <i class="bi bi-cloud-arrow-up me-1"
                                   aria-hidden="true"></i>

                                Upload File

                            </label>


                            <input type="file"
                                   class="form-control"
                                   id="file"
                                   name="file"
                                   accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.jpg,.jpeg,.png,.zip"
                                   required>


                            <div class="form-text">

                                <i class="bi bi-info-circle me-1"
                                   aria-hidden="true"></i>

                                PDF, Office documents, text,
                                images, CSV or ZIP.
                                Maximum size: 10 MB.

                            </div>


                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           btn-sm
                                           mt-3">

                                <i class="bi bi-cloud-arrow-up me-1"
                                   aria-hidden="true"></i>

                                Upload File

                            </button>

                        </form>

                    </div>


                    {{-- =============================================
                         FILE LIST
                    ============================================== --}}

                    <div class="project-files-list">

                        @forelse($project->files as $file)

                            <div class="project-file-row">

                                <div class="project-file-info">

                                    <div class="d-flex
                                                align-items-start
                                                gap-2">

                                        <span class="project-file-icon"
                                              aria-hidden="true">

                                            <i class="bi bi-file-earmark"></i>

                                        </span>


                                        <div class="min-w-0">

                                            <strong class="d-block
                                                           project-file-name">

                                                {{ $file->original_name }}

                                            </strong>


                                            <span class="small text-muted">

                                                <i class="bi bi-person me-1"
                                                   aria-hidden="true"></i>

                                                Uploaded by
                                                {{ $file->uploader->name }}

                                            </span>


                                            @if($file->file_size)

                                                <span class="small
                                                             text-muted
                                                             d-block">

                                                    <i class="bi bi-hdd me-1"
                                                       aria-hidden="true"></i>

                                                    {{ number_format(
                                                        $file->file_size / 1024,
                                                        1
                                                    ) }}
                                                    KB

                                                </span>

                                            @endif

                                        </div>

                                    </div>

                                </div>


                                <div class="project-file-actions">

                                    <a href="{{ route(
                                            'projects.files.download',
                                            $file
                                        ) }}"
                                       class="btn
                                              btn-aq-outline
                                              btn-sm">

                                        <i class="bi bi-download me-1"
                                           aria-hidden="true"></i>

                                        Download

                                    </a>


                                    @if(
                                        auth()->id()
                                            === $project->owner_id
                                        ||
                                        auth()->id()
                                            === $file->uploaded_by
                                    )

                                        <form method="POST"
                                              action="{{ route(
                                                  'projects.files.destroy',
                                                  $file
                                              ) }}">

                                            @csrf
                                            @method('DELETE')


                                            <button type="submit"
                                                    class="btn
                                                           btn-outline-danger
                                                           btn-sm"
                                                    onclick="return confirm(
                                                        'Delete this file?'
                                                    )">

                                                <i class="bi bi-trash me-1"
                                                   aria-hidden="true"></i>

                                                Delete

                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </div>

                        @empty

                            <div class="project-sidebar-empty">

                                <i class="bi bi-folder-x"
                                   aria-hidden="true"></i>

                                <span>
                                    No files have been shared yet.
                                </span>

                            </div>

                        @endforelse

                    </div>

                </div>


                {{-- =================================================
                     FEEDBACK
                ================================================== --}}

                <div class="dashboard-card">

                    <div class="project-sidebar-heading">

                        <div class="project-sidebar-heading-main">

                            <span class="project-sidebar-icon
                                         project-sidebar-icon-feedback"
                                  aria-hidden="true">

                                <i class="bi bi-chat-left-text"></i>

                            </span>


                            <div>

                                <h2 class="h5 fw-bold mb-0">
                                    Feedback
                                </h2>

                                <small class="text-muted">
                                    Project discussion
                                </small>

                            </div>

                        </div>


                        <span class="project-sidebar-count">

                            <i class="bi bi-chat-dots me-1"
                               aria-hidden="true"></i>

                            {{ $project->feedback->count() }}

                            {{
                                $project->feedback->count() === 1
                                    ? 'comment'
                                    : 'comments'
                            }}

                        </span>

                    </div>


                    {{-- =============================================
                         ADD FEEDBACK
                    ============================================== --}}

                    <div class="project-sidebar-form">

                        <form method="POST"
                              action="{{ route(
                                  'projects.feedback.store',
                                  $project
                              ) }}">

                            @csrf


                            <label for="body"
                                   class="form-label">

                                <i class="bi bi-pencil-square me-1"
                                   aria-hidden="true"></i>

                                Add Feedback

                            </label>


                            <textarea name="body"
                                      id="body"
                                      class="form-control"
                                      rows="4"
                                      maxlength="3000"
                                      placeholder="Share feedback, suggestions or project updates..."
                                      required>{{ old('body') }}</textarea>


                            <div class="form-text">

                                <i class="bi bi-info-circle me-1"
                                   aria-hidden="true"></i>

                                Share a useful update, suggestion
                                or comment with the project team.

                            </div>


                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           btn-sm
                                           mt-3">

                                <i class="bi bi-send me-1"
                                   aria-hidden="true"></i>

                                Post Feedback

                            </button>

                        </form>

                    </div>


                    {{-- =============================================
                         FEEDBACK LIST
                    ============================================== --}}

                    <div class="project-feedback-list">

                        @forelse($project->feedback as $feedback)

                            <div class="project-feedback-item">

                                <div class="d-flex
                                            justify-content-between
                                            align-items-start
                                            gap-3">

                                    <div class="project-feedback-author">

                                        <span class="project-member-avatar"
                                              aria-hidden="true">

                                            <i class="bi bi-person"></i>

                                        </span>


                                        <div>

                                            <div class="d-flex
                                                        flex-wrap
                                                        align-items-center
                                                        gap-2">

                                                <strong>

                                                    {{ $feedback->user->name }}

                                                </strong>


                                                @if(
                                                    $feedback->user_id
                                                    ===
                                                    $project->owner_id
                                                )

                                                    <span class="project-owner-badge">

                                                        <i class="bi bi-star-fill me-1"
                                                           aria-hidden="true"></i>

                                                        Project Owner

                                                    </span>

                                                @endif

                                            </div>


                                            <div class="small text-muted">

                                                <i class="bi bi-clock me-1"
                                                   aria-hidden="true"></i>

                                                {{
                                                    $feedback
                                                        ->created_at
                                                        ->diffForHumans()
                                                }}

                                            </div>

                                        </div>

                                    </div>


                                    @if(
                                        auth()->id()
                                            === $feedback->user_id
                                        ||
                                        auth()->id()
                                            === $project->owner_id
                                    )

                                        <form method="POST"
                                              action="{{ route(
                                                  'projects.feedback.destroy',
                                                  $feedback
                                              ) }}">

                                            @csrf
                                            @method('DELETE')


                                            <button type="submit"
                                                    class="btn
                                                           btn-link
                                                           text-danger
                                                           btn-sm
                                                           p-0
                                                           project-feedback-delete"
                                                    onclick="return confirm(
                                                        'Delete this feedback?'
                                                    )">

                                                <i class="bi bi-trash me-1"
                                                   aria-hidden="true"></i>

                                                Delete

                                            </button>

                                        </form>

                                    @endif

                                </div>


                                <div class="project-feedback-body mt-3">

                                    {!! nl2br(
                                        e($feedback->body)
                                    ) !!}

                                </div>

                            </div>

                        @empty

                            <div class="project-sidebar-empty">

                                <i class="bi bi-chat-square"
                                   aria-hidden="true"></i>

                                <span>
                                    No feedback has been posted yet.
                                </span>

                            </div>

                        @endforelse

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection