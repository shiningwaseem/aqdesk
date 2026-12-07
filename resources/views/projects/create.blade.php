@extends('layouts.app')

@section('title', 'Create Project - AQDesk')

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
                            'label' => 'Create Project'
                        ]
                    ]"
                />


                {{-- =====================================================
                     PAGE HEADER
                ====================================================== --}}

                <x-page-header
                    kicker="Collaboration Workspace"
                    title="Create Project"
                    description="Create a collaborative workspace for your project, provide the required details and invite other AQDesk members to work with you."
                    secondaryText="My Projects"
                    :secondaryUrl="route('projects.index')"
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
                     PROJECT FORM
                ====================================================== --}}

                <div class="dashboard-card">


                    {{-- Form Heading --}}
                    <div class="project-form-heading">

                        <div class="project-form-heading-icon"
                             aria-hidden="true">

                            <i class="bi bi-kanban"></i>

                        </div>


                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Project Information
                            </h2>

                            <p class="small text-muted mb-0">
                                Add the main information for your
                                collaboration workspace.
                            </p>

                        </div>

                    </div>


                    <hr class="my-4">


                    <form method="POST"
                          action="{{ route('projects.store') }}">

                        @csrf


                        @include('projects._form')


                        {{-- =================================================
                             ACTIONS
                        ================================================== --}}

                        <div class="project-form-actions mt-4">

                            <button type="submit"
                                    name="action"
                                    value="active"
                                    class="btn
                                           btn-aq-primary
                                           px-4">

                                <i class="bi bi-check-circle me-1"
                                   aria-hidden="true"></i>

                                Create Project

                            </button>


                            <button type="submit"
                                    name="action"
                                    value="draft"
                                    class="btn
                                           btn-aq-outline
                                           px-4">

                                <i class="bi bi-file-earmark me-1"
                                   aria-hidden="true"></i>

                                Save as Draft

                            </button>


                            <a href="{{ route('projects.index') }}"
                               class="btn
                                      btn-link
                                      text-muted
                                      text-decoration-none">

                                <i class="bi bi-x-circle me-1"
                                   aria-hidden="true"></i>

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection