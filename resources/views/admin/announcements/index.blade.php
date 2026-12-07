@extends('layouts.app')

@section(
    'title',
    'Manage Announcements - AQDesk'
)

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

                    <i class="bi bi-megaphone
                              admin-title-icon"
                       aria-hidden="true"></i>

                    Manage Announcements

                </h1>


                <p class="dashboard-subtitle mb-0">

                    Create and publish AQDesk
                    community updates.

                </p>

            </div>


            <a href="{{ route(
                    'admin.announcements.create'
                ) }}"
               class="btn
                      btn-aq-primary
                      px-4">

                <i class="bi bi-plus-circle me-1"
                   aria-hidden="true"></i>

                Create Announcement

            </a>

        </div>


        {{-- =====================================================
             FILTERS
        ====================================================== --}}

        <div class="dashboard-card mb-4">

            <div class="d-flex
                        align-items-center
                        gap-2
                        mb-3">

                <span class="admin-section-icon"
                      aria-hidden="true">

                    <i class="bi bi-funnel"></i>

                </span>


                <div>

                    <h2 class="h5 fw-bold mb-0">
                        Find Announcements
                    </h2>


                    <p class="small text-muted mb-0">

                        Search announcements or filter
                        by publishing status.

                    </p>

                </div>

            </div>


            <form method="GET"
                  action="{{ route(
                      'admin.announcements.index'
                  ) }}">

                <div class="row g-3">

                    <div class="col-lg-7">

                        <label for="announcement-search"
                               class="form-label">

                            <i class="bi bi-search me-1"
                               aria-hidden="true"></i>

                            Search

                        </label>


                        <input type="search"
                               name="search"
                               id="announcement-search"
                               class="form-control"
                               value="{{ request(
                                   'search'
                               ) }}"
                               placeholder="Search announcements...">

                    </div>


                    <div class="col-lg-3">

                        <label for="announcement-status"
                               class="form-label">

                            <i class="bi bi-activity me-1"
                               aria-hidden="true"></i>

                            Status

                        </label>


                        <select name="status"
                                id="announcement-status"
                                class="form-select">

                            <option value="">
                                All Statuses
                            </option>


                            <option value="draft"
                                @selected(
                                    request('status')
                                    === 'draft'
                                )>

                                Draft

                            </option>


                            <option value="published"
                                @selected(
                                    request('status')
                                    === 'published'
                                )>

                                Published

                            </option>

                        </select>

                    </div>


                    <div class="col-lg-2
                                d-flex
                                align-items-end">

                        <button type="submit"
                                class="btn
                                       btn-aq-primary
                                       w-100">

                            <i class="bi bi-funnel me-1"
                               aria-hidden="true"></i>

                            Filter

                        </button>

                    </div>

                </div>

            </form>

        </div>


        {{-- =====================================================
             ANNOUNCEMENTS TABLE
        ====================================================== --}}

        <div class="dashboard-card">

            <div class="d-flex
                        align-items-center
                        gap-2
                        mb-3">

                <span class="admin-section-icon"
                      aria-hidden="true">

                    <i class="bi bi-megaphone-fill"></i>

                </span>


                <div>

                    <h2 class="h5 fw-bold mb-0">
                        Community Announcements
                    </h2>


                    <p class="small text-muted mb-0">

                        Manage draft and published
                        AQDesk community updates.

                    </p>

                </div>

            </div>


            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>

                                <i class="bi bi-megaphone me-1"
                                   aria-hidden="true"></i>

                                Announcement

                            </th>


                            <th>

                                <i class="bi bi-activity me-1"
                                   aria-hidden="true"></i>

                                Status

                            </th>


                            <th>

                                <i class="bi bi-person me-1"
                                   aria-hidden="true"></i>

                                Created By

                            </th>


                            <th>

                                <i class="bi bi-send-check me-1"
                                   aria-hidden="true"></i>

                                Published

                            </th>


                            <th>

                                <i class="bi bi-clock-history me-1"
                                   aria-hidden="true"></i>

                                Updated

                            </th>


                            <th class="text-end">

                                <i class="bi bi-gear me-1"
                                   aria-hidden="true"></i>

                                Action

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse(
                            $announcements
                            as $announcement
                        )

                            <tr>

                                {{-- Announcement --}}
                                <td>

                                    <div class="admin-announcement-title">

                                        <span class="admin-announcement-row-icon"
                                              aria-hidden="true">

                                            <i class="bi bi-megaphone"></i>

                                        </span>


                                        <div>

                                            <strong>
                                                {{ $announcement->title }}
                                            </strong>


                                            <div class="small
                                                        text-muted
                                                        mt-1">

                                                {{ \Illuminate\Support\Str::limit(
                                                    $announcement->body,
                                                    80
                                                ) }}

                                            </div>

                                        </div>

                                    </div>

                                </td>


                                {{-- Status --}}
                                <td>

                                    <span class="
                                        announcement-status
                                        announcement-status-{{ $announcement->status }}
                                    ">

                                        @if(
                                            $announcement->status
                                            === 'published'
                                        )

                                            <i class="bi bi-check-circle me-1"
                                               aria-hidden="true"></i>

                                        @else

                                            <i class="bi bi-pencil-square me-1"
                                               aria-hidden="true"></i>

                                        @endif


                                        {{ ucfirst(
                                            $announcement->status
                                        ) }}

                                    </span>

                                </td>


                                {{-- Created By --}}
                                <td>

                                    <span class="admin-announcement-creator">

                                        <i class="bi bi-person-circle"
                                           aria-hidden="true"></i>

                                        {{ $announcement
                                            ->creator
                                            ->name
                                        }}

                                    </span>

                                </td>


                                {{-- Published --}}
                                <td>

                                    @if(
                                        $announcement->published_at
                                    )

                                        <span class="admin-table-meta">

                                            <i class="bi bi-calendar-check"
                                               aria-hidden="true"></i>

                                            {{ $announcement
                                                ->published_at
                                                ->format(
                                                    'd M Y H:i'
                                                )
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


                                {{-- Updated --}}
                                <td>

                                    <span class="admin-table-meta">

                                        <i class="bi bi-clock-history"
                                           aria-hidden="true"></i>

                                        {{ $announcement
                                            ->updated_at
                                            ->format(
                                                'd M Y H:i'
                                            )
                                        }}

                                    </span>

                                </td>


                                {{-- Action --}}
                                <td class="text-end">

                                    <a href="{{ route(
                                            'admin.announcements.edit',
                                            $announcement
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

                                            <i class="bi bi-megaphone"></i>

                                        </span>


                                        <strong>
                                            No announcements found
                                        </strong>


                                        <p class="small
                                                  text-muted
                                                  mb-2">

                                            Create a community announcement
                                            or change your current filters.

                                        </p>


                                        <a href="{{ route(
                                                'admin.announcements.create'
                                            ) }}"
                                           class="btn
                                                  btn-aq-primary
                                                  btn-sm">

                                            <i class="bi bi-plus-circle me-1"
                                               aria-hidden="true"></i>

                                            Create Announcement

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}

        <div class="mt-4">

            {{ $announcements->links() }}

        </div>

    </div>

</section>

@endsection