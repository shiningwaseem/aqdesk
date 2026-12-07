@extends('layouts.app')

@section('title', 'Create Podcast - AQDesk')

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

                            <i class="bi bi-mic
                                      admin-title-icon"
                               aria-hidden="true"></i>

                            Create Podcast

                        </h1>


                        <p class="dashboard-subtitle mb-0">

                            Publish educational podcast
                            content for the AQDesk community.

                        </p>

                    </div>


                    <a href="{{ route(
                            'admin.podcasts.index'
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
                     FORM CARD
                ================================================== --}}

                <div class="dashboard-card">

                    <div class="admin-form-heading mb-4">

                        <span class="admin-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-file-earmark-music"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Podcast Details
                            </h2>


                            <p class="small text-muted mb-0">

                                Add podcast information and
                                choose an audio source.

                            </p>

                        </div>

                    </div>


                    <form method="POST"
                          enctype="multipart/form-data"
                          action="{{ route(
                              'admin.podcasts.store'
                          ) }}">

                        @csrf


                        @include(
                            'admin.podcasts._form'
                        )


                        <div class="d-flex
                                    flex-wrap
                                    gap-2
                                    mt-2">

                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           px-4">

                                <i class="bi bi-plus-circle me-1"
                                   aria-hidden="true"></i>

                                Create Podcast

                            </button>


                            <a href="{{ route(
                                    'admin.podcasts.index'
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