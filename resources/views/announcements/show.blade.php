@extends('layouts.app')

@section(
    'title',
    $announcement->title . ' - AQDesk'
)

@section(
    'meta_description',
    \Illuminate\Support\Str::limit(
        \Illuminate\Support\Str::squish(
            strip_tags($announcement->body)
        ),
        155,
        ''
    )
)

@section(
    'canonical',
    route('announcements.show', $announcement)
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
                    'label' => 'Announcements',
                    'url' => route('announcements.index')
                ],
                [
                    'label' => $announcement->title
                ]
            ]"
        />


        <div class="row justify-content-center">

            <div class="col-xl-9">

                {{-- =================================================
                     ANNOUNCEMENT
                ================================================== --}}

                <article class="dashboard-card
                                announcement-detail-card">

                    {{-- Header --}}
                    <div class="announcement-detail-header">

                        <div class="announcement-detail-icon"
                             aria-hidden="true">

                            <i class="bi bi-megaphone-fill"></i>

                        </div>


                        <div class="flex-grow-1">

                            {{-- Status --}}
                            <span class="
                                announcement-status
                                announcement-status-published
                            ">

                                <i class="bi bi-check-circle me-1"
                                   aria-hidden="true"></i>

                                Published

                            </span>


                            {{-- Title --}}
                            <h1 class="display-6
                                       fw-bold
                                       mt-3
                                       mb-3">

                                {{ $announcement->title }}

                            </h1>


                            {{-- Metadata --}}
                            <div class="announcement-detail-meta">

                                <span>

                                    <i class="bi bi-calendar3"
                                       aria-hidden="true"></i>

                                    Published

                                    {{ $announcement
                                        ->published_at
                                        ->format('d M Y H:i')
                                    }}

                                </span>


                                @if($announcement->creator)

                                    <span>

                                        <i class="bi bi-person-circle"
                                           aria-hidden="true"></i>

                                        By

                                        <strong>

                                            {{ $announcement
                                                ->creator
                                                ->name
                                            }}

                                        </strong>

                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>


                    <hr class="my-4">


                    {{-- =================================================
                         CONTENT HEADING
                    ================================================== --}}

                    <div class="announcement-content-heading">

                        <span class="announcement-content-icon"
                              aria-hidden="true">

                            <i class="bi bi-card-text"></i>

                        </span>


                        <div>

                            <span class="section-kicker">
                                Community Update
                            </span>

                            <h2 class="h5 fw-bold mb-0">
                                Announcement Details
                            </h2>

                        </div>

                    </div>


                    {{-- =================================================
                         CONTENT
                    ================================================== --}}

                    <div class="
                        announcement-content
                        announcement-detail-content
                        mt-4
                    ">

                        {!! nl2br(
                            e($announcement->body)
                        ) !!}

                    </div>


                    {{-- =================================================
                         FOOTER ACTION
                    ================================================== --}}

                    <div class="announcement-detail-footer">

                        <a href="{{ route(
                                'announcements.index'
                            ) }}"
                           class="btn btn-aq-outline">

                            <i class="bi bi-arrow-left me-1"
                               aria-hidden="true"></i>

                            Back to Announcements

                        </a>

                    </div>

                </article>

            </div>

        </div>

    </div>

</section>

@endsection