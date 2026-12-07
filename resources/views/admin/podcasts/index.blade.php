@extends('layouts.app')

@section('title', 'Manage Podcasts - AQDesk')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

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

                    Manage Podcasts

                </h1>


                <p class="dashboard-subtitle mb-0">

                    Manage educational podcast
                    content published on AQDesk.

                </p>

            </div>


            <a href="{{ route(
                    'admin.podcasts.create'
                ) }}"
               class="btn btn-aq-primary px-4">

                <i class="bi bi-plus-circle me-1"
                   aria-hidden="true"></i>

                Create Podcast

            </a>

        </div>


        {{-- =====================================================
             PODCAST TABLE
        ====================================================== --}}

        <div class="dashboard-card">

            <div class="d-flex
                        align-items-center
                        gap-2
                        mb-3">

                <span class="admin-section-icon"
                      aria-hidden="true">

                    <i class="bi bi-mic-fill"></i>

                </span>


                <div>

                    <h2 class="h5 fw-bold mb-0">
                        Podcast Library
                    </h2>


                    <p class="small text-muted mb-0">

                        Review audio sources, duration
                        and publishing status.

                    </p>

                </div>

            </div>


            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>

                                <i class="bi bi-mic me-1"
                                   aria-hidden="true"></i>

                                Podcast

                            </th>


                            <th>

                                <i class="bi bi-broadcast me-1"
                                   aria-hidden="true"></i>

                                Source

                            </th>


                            <th>

                                <i class="bi bi-clock me-1"
                                   aria-hidden="true"></i>

                                Duration

                            </th>


                            <th>

                                <i class="bi bi-activity me-1"
                                   aria-hidden="true"></i>

                                Status

                            </th>


                            <th>

                                <i class="bi bi-calendar-check me-1"
                                   aria-hidden="true"></i>

                                Published

                            </th>


                            <th class="text-end">

                                <i class="bi bi-gear me-1"
                                   aria-hidden="true"></i>

                                Action

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($podcasts as $podcast)

                            <tr>

                                {{-- Podcast --}}
                                <td>

                                    <div class="admin-podcast-title">

                                        <span class="admin-podcast-row-icon"
                                              aria-hidden="true">

                                            <i class="bi bi-mic"></i>

                                        </span>


                                        <strong>
                                            {{ $podcast->title }}
                                        </strong>

                                    </div>

                                </td>


                                {{-- Source --}}
                                <td>

                                    @if($podcast->audio_path)

                                        <span class="admin-podcast-source">

                                            <i class="bi bi-file-earmark-music"
                                               aria-hidden="true"></i>

                                            Uploaded Audio

                                        </span>

                                    @elseif($podcast->external_url)

                                        <span class="admin-podcast-source">

                                            <i class="bi bi-link-45deg"
                                               aria-hidden="true"></i>

                                            External URL

                                        </span>

                                    @else

                                        <span class="admin-table-meta">

                                            <i class="bi bi-dash-circle"
                                               aria-hidden="true"></i>

                                            Not provided

                                        </span>

                                    @endif

                                </td>


                                {{-- Duration --}}
                                <td>

                                    @if($podcast->duration_minutes)

                                        <span class="admin-table-meta">

                                            <i class="bi bi-clock"
                                               aria-hidden="true"></i>

                                            {{ $podcast->duration_minutes }}
                                            min

                                        </span>

                                    @else

                                        <span class="admin-table-meta">

                                            <i class="bi bi-dash-circle"
                                               aria-hidden="true"></i>

                                            Not specified

                                        </span>

                                    @endif

                                </td>


                                {{-- Status --}}
                                <td>

                                    <span class="
                                        podcast-status
                                        podcast-status-{{ $podcast->status }}
                                    ">

                                        @if($podcast->status === 'published')

                                            <i class="bi bi-check-circle me-1"
                                               aria-hidden="true"></i>

                                        @else

                                            <i class="bi bi-pencil-square me-1"
                                               aria-hidden="true"></i>

                                        @endif

                                        {{ ucfirst(
                                            $podcast->status
                                        ) }}

                                    </span>

                                </td>


                                {{-- Published --}}
                                <td>

                                    @if($podcast->published_at)

                                        <span class="admin-table-meta">

                                            <i class="bi bi-calendar-check"
                                               aria-hidden="true"></i>

                                            {{ $podcast
                                                ->published_at
                                                ->format('d M Y')
                                            }}

                                        </span>

                                    @else

                                        <span class="admin-table-meta">

                                            <i class="bi bi-calendar-x"
                                               aria-hidden="true"></i>

                                            Not published

                                        </span>

                                    @endif

                                </td>


                                {{-- Action --}}
                                <td class="text-end">

                                    <a href="{{ route(
                                            'admin.podcasts.edit',
                                            $podcast
                                        ) }}"
                                       class="btn
                                              btn-aq-outline
                                              btn-sm">

                                        <i class="bi bi-pencil-square me-1"
                                           aria-hidden="true"></i>

                                        Edit

                                    </a>

                                </td>

                            </tr>


                        @empty

                            <tr>

                                <td colspan="6"
                                    class="py-5">

                                    <div class="admin-table-empty">

                                        <span class="admin-table-empty-icon"
                                              aria-hidden="true">

                                            <i class="bi bi-mic"></i>

                                        </span>


                                        <strong>
                                            No podcasts created yet
                                        </strong>


                                        <p class="small
                                                  text-muted
                                                  mb-2">

                                            Create your first educational
                                            podcast for AQDesk.

                                        </p>


                                        <a href="{{ route(
                                                'admin.podcasts.create'
                                            ) }}"
                                           class="btn
                                                  btn-aq-primary
                                                  btn-sm">

                                            <i class="bi bi-plus-circle me-1"
                                               aria-hidden="true"></i>

                                            Create Podcast

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Pagination --}}
        <div class="mt-4">

            {{ $podcasts->links() }}

        </div>

    </div>

</section>

@endsection