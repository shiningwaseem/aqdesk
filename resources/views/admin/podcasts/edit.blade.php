@extends('layouts.app')

@section('title', 'Edit Podcast - AQDesk')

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

                            Edit Podcast

                        </h1>


                        <p class="dashboard-subtitle mb-0">

                            <i class="bi bi-mic me-1"
                               aria-hidden="true"></i>

                            {{ $podcast->title }}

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
                     SUMMARY
                ================================================== --}}

                <div class="admin-podcast-summary mb-4">

                    <span class="admin-podcast-summary-icon"
                          aria-hidden="true">

                        <i class="bi bi-mic"></i>

                    </span>


                    <div class="flex-grow-1">

                        <strong>
                            {{ $podcast->title }}
                        </strong>


                        <div class="small text-muted mt-1">

                            @if($podcast->audio_path)

                                <i class="bi bi-file-earmark-music me-1"
                                   aria-hidden="true"></i>

                                Uploaded Audio

                            @elseif($podcast->external_url)

                                <i class="bi bi-link-45deg me-1"
                                   aria-hidden="true"></i>

                                External URL

                            @else

                                <i class="bi bi-dash-circle me-1"
                                   aria-hidden="true"></i>

                                No content source

                            @endif

                        </div>

                    </div>


                    <span class="
                        podcast-status
                        podcast-status-{{ $podcast->status }}
                    ">

                        {{ ucfirst($podcast->status) }}

                    </span>

                </div>


                {{-- =================================================
                     FORM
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

                                Update podcast content,
                                source or publishing status.

                            </p>

                        </div>

                    </div>


                    <form method="POST"
                          enctype="multipart/form-data"
                          action="{{ route(
                              'admin.podcasts.update',
                              $podcast
                          ) }}">

                        @csrf
                        @method('PUT')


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

                                <i class="bi bi-check2-circle me-1"
                                   aria-hidden="true"></i>

                                Save Changes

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