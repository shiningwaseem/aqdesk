@extends('layouts.app')

@section('title', 'Podcasts - AQDesk')

@section(
    'meta_description',
    'Explore educational podcasts and learning content published on AQDesk for students, educators, researchers and professionals.'
)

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
                    'label' => 'Podcasts'
                ]
            ]"
        />


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <x-page-header
            kicker="Educational Content"
            title="Podcasts"
            description="Explore educational discussions, technology insights and knowledge-sharing podcast content published through AQDesk."
        />


        {{-- =====================================================
             SEARCH
        ====================================================== --}}

        <div class="dashboard-card mb-4">

            <div class="d-flex
                        align-items-center
                        gap-2
                        mb-3">

                <span class="podcast-search-icon"
                      aria-hidden="true">

                    <i class="bi bi-search"></i>

                </span>

                <div>

                    <h2 class="h5 fw-bold mb-0">
                        Find Podcasts
                    </h2>

                    <small class="text-muted">
                        Search published AQDesk learning content.
                    </small>

                </div>

            </div>


            <form method="GET"
                  action="{{ route('podcasts.index') }}">

                <div class="row g-3">

                    <div class="col-md-10">

                        <label for="podcast-search"
                               class="form-label">

                            <i class="bi bi-mic me-1"
                               aria-hidden="true"></i>

                            Search Podcasts

                        </label>


                        <input type="search"
                               id="podcast-search"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Search podcasts...">

                    </div>


                    <div class="col-md-2 d-flex align-items-end">

                        <button type="submit"
                                class="btn
                                       btn-aq-primary
                                       w-100">

                            <i class="bi bi-search me-1"
                               aria-hidden="true"></i>

                            Search

                        </button>

                    </div>

                </div>


                {{-- Active Search --}}
                @if(request()->filled('search'))

                    <div class="d-flex
                                flex-wrap
                                justify-content-between
                                align-items-center
                                gap-2
                                mt-3
                                pt-3
                                border-top">

                        <div class="small text-muted">

                            <i class="bi bi-funnel-fill me-1"
                               aria-hidden="true"></i>

                            Search filter is currently applied.

                        </div>


                        <a href="{{ route('podcasts.index') }}"
                           class="btn
                                  btn-sm
                                  btn-aq-outline">

                            <i class="bi bi-x-circle me-1"
                               aria-hidden="true"></i>

                            Clear Search

                        </a>

                    </div>

                @endif

            </form>

        </div>


        {{-- =====================================================
             PODCAST CARDS
        ====================================================== --}}

        <div class="row g-4">

            @forelse($podcasts as $podcast)

                <div class="col-lg-4 col-md-6">

                    <article class="podcast-card
                                    podcast-list-card
                                    h-100">

                        {{-- Icon --}}
                        <div class="podcast-list-icon"
                             aria-hidden="true">

                            <i class="bi bi-mic-fill"></i>

                        </div>


                        {{-- Content Type --}}
                        <div class="podcast-list-type">

                            <i class="bi bi-headphones me-1"
                               aria-hidden="true"></i>

                            Educational Podcast

                        </div>


                        {{-- Title --}}
                        <h2 class="h5 fw-bold mt-3 mb-2">

                            <a href="{{ route(
                                    'podcasts.show',
                                    $podcast
                                ) }}"
                               class="question-title">

                                {{ $podcast->title }}

                            </a>

                        </h2>


                        {{-- Metadata --}}
                        <div class="podcast-list-meta">

                            @if($podcast->duration_minutes)

                                <span>

                                    <i class="bi bi-clock me-1"
                                       aria-hidden="true"></i>

                                    {{ $podcast->duration_minutes }}
                                    minutes

                                </span>

                            @endif


                            @if($podcast->published_at)

                                <span>

                                    <i class="bi bi-calendar3 me-1"
                                       aria-hidden="true"></i>

                                    {{ $podcast
                                        ->published_at
                                        ->format('d M Y')
                                    }}

                                </span>

                            @endif

                        </div>


                        {{-- Description --}}
                        <p class="text-muted
                                  podcast-list-description
                                  mt-3">

                            {{ \Illuminate\Support\Str::limit(
                                $podcast->description,
                                150
                            ) }}

                        </p>


                        {{-- Footer --}}
                        <div class="podcast-list-footer">

                            <span class="podcast-list-availability">

                                @if($podcast->audio_path)

                                    <i class="bi bi-volume-up me-1"
                                       aria-hidden="true"></i>

                                    Audio available

                                @elseif($podcast->external_url)

                                    <i class="bi bi-box-arrow-up-right me-1"
                                       aria-hidden="true"></i>

                                    External podcast

                                @else

                                    <i class="bi bi-file-text me-1"
                                       aria-hidden="true"></i>

                                    Learning content

                                @endif

                            </span>


                            <a href="{{ route(
                                    'podcasts.show',
                                    $podcast
                                ) }}"
                               class="btn
                                      btn-aq-outline
                                      btn-sm">

                                <i class="bi bi-play-circle me-1"
                                   aria-hidden="true"></i>

                                Listen / View

                            </a>

                        </div>

                    </article>

                </div>


            @empty

                <div class="col-12">

                    @if(request()->filled('search'))

                        <div class="dashboard-card
                                    text-center
                                    py-5">

                            <div class="podcast-empty-icon"
                                 aria-hidden="true">

                                <i class="bi bi-search"></i>

                            </div>


                            <h2 class="h5 fw-bold mb-2">
                                No Matching Podcasts
                            </h2>


                            <p class="text-muted mb-4">
                                We couldn't find any podcasts
                                matching your current search.
                            </p>


                            <a href="{{ route('podcasts.index') }}"
                               class="btn btn-aq-primary">

                                <i class="bi bi-x-circle me-1"
                                   aria-hidden="true"></i>

                                Clear Search

                            </a>

                        </div>


                    @else

                        <div class="dashboard-card
                                    text-center
                                    py-5">

                            <div class="podcast-empty-icon"
                                 aria-hidden="true">

                                <i class="bi bi-mic-mute"></i>

                            </div>


                            <h2 class="h5 fw-bold mb-2">
                                No Podcasts Available
                            </h2>


                            <p class="text-muted mb-4">
                                Educational podcasts and learning
                                content will appear here when
                                published.
                            </p>


                            <a href="{{ route('home') }}"
                               class="btn btn-aq-primary">

                                <i class="bi bi-house-door me-1"
                                   aria-hidden="true"></i>

                                Explore AQDesk

                            </a>

                        </div>

                    @endif

                </div>

            @endforelse

        </div>


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}

        @if($podcasts->hasPages())

            <div class="mt-4">

                {{ $podcasts->links() }}

            </div>

        @endif

    </div>

</section>

@endsection