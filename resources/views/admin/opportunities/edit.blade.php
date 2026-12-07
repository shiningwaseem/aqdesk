@extends('layouts.app')

@section('title', 'Edit Opportunity - AQDesk')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-9">

                {{-- =================================================
                     HEADER
                ================================================== --}}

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

                            <i class="bi bi-pencil-square
                                      admin-title-icon"
                               aria-hidden="true"></i>

                            Edit Opportunity

                        </h1>


                        <p class="dashboard-subtitle mb-0">

                            <i class="bi bi-briefcase me-1"
                               aria-hidden="true"></i>

                            {{ $opportunity->title }}

                        </p>

                    </div>


                    <a href="{{ route(
                            'admin.opportunities.index'
                        ) }}"
                       class="btn btn-aq-outline">

                        <i class="bi bi-arrow-left me-1"
                           aria-hidden="true"></i>

                        Back

                    </a>

                </div>


                {{-- =================================================
                     VALIDATION
                ================================================== --}}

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


                {{-- =================================================
                     OPPORTUNITY SUMMARY
                ================================================== --}}

                <div class="admin-opportunity-summary mb-4">

                    <span class="admin-opportunity-summary-icon"
                          aria-hidden="true">

                        @if($opportunity->type === 'internship')

                            <i class="bi bi-mortarboard"></i>

                        @else

                            <i class="bi bi-briefcase"></i>

                        @endif

                    </span>


                    <div class="flex-grow-1">

                        <strong>
                            {{ $opportunity->title }}
                        </strong>


                        <div class="small text-muted">

                            <i class="bi bi-building me-1"
                               aria-hidden="true"></i>

                            {{ $opportunity->company_name }}

                        </div>

                    </div>


                    <span class="application-status
                        status-{{ $opportunity->status }}">

                        {{ ucfirst($opportunity->status) }}

                    </span>

                </div>


                {{-- =================================================
                     FORM CARD
                ================================================== --}}

                <div class="dashboard-card">

                    <div class="admin-form-heading mb-4">

                        <span class="admin-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-file-earmark-text"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Opportunity Details
                            </h2>


                            <p class="small text-muted mb-0">
                                Update the opportunity details and publishing status.
                            </p>

                        </div>

                    </div>


                    <form method="POST"
                          action="{{ route(
                              'admin.opportunities.update',
                              $opportunity
                          ) }}">

                        @csrf
                        @method('PUT')


                        @include(
                            'admin.opportunities._form'
                        )


                        <div class="d-flex
                                    flex-wrap
                                    gap-2
                                    mt-2">

                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           px-4">

                                <i class="bi bi-check2-circle me-1"
                                   aria-hidden="true"></i>

                                Save Changes

                            </button>


                            <a href="{{ route(
                                    'admin.opportunities.index'
                                ) }}"
                               class="btn
                                      btn-aq-outline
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