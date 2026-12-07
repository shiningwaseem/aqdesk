@extends('layouts.app')

@section('title', 'Apply - ' . $opportunity->title)

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-8">

                {{-- =====================================================
                     BREADCRUMBS
                ====================================================== --}}

                <x-breadcrumbs
                    :items="[
                        [
                            'label' => 'Home',
                            'url' => route('home')
                        ],
                        [
                            'label' => 'Opportunities',
                            'url' => route('opportunities.index')
                        ],
                        [
                            'label' => $opportunity->title,
                            'url' => route(
                                'opportunities.show',
                                $opportunity
                            )
                        ],
                        [
                            'label' => 'Apply'
                        ]
                    ]"
                />


                {{-- =====================================================
                     HEADER
                ====================================================== --}}

                <div class="application-form-header">

                    <div class="application-form-header-icon"
                         aria-hidden="true">

                        <i class="bi bi-send-check"></i>

                    </div>


                    <div>

                        <span class="section-kicker">
                            Job Application
                        </span>


                        <h1 class="dashboard-title h2 mt-2 mb-2">

                            Apply for
                            {{ $opportunity->title }}

                        </h1>


                        <div class="application-form-opportunity-meta">

                            <span>

                                <i class="bi bi-building"
                                   aria-hidden="true"></i>

                                {{ $opportunity->company_name }}

                            </span>


                            @if($opportunity->location)

                                <span>

                                    <i class="bi bi-geo-alt"
                                       aria-hidden="true"></i>

                                    {{ $opportunity->location }}

                                </span>

                            @endif


                            <span>

                                @if($opportunity->type === 'internship')

                                    <i class="bi bi-mortarboard"
                                       aria-hidden="true"></i>

                                @else

                                    <i class="bi bi-briefcase"
                                       aria-hidden="true"></i>

                                @endif

                                {{ ucfirst($opportunity->type) }}

                            </span>

                        </div>

                    </div>

                </div>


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


                {{-- =====================================================
                     APPLICATION FORM
                ====================================================== --}}

                <div class="dashboard-card">

                    <div class="application-form-heading">

                        <span class="application-form-heading-icon"
                              aria-hidden="true">

                            <i class="bi bi-file-earmark-person"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-0">
                                Application Details
                            </h2>

                            <small class="text-muted">
                                Complete your application or save it
                                as a draft to finish later.
                            </small>

                        </div>

                    </div>


                    <form method="POST"
                          enctype="multipart/form-data"
                          action="{{ route(
                              'applications.save',
                              $opportunity
                          ) }}">

                        @csrf


                        {{-- =================================================
                             COVER LETTER
                        ================================================== --}}

                        <div class="mb-4">

                            <label for="cover_letter"
                                   class="form-label">

                                <i class="bi bi-file-text me-1"
                                   aria-hidden="true"></i>

                                Cover Letter

                            </label>


                            <textarea class="form-control"
                                      id="cover_letter"
                                      name="cover_letter"
                                      rows="10"
                                      maxlength="5000"
                                      placeholder="Explain why you are interested in this opportunity...">{{ old(
                                          'cover_letter',
                                          $application?->cover_letter
                                      ) }}</textarea>


                            <div class="form-text">

                                <i class="bi bi-info-circle me-1"
                                   aria-hidden="true"></i>

                                Required when submitting the final
                                application. Maximum 5,000 characters.

                            </div>

                        </div>


                        {{-- =================================================
                             RESUME / CV
                        ================================================== --}}

                        <div class="mb-4">

                            <label for="resume"
                                   class="form-label">

                                <i class="bi bi-file-earmark-arrow-up me-1"
                                   aria-hidden="true"></i>

                                Resume / CV

                            </label>


                            <div class="application-upload-box">

                                <div class="application-upload-icon"
                                     aria-hidden="true">

                                    <i class="bi bi-cloud-arrow-up"></i>

                                </div>


                                <div class="flex-grow-1">

                                    <input type="file"
                                           class="form-control"
                                           id="resume"
                                           name="resume"
                                           accept=".pdf,.doc,.docx">


                                    <div class="form-text">

                                        <i class="bi bi-file-earmark-check me-1"
                                           aria-hidden="true"></i>

                                        PDF, DOC or DOCX.
                                        Maximum file size 2 MB.

                                    </div>

                                </div>

                            </div>


                            @if($application?->resume_path)

                                <div class="application-resume-attached">

                                    <i class="bi bi-check-circle-fill"
                                       aria-hidden="true"></i>

                                    <div>

                                        <strong>
                                            Resume already attached
                                        </strong>

                                        <div class="small">
                                            Your saved draft already
                                            contains a resume. Uploading
                                            another file will replace it.
                                        </div>

                                    </div>

                                </div>

                            @endif

                        </div>


                        <hr class="my-4">


                        {{-- =================================================
                             ACTION INFORMATION
                        ================================================== --}}

                        <div class="application-submit-info">

                            <i class="bi bi-lightbulb"
                               aria-hidden="true"></i>

                            <div>

                                <strong>
                                    Not ready to submit?
                                </strong>

                                <div class="small text-muted">
                                    Save your application as a draft
                                    and continue it later from
                                    My Applications.
                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                             ACTIONS
                        ================================================== --}}

                        <div class="application-form-actions">

                            <button type="submit"
                                    name="action"
                                    value="submitted"
                                    class="btn
                                           btn-aq-primary
                                           px-4">

                                <i class="bi bi-send-check me-1"
                                   aria-hidden="true"></i>

                                Submit Application

                            </button>


                            <button type="submit"
                                    name="action"
                                    value="draft"
                                    class="btn
                                           btn-aq-outline
                                           px-4">

                                <i class="bi bi-floppy me-1"
                                   aria-hidden="true"></i>

                                Save as Draft

                            </button>


                            <a href="{{ route(
                                    'opportunities.show',
                                    $opportunity
                                ) }}"
                               class="btn
                                      btn-outline-secondary
                                      px-4">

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