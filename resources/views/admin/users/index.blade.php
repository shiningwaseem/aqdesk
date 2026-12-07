@extends('layouts.app')

@section('title', 'Manage Users - AQDesk')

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


                <h1 class="dashboard-title
                           h2
                           mt-3
                           mb-1">

                    <i class="bi bi-people
                              admin-title-icon"
                       aria-hidden="true"></i>

                    Manage Users

                </h1>


                <p class="dashboard-subtitle mb-0">

                    View, edit, activate and deactivate
                    AQDesk user accounts.

                </p>

            </div>

        </div>


        {{-- =====================================================
             VALIDATION
        ====================================================== --}}

        @if($errors->any())

            <div class="alert
                        alert-danger
                        admin-alert"
                 role="alert">

                <i class="bi bi-exclamation-triangle-fill"
                   aria-hidden="true"></i>


                <div>

                    @foreach($errors->all() as $error)

                        <div>
                            {{ $error }}
                        </div>

                    @endforeach

                </div>

            </div>

        @endif


        {{-- =====================================================
             SEARCH
        ====================================================== --}}

        <div class="dashboard-card mb-4">

            <form method="GET"
                  action="{{ route('admin.users.index') }}">

                <div class="row g-3">

                    <div class="col-md-10">

                        <label for="q"
                               class="form-label">

                            <i class="bi bi-search me-1"
                               aria-hidden="true"></i>

                            Search Users

                        </label>


                        <input type="search"
                               name="q"
                               id="q"
                               class="form-control"
                               value="{{ request('q') }}"
                               placeholder="Search by name or email">

                    </div>


                    <div class="col-md-2
                                d-flex
                                align-items-end">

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

            </form>

        </div>


        {{-- =====================================================
             USERS TABLE
        ====================================================== --}}

        <div class="dashboard-card">

            <div class="d-flex
                        align-items-center
                        gap-2
                        mb-3">

                <span class="admin-section-icon"
                      aria-hidden="true">

                    <i class="bi bi-people-fill"></i>

                </span>


                <div>

                    <h2 class="h5 fw-bold mb-0">
                        User Accounts
                    </h2>

                    <p class="small text-muted mb-0">
                        Manage registered AQDesk users.
                    </p>

                </div>

            </div>


            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>

                                <i class="bi bi-person me-1"
                                   aria-hidden="true"></i>

                                User

                            </th>

                            <th>

                                <i class="bi bi-person-badge me-1"
                                   aria-hidden="true"></i>

                                Role

                            </th>

                            <th>

                                <i class="bi bi-activity me-1"
                                   aria-hidden="true"></i>

                                Status

                            </th>

                            <th>

                                <i class="bi bi-calendar3 me-1"
                                   aria-hidden="true"></i>

                                Joined

                            </th>

                            <th class="text-end">

                                <i class="bi bi-gear me-1"
                                   aria-hidden="true"></i>

                                Actions

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($users as $user)

                            <tr>

                                {{-- User --}}
                                <td>

                                    <div class="admin-user-cell">

                                        <span class="admin-user-avatar"
                                              aria-hidden="true">

                                            {{ strtoupper(
                                                substr(
                                                    $user->name,
                                                    0,
                                                    1
                                                )
                                            ) }}

                                        </span>


                                        <div>

                                            <strong>
                                                {{ $user->name }}
                                            </strong>

                                            <div class="small
                                                        text-muted
                                                        admin-user-email">

                                                <i class="bi bi-envelope me-1"
                                                   aria-hidden="true"></i>

                                                {{ $user->email }}

                                            </div>

                                        </div>

                                    </div>

                                </td>


                                {{-- Role --}}
                                <td>

                                    <span class="admin-role-display">

                                        <i class="bi bi-person-badge"
                                           aria-hidden="true"></i>

                                        {{ $user->role->name ?? 'Unknown' }}

                                    </span>

                                </td>


                                {{-- Status --}}
                                <td>

                                    @if($user->is_active)

                                        <span class="application-status
                                                     status-accepted">

                                            <i class="bi bi-check-circle me-1"
                                               aria-hidden="true"></i>

                                            Active

                                        </span>

                                    @else

                                        <span class="application-status
                                                     status-rejected">

                                            <i class="bi bi-slash-circle me-1"
                                               aria-hidden="true"></i>

                                            Inactive

                                        </span>

                                    @endif

                                </td>


                                {{-- Joined --}}
                                <td>

                                    <span class="admin-table-meta">

                                        <i class="bi bi-calendar-check"
                                           aria-hidden="true"></i>

                                        {{ $user
                                            ->created_at
                                            ->format('d M Y')
                                        }}

                                    </span>

                                </td>


                                {{-- Actions --}}
                                <td class="text-end">

                                    <div class="d-inline-flex
                                                flex-wrap
                                                justify-content-end
                                                gap-2">

                                        <a href="{{ route(
                                                'admin.users.edit',
                                                $user
                                            ) }}"
                                           class="btn
                                                  btn-aq-outline
                                                  btn-sm">

                                            <i class="bi bi-pencil-square me-1"
                                               aria-hidden="true"></i>

                                            Edit

                                        </a>


                                        @if(auth()->id() !== $user->id)

                                            <form method="POST"
                                                  action="{{ route(
                                                      'admin.users.status',
                                                      $user
                                                  ) }}">

                                                @csrf
                                                @method('PATCH')


                                                @if($user->is_active)

                                                    <button type="submit"
                                                            class="btn
                                                                   btn-outline-danger
                                                                   btn-sm">

                                                        <i class="bi bi-person-x me-1"
                                                           aria-hidden="true"></i>

                                                        Deactivate

                                                    </button>

                                                @else

                                                    <button type="submit"
                                                            class="btn
                                                                   btn-outline-success
                                                                   btn-sm">

                                                        <i class="bi bi-person-check me-1"
                                                           aria-hidden="true"></i>

                                                        Activate

                                                    </button>

                                                @endif

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>


                        @empty

                            <tr>

                                <td colspan="5"
                                    class="py-5">

                                    <div class="admin-table-empty">

                                        <span class="admin-table-empty-icon"
                                              aria-hidden="true">

                                            <i class="bi bi-people"></i>

                                        </span>


                                        <strong>
                                            No users found
                                        </strong>


                                        <p class="text-muted
                                                  small
                                                  mb-0">

                                            Try changing your search
                                            criteria.

                                        </p>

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

            {{ $users->links() }}

        </div>

    </div>

</section>

@endsection