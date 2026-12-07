@extends('layouts.app')

@section('title', 'Edit Project - AQDesk')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-9">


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
                            'label' => $project->title,
                            'url' => route(
                                'projects.show',
                                $project
                            )
                        ],
                        [
                            'label' => 'Edit Project'
                        ]
                    ]"
                />


                {{-- =====================================================
                     PAGE HEADER
                ====================================================== --}}

                <x-page-header
                    kicker="Project Management"
                    title="Edit Project"
                    :description="$project->title"
                    secondaryText="Back to Project"
                    :secondaryUrl="route(
                        'projects.show',
                        $project
                    )"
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


                {{-- =====================================================
                     EDIT FORM
                ====================================================== --}}

                <div class="dashboard-card">


                    {{-- Form Heading --}}
                    <div class="project-form-heading">

                        <div class="project-form-heading-icon"
                             aria-hidden="true">

                            <i class="bi bi-pencil-square"></i>

                        </div>


                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Update Project
                            </h2>

                            <p class="small text-muted mb-0">
                                Update the project information
                                and current project status.
                            </p>

                        </div>

                    </div>


                    <hr class="my-4">


                    <form method="POST"
                          action="{{ route(
                              'projects.update',
                              $project
                          ) }}">

                        @csrf
                        @method('PUT')


                        @include('projects._form')


                        {{-- =================================================
                             PROJECT STATUS
                        ================================================== --}}

                        <div class="mb-4">

                            <label for="status"
                                   class="form-label">

                                <i class="bi bi-activity me-1"
                                   aria-hidden="true"></i>

                                Project Status

                            </label>


                            <select name="status"
                                    id="status"
                                    class="form-select"
                                    required>


                                <option value="draft"
                                    @selected(
                                        old(
                                            'status',
                                            $project->status
                                        ) === 'draft'
                                    )>

                                    Draft

                                </option>


                                <option value="active"
                                    @selected(
                                        old(
                                            'status',
                                            $project->status
                                        ) === 'active'
                                    )>

                                    Active

                                </option>


                                <option value="completed"
                                    @selected(
                                        old(
                                            'status',
                                            $project->status
                                        ) === 'completed'
                                    )>

                                    Completed

                                </option>

                            </select>


                            <div class="form-text">

                                <i class="bi bi-info-circle me-1"
                                   aria-hidden="true"></i>

                                Set the current stage of this
                                project workspace.

                            </div>

                        </div>


                        {{-- =================================================
                             ACTIONS
                        ================================================== --}}

                        <div class="project-form-actions">

                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           px-4">

                                <i class="bi bi-check2-circle me-1"
                                   aria-hidden="true"></i>

                                Save Changes

                            </button>


                            <a href="{{ route(
                                    'projects.show',
                                    $project
                                ) }}"
                               class="btn
                                      btn-aq-outline
                                      px-4">

                                <i class="bi bi-arrow-left me-1"
                                   aria-hidden="true"></i>

                                Back to Project

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection