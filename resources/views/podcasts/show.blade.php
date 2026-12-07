@extends('layouts.app')

@section('title', $podcast->title . ' - AQDesk')

@section(
    'meta_description',
    \Illuminate\Support\Str::limit(
        \Illuminate\Support\Str::squish(
            strip_tags($podcast->description)
        ),
        155,
        ''
    )
)

@section(
    'canonical',
    route('podcasts.show', $podcast)
)

@section('og_type', 'article')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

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
                    'label' => 'Podcasts',
                    'url' => route('podcasts.index')
                ],
                [
                    'label' => $podcast->title
                ]
            ]"
        />


        <div class="row justify-content-center">

            <div class="col-xl-9">

                <article class="dashboard-card
                                podcast-detail-card">


                    {{-- =================================================
                         HEADER
                    ================================================== --}}

                    <div class="podcast-detail-header">

                        <div class="podcast-detail-icon"
                             aria-hidden="true">

                            <i class="bi bi-mic-fill"></i>

                        </div>


                        <div class="flex-grow-1">

                            <span class="section-kicker">

                                <i class="bi bi-headphones me-1"
                                   aria-hidden="true"></i>

                                Educational Podcast

                            </span>


                            <h1 class="h2 fw-bold mt-2 mb-3">

                                {{ $podcast->title }}

                            </h1>


                            {{-- Metadata --}}
                            <div class="podcast-detail-meta">


                                {{-- Creator --}}
                                <span>

                                    <i class="bi bi-person-circle"
                                       aria-hidden="true"></i>

                                    Published by

                                    <strong>
                                        {{ $podcast->creator->name }}
                                    </strong>

                                </span>


                                {{-- Published Date --}}
                                @if($podcast->published_at)

                                    <span>

                                        <i class="bi bi-calendar3"
                                           aria-hidden="true"></i>

                                        {{ $podcast
                                            ->published_at
                                            ->format('d M Y')
                                        }}

                                    </span>

                                @endif


                                {{-- Duration --}}
                                @if($podcast->duration_minutes)

                                    <span>

                                        <i class="bi bi-clock"
                                           aria-hidden="true"></i>

                                        {{ $podcast->duration_minutes }}
                                        minutes

                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         AUDIO PLAYER
                    ================================================== --}}

                    @if($podcast->audio_path)

                        <div class="podcast-player-section">

                            <div class="podcast-section-heading">

                                <div class="podcast-section-icon"
                                     aria-hidden="true">

                                    <i class="bi bi-play-circle"></i>

                                </div>


                                <div>

                                    <span class="section-kicker">
                                        Audio
                                    </span>

                                    <h2 class="h5 fw-bold mb-0">
                                        Listen to Podcast
                                    </h2>

                                </div>

                            </div>


                            <div class="podcast-player mt-3">

                                <audio controls
                                       preload="metadata"
                                       class="w-100">

                                    <source
                                        src="{{ route(
                                            'podcasts.media',
                                            $podcast
                                        ) }}">

                                    Your browser does not
                                    support audio playback.

                                </audio>

                            </div>

                        </div>

                    @endif


                    {{-- =================================================
                         EXTERNAL PODCAST
                    ================================================== --}}

                    @if($podcast->external_url)

                        <div class="podcast-external-section">

                            <div class="podcast-section-heading">

                                <div class="podcast-section-icon
                                            podcast-section-icon-external"
                                     aria-hidden="true">

                                    <i class="bi bi-box-arrow-up-right"></i>

                                </div>


                                <div>

                                    <span class="section-kicker">
                                        External Content
                                    </span>

                                    <h2 class="h5 fw-bold mb-0">
                                        External Podcast
                                    </h2>

                                </div>

                            </div>


                            <p class="text-muted mt-3 mb-3">

                                This podcast is also available
                                through an external platform.

                            </p>


                            <a href="{{ $podcast->external_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-aq-primary">

                                <i class="bi bi-box-arrow-up-right me-1"
                                   aria-hidden="true"></i>

                                Open External Podcast

                            </a>

                        </div>

                    @endif


                    <hr class="my-4">


                    {{-- =================================================
                         ABOUT
                    ================================================== --}}

                    <div class="podcast-section-heading">

                        <div class="podcast-section-icon
                                    podcast-section-icon-about"
                             aria-hidden="true">

                            <i class="bi bi-card-text"></i>

                        </div>


                        <div>

                            <span class="section-kicker">
                                About
                            </span>

                            <h2 class="h5 fw-bold mb-0">
                                About this Podcast
                            </h2>

                        </div>

                    </div>


                    <div class="question-body mt-3">

                        {!! nl2br(
                            e($podcast->description)
                        ) !!}

                    </div>


                    {{-- =================================================
                         BACK ACTION
                    ================================================== --}}

                    <div class="podcast-detail-footer">

                        <a href="{{ route('podcasts.index') }}"
                           class="btn btn-aq-outline">

                            <i class="bi bi-arrow-left me-1"
                               aria-hidden="true"></i>

                            Back to Podcasts

                        </a>

                    </div>

                </article>

            </div>

        </div>

    </div>

</section>

@endsection