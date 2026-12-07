@extends('layouts.app')

@section('title', 'SEO Settings - AQDesk')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-10">

                {{-- =================================================
                     HEADER
                ================================================== --}}

                <div class="mb-4">

                    <span class="role-badge">

                        <i class="bi bi-shield-lock me-1"
                           aria-hidden="true"></i>

                        Administrator

                    </span>


                    <h1 class="dashboard-title h2 mt-3 mb-1">

                        <i class="bi bi-search me-1"
                           aria-hidden="true"></i>

                        SEO Settings

                    </h1>


                    <p class="dashboard-subtitle mb-0">

                        Manage global search engine settings and
                        SEO metadata for key AQDesk pages.

                    </p>

                </div>


                {{-- =================================================
                     SUCCESS
                ================================================== --}}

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


                {{-- =================================================
                     VALIDATION
                ================================================== --}}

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


                <form method="POST"
                      action="{{ route(
                          'admin.settings.seo.update'
                      ) }}"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')


                    {{-- =================================================
                         GLOBAL SEO
                    ================================================== --}}

                    <div class="dashboard-card mb-4">

                        <div class="admin-form-heading mb-4">

                            <span class="admin-section-icon"
                                  aria-hidden="true">

                                <i class="bi bi-globe2"></i>

                            </span>

                            <div>

                                <h2 class="h5 fw-bold mb-1">
                                    Global SEO
                                </h2>

                                <p class="small text-muted mb-0">

                                    Default metadata used when a page
                                    does not define its own SEO values.

                                </p>

                            </div>

                        </div>


                        <div class="row">


                            {{-- Site Name --}}
                            <div class="col-md-6 mb-3">

                                <label for="site_name"
                                       class="form-label">

                                    Site Name

                                </label>

                                <input type="text"
                                       name="site_name"
                                       id="site_name"
                                       class="form-control"
                                       value="{{ old(
                                           'site_name',
                                           $setting->site_name
                                       ) }}"
                                       required>

                            </div>


                            {{-- Default Title --}}
                            <div class="col-md-6 mb-3">

                                <label for="default_title"
                                       class="form-label">

                                    Default Meta Title

                                </label>

                                <input type="text"
                                       name="default_title"
                                       id="default_title"
                                       class="form-control"
                                       value="{{ old(
                                           'default_title',
                                           $setting->default_title
                                       ) }}"
                                       maxlength="255">

                            </div>

                        </div>


                        {{-- Default Description --}}
                        <div class="mb-3">

                            <label for="default_description"
                                   class="form-label">

                                Default Meta Description

                            </label>

                            <textarea name="default_description"
                                      id="default_description"
                                      class="form-control"
                                      rows="3"
                                      maxlength="500">{{ old(
                                          'default_description',
                                          $setting->default_description
                                      ) }}</textarea>

                        </div>


                        {{-- Keywords --}}
                        <div class="mb-4">

                            <label for="default_keywords"
                                   class="form-label">

                                Default Keywords

                            </label>

                            <textarea name="default_keywords"
                                      id="default_keywords"
                                      class="form-control"
                                      rows="2"
                                      maxlength="1000"
                                      placeholder="questions, learning, collaboration, careers">{{ old(
                                          'default_keywords',
                                          $setting->default_keywords
                                      ) }}</textarea>

                            <div class="form-text">
                                Separate keywords with commas.
                            </div>

                        </div>


                        <div class="row">


                            {{-- Robots Index --}}
                            <div class="col-md-4 mb-3">

                                <label class="form-label d-block">
                                    Search Engine Indexing
                                </label>

                                <input type="hidden"
                                       name="robots_index"
                                       value="0">

                                <div class="form-check form-switch">

                                    <input class="form-check-input"
                                           type="checkbox"
                                           id="robots_index"
                                           name="robots_index"
                                           value="1"
                                           @checked(
                                               old(
                                                   'robots_index',
                                                   $setting->robots_index
                                               )
                                           )>

                                    <label class="form-check-label"
                                           for="robots_index">

                                        Allow indexing

                                    </label>

                                </div>

                            </div>


                            {{-- Robots Follow --}}
                            <div class="col-md-4 mb-3">

                                <label class="form-label d-block">
                                    Link Crawling
                                </label>

                                <input type="hidden"
                                       name="robots_follow"
                                       value="0">

                                <div class="form-check form-switch">

                                    <input class="form-check-input"
                                           type="checkbox"
                                           id="robots_follow"
                                           name="robots_follow"
                                           value="1"
                                           @checked(
                                               old(
                                                   'robots_follow',
                                                   $setting->robots_follow
                                               )
                                           )>

                                    <label class="form-check-label"
                                           for="robots_follow">

                                        Follow links

                                    </label>

                                </div>

                            </div>


                            {{-- Twitter Card --}}
                            <div class="col-md-4 mb-3">

                                <label for="twitter_card"
                                       class="form-label">

                                    Social Card Style

                                </label>

                                <select name="twitter_card"
                                        id="twitter_card"
                                        class="form-select">

                                    <option value="summary"
                                        @selected(
                                            old(
                                                'twitter_card',
                                                $setting->twitter_card
                                            ) === 'summary'
                                        )>

                                        Summary

                                    </option>

                                    <option value="summary_large_image"
                                        @selected(
                                            old(
                                                'twitter_card',
                                                $setting->twitter_card
                                            ) === 'summary_large_image'
                                        )>

                                        Large Image

                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         SOCIAL SHARING IMAGE
                    ================================================== --}}

                    <div class="dashboard-card mb-4">

                        <div class="admin-form-heading mb-4">

                            <span class="admin-section-icon"
                                  aria-hidden="true">

                                <i class="bi bi-share"></i>

                            </span>

                            <div>

                                <h2 class="h5 fw-bold mb-1">
                                    Social Sharing Image
                                </h2>

                                <p class="small text-muted mb-0">

                                    Default image used by Open Graph
                                    and social sharing previews.

                                </p>

                            </div>

                        </div>


                        @if($setting->og_image_path)

                            <div class="mb-3">

                                <img
                                    src="{{ asset(
                                        'storage/' .
                                        $setting->og_image_path
                                    ) }}"
                                    alt="Current social sharing image"
                                    class="img-fluid rounded border"
                                    style="max-height: 240px;"
                                >

                            </div>

                        @endif


                        <label for="og_image"
                               class="form-label">

                            Upload / Replace Image

                        </label>


                        <input type="file"
                               name="og_image"
                               id="og_image"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp">

                        <div class="form-text">
                            JPG, PNG or WebP. Maximum 4 MB.
                        </div>

                    </div>


                    {{-- =================================================
                         PAGE SEO
                    ================================================== --}}

                    <div class="dashboard-card mb-4">

                        <div class="admin-form-heading mb-4">

                            <span class="admin-section-icon"
                                  aria-hidden="true">

                                <i class="bi bi-file-earmark-code"></i>

                            </span>

                            <div>

                                <h2 class="h5 fw-bold mb-1">
                                    Page SEO
                                </h2>

                                <p class="small text-muted mb-0">

                                    Custom metadata for important
                                    public pages.

                                </p>

                            </div>

                        </div>


                        <div class="accordion"
                             id="seoPagesAccordion">

                            @foreach(
                                $pageDefinitions
                                as $pageKey => $pageName
                            )

                                @php
                                    $page = $pages->get($pageKey);
                                @endphp


                                <div class="accordion-item">

                                    <h2 class="accordion-header">

                                        <button
                                            class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#seo-{{
                                                $pageKey
                                            }}"
                                            aria-expanded="false">

                                            <i class="bi bi-file-text me-2"
                                               aria-hidden="true"></i>

                                            {{ $pageName }}

                                        </button>

                                    </h2>


                                    <div id="seo-{{ $pageKey }}"
                                         class="accordion-collapse collapse"
                                         data-bs-parent="#seoPagesAccordion">

                                        <div class="accordion-body">


                                            {{-- Indexable --}}
                                            <div class="mb-3">

                                                <input type="hidden"
                                                       name="pages[{{ $pageKey }}][indexable]"
                                                       value="0">

                                                <div class="form-check
                                                            form-switch">

                                                    <input
                                                        class="form-check-input"
                                                        type="checkbox"
                                                        id="indexable-{{
                                                            $pageKey
                                                        }}"
                                                        name="pages[{{ $pageKey }}][indexable]"
                                                        value="1"
                                                        @checked(
                                                            old(
                                                                'pages.' .
                                                                $pageKey .
                                                                '.indexable',
                                                                $page?->indexable
                                                                ?? true
                                                            )
                                                        )
                                                    >

                                                    <label
                                                        class="form-check-label"
                                                        for="indexable-{{
                                                            $pageKey
                                                        }}">

                                                        Allow this page
                                                        to be indexed

                                                    </label>

                                                </div>

                                            </div>


                                            {{-- Title --}}
                                            <div class="mb-3">

                                                <label class="form-label"
                                                       for="title-{{
                                                           $pageKey
                                                       }}">

                                                    Meta Title

                                                </label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    id="title-{{
                                                        $pageKey
                                                    }}"
                                                    name="pages[{{ $pageKey }}][meta_title]"
                                                    maxlength="255"
                                                    value="{{ old(
                                                        'pages.' .
                                                        $pageKey .
                                                        '.meta_title',
                                                        $page?->meta_title
                                                    ) }}"
                                                >

                                            </div>


                                            {{-- Description --}}
                                            <div class="mb-3">

                                                <label class="form-label"
                                                       for="description-{{
                                                           $pageKey
                                                       }}">

                                                    Meta Description

                                                </label>

                                                <textarea
                                                    class="form-control"
                                                    id="description-{{
                                                        $pageKey
                                                    }}"
                                                    name="pages[{{ $pageKey }}][meta_description]"
                                                    rows="3"
                                                    maxlength="500"
                                                >{{ old(
                                                    'pages.' .
                                                    $pageKey .
                                                    '.meta_description',
                                                    $page?->meta_description
                                                ) }}</textarea>

                                            </div>


                                            {{-- Keywords --}}
                                            <div>

                                                <label class="form-label"
                                                       for="keywords-{{
                                                           $pageKey
                                                       }}">

                                                    Keywords

                                                </label>

                                                <textarea
                                                    class="form-control"
                                                    id="keywords-{{
                                                        $pageKey
                                                    }}"
                                                    name="pages[{{ $pageKey }}][meta_keywords]"
                                                    rows="2"
                                                    maxlength="1000"
                                                >{{ old(
                                                    'pages.' .
                                                    $pageKey .
                                                    '.meta_keywords',
                                                    $page?->meta_keywords
                                                ) }}</textarea>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>


                    {{-- Save --}}
                    <div class="d-flex
                                flex-wrap
                                gap-2
                                mb-4">

                        <button type="submit"
                                class="btn btn-aq-primary px-4">

                            <i class="bi bi-floppy me-1"
                               aria-hidden="true"></i>

                            Save SEO Settings

                        </button>

                    </div>

                </form>


                {{-- =================================================
                     REMOVE OG IMAGE
                ================================================== --}}

                @if($setting->og_image_path)

                    <div class="dashboard-card">

                        <h2 class="h5 fw-bold mb-2">

                            <i class="bi bi-image me-1"
                               aria-hidden="true"></i>

                            Open Graph Image

                        </h2>

                        <p class="text-muted small">
                            Remove the custom social sharing image.
                        </p>


                        <form method="POST"
                              action="{{ route(
                                  'admin.settings.seo.og-image.remove'
                              ) }}"
                              onsubmit="return confirm(
                                  'Remove the Open Graph image?'
                              );">

                            @csrf
                            @method('DELETE')


                            <button type="submit"
                                    class="btn btn-outline-danger">

                                <i class="bi bi-trash me-1"
                                   aria-hidden="true"></i>

                                Remove Image

                            </button>

                        </form>

                    </div>

                @endif

            </div>

        </div>

    </div>

</section>

@endsection