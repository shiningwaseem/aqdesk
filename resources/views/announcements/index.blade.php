@extends('layouts.app')

@section('title', 'Announcements - AQDesk')

@section(
    'meta_description',
    'Read the latest AQDesk announcements, platform updates and community news.'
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
                    'label' => 'Announcements'
                ]
            ]"
        />


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <x-page-header
            kicker="Community Updates"
            title="AQDesk Announcements"
            description="Keep up with the latest AQDesk community news, educational activities and platform updates."
        />


        {{-- =====================================================
             SEARCH
        ====================================================== --}}

        <div class="dashboard-card mb-4">

            <div class="d-flex
                        align-items-center
                        gap-2
                        mb-3">

                <span class="announcement-search-icon"
                      aria-hidden="true">

                    <i class="bi bi-megaphone"></i>

                </span>

                <div>

                    <h2 class="h5 fw-bold mb-0">
                        Search Announcements
                    </h2>

                    <small class="text-muted">
                        Find platform updates and community news.
                    </small>

                </div>

            </div>


            <form method="GET"
                  action="{{ route('announcements.index') }}">

                <div class="row g-3">

                    <div class="col-md-10">

                        <label for="announcement-search"
                               class="form-label">

                            <i class="bi bi-search me-1"
                               aria-hidden="true"></i>

                            Search

                        </label>


                        <input type="search"
                               id="announcement-search"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Search announcements...">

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


                        <a href="{{ route('announcements.index') }}"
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
             ANNOUNCEMENT CARDS
        ====================================================== --}}

        <div class="row g-4">

            @forelse($announcements as $announcement)

                <div class="col-lg-6">

                    <article class="announcement-card
                                    announcement-list-card
                                    h-100">

                        {{-- Header --}}
                        <div class="d-flex
                                    justify-content-between
                                    align-items-start
                                    flex-wrap
                                    gap-3
                                    mb-3">

                            <span class="
                                announcement-status
                                announcement-status-published
                            ">

                                <i class="bi bi-check-circle me-1"
                                   aria-hidden="true"></i>

                                Published

                            </span>


                            <span class="announcement-list-date">

                                <i class="bi bi-calendar3 me-1"
                                   aria-hidden="true"></i>

                                {{ $announcement
                                    ->published_at
                                    ->format('d M Y')
                                }}

                            </span>

                        </div>


                        {{-- Main Content --}}
                        <div class="announcement-list-main">

                            <div class="announcement-list-icon"
                                 aria-hidden="true">

                                <i class="bi bi-megaphone-fill"></i>

                            </div>


                            <div class="flex-grow-1">

                                <h2 class="h4 fw-bold mb-3">

                                    <a href="{{ route(
                                            'announcements.show',
                                            $announcement
                                        ) }}"
                                       class="question-title">

                                        {{ $announcement->title }}

                                    </a>

                                </h2>


                                <p class="text-muted
                                          announcement-list-description
                                          mb-0">

                                    {{ \Illuminate\Support\Str::limit(
                                        $announcement->body,
                                        220
                                    ) }}

                                </p>

                            </div>

                        </div>


                        {{-- Footer --}}
                        <div class="announcement-list-footer">

                            <span class="announcement-list-label">

                                <i class="bi bi-info-circle me-1"
                                   aria-hidden="true"></i>

                                Community Update

                            </span>


                            <a href="{{ route(
                                    'announcements.show',
                                    $announcement
                                ) }}"
                               class="btn
                                      btn-aq-outline
                                      btn-sm">

                                <i class="bi bi-book me-1"
                                   aria-hidden="true"></i>

                                Read Announcement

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

                            <div class="announcement-empty-icon"
                                 aria-hidden="true">

                                <i class="bi bi-search"></i>

                            </div>


                            <h2 class="h5 fw-bold mb-2">
                                No Matching Announcements
                            </h2>


                            <p class="text-muted mb-4">

                                We couldn't find any announcements
                                matching your current search.

                            </p>


                            <a href="{{ route('announcements.index') }}"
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

                            <div class="announcement-empty-icon"
                                 aria-hidden="true">

                                <i class="bi bi-megaphone"></i>

                            </div>


                            <h2 class="h5 fw-bold mb-2">
                                No Announcements Yet
                            </h2>


                            <p class="text-muted mb-4">

                                There are currently no published
                                AQDesk announcements. Community
                                updates will appear here when available.

                            </p>


                            <a href="{{ route('home') }}"
                               class="btn btn-aq-primary">

                                <i class="bi bi-house-door me-1"
                                   aria-hidden="true"></i>

                                Return Home

                            </a>

                        </div>

                    @endif

                </div>

            @endforelse

        </div>


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}

        @if($announcements->hasPages())

            <div class="mt-4">

                {{ $announcements->links() }}

            </div>

        @endif

    </div>

</section>

@endsection