@extends('layouts.app')

@section('title', 'Branding Settings - AQDesk')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-9">

                {{-- Header --}}
                <div class="mb-4">

                    <span class="role-badge">

                        <i class="bi bi-shield-lock me-1"
                           aria-hidden="true"></i>

                        Administrator

                    </span>


                    <h1 class="dashboard-title h2 mt-3 mb-1">

                        <i class="bi bi-palette"
                           aria-hidden="true"></i>

                        Branding Settings

                    </h1>


                    <p class="dashboard-subtitle mb-0">

                        Manage the website logo and browser favicon.

                    </p>

                </div>


                {{-- Success --}}
                @if(session('success'))

                    <div class="alert alert-success admin-alert"
                         role="status">

                        <i class="bi bi-check-circle-fill"
                           aria-hidden="true"></i>

                        <div>
                            {{ session('success') }}
                        </div>

                    </div>

                @endif


                {{-- Validation --}}
                @if($errors->any())

                    <div class="alert alert-danger admin-alert"
                         role="alert">

                        <i class="bi bi-exclamation-triangle-fill"
                           aria-hidden="true"></i>

                        <div>

                            <strong>
                                Please check the following:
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
                     UPLOAD FORM
                ================================================== --}}

                <div class="dashboard-card mb-4">

                    <form method="POST"
                          action="{{ route(
                              'admin.settings.branding.update'
                          ) }}"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')


                        {{-- Logo --}}
                        <div class="mb-5">

                            <div class="admin-form-heading mb-3">

                                <span class="admin-section-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-image"></i>

                                </span>

                                <div>

                                    <h2 class="h5 fw-bold mb-1">
                                        Website Logo
                                    </h2>

                                    <p class="small text-muted mb-0">
                                        Used in the main navigation and footer.
                                    </p>

                                </div>

                            </div>


                            @if($setting?->logo_path)

                                <div class="branding-preview mb-3">

                                    <img src="{{ asset(
                                        'storage/' . $setting->logo_path
                                    ) }}"
                                         alt="Current AQDesk logo">

                                </div>

                            @else

                                <div class="branding-empty-preview mb-3">

                                    <i class="bi bi-image"
                                       aria-hidden="true"></i>

                                    <span>
                                        No custom logo uploaded.
                                    </span>

                                </div>

                            @endif


                            <label for="logo"
                                   class="form-label">

                                Upload / Replace Logo

                            </label>


                            <input type="file"
                                   name="logo"
                                   id="logo"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png,.webp">


                            <div class="form-text">
                                JPG, PNG or WebP. Maximum 2 MB.
                            </div>

                        </div>


                        <hr class="my-4">


                        {{-- Favicon --}}
                        <div class="mb-4">

                            <div class="admin-form-heading mb-3">

                                <span class="admin-section-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-browser-chrome"></i>

                                </span>

                                <div>

                                    <h2 class="h5 fw-bold mb-1">
                                        Website Favicon
                                    </h2>

                                    <p class="small text-muted mb-0">
                                        Displayed in browser tabs and bookmarks.
                                    </p>

                                </div>

                            </div>


                            @if($setting?->favicon_path)

                                <div class="branding-favicon-preview mb-3">

                                    <img src="{{ asset(
                                        'storage/' . $setting->favicon_path
                                    ) }}"
                                         alt="Current AQDesk favicon">

                                </div>

                            @else

                                <div class="branding-empty-preview mb-3">

                                    <i class="bi bi-browser-chrome"
                                       aria-hidden="true"></i>

                                    <span>
                                        Default favicon is currently being used.
                                    </span>

                                </div>

                            @endif


                            <label for="favicon"
                                   class="form-label">

                                Upload / Replace Favicon

                            </label>


                            <input type="file"
                                   name="favicon"
                                   id="favicon"
                                   class="form-control"
                                   accept=".png,.ico,.webp">


                            <div class="form-text">
                                PNG, ICO or WebP. Maximum 1 MB.
                            </div>

                        </div>


                        <button type="submit"
                                class="btn btn-aq-primary px-4">

                            <i class="bi bi-floppy me-1"
                               aria-hidden="true"></i>

                            Save Branding

                        </button>

                    </form>

                </div>


                {{-- =================================================
                     REMOVE CUSTOM BRANDING
                ================================================== --}}

                @if(
                    $setting?->logo_path
                    || $setting?->favicon_path
                )

                    <div class="dashboard-card">

                        <h2 class="h5 fw-bold mb-3">

                            <i class="bi bi-arrow-counterclockwise me-1"
                               aria-hidden="true"></i>

                            Restore Defaults

                        </h2>


                        <p class="text-muted small">

                            Remove uploaded branding and return
                            to AQDesk defaults.

                        </p>


                        <div class="d-flex flex-wrap gap-2">

                            @if($setting?->logo_path)

                                <form method="POST"
                                      action="{{ route(
                                          'admin.settings.branding.logo.remove'
                                      ) }}"
                                      onsubmit="return confirm(
                                          'Remove the custom logo?'
                                      );">

                                    @csrf
                                    @method('DELETE')


                                    <button type="submit"
                                            class="btn btn-outline-danger">

                                        <i class="bi bi-trash me-1"
                                           aria-hidden="true"></i>

                                        Remove Logo

                                    </button>

                                </form>

                            @endif


                            @if($setting?->favicon_path)

                                <form method="POST"
                                      action="{{ route(
                                          'admin.settings.branding.favicon.remove'
                                      ) }}"
                                      onsubmit="return confirm(
                                          'Remove the custom favicon?'
                                      );">

                                    @csrf
                                    @method('DELETE')


                                    <button type="submit"
                                            class="btn btn-outline-danger">

                                        <i class="bi bi-trash me-1"
                                           aria-hidden="true"></i>

                                        Remove Favicon

                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>

</section>

@endsection