@extends('layouts.app')

@section('title', 'Edit User - AQDesk')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-8">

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


                        <h1 class="dashboard-title
                                   h2
                                   mt-3
                                   mb-1">

                            <i class="bi bi-person-gear
                                      admin-title-icon"
                               aria-hidden="true"></i>

                            Edit User

                        </h1>


                        <p class="dashboard-subtitle mb-0">

                            <i class="bi bi-envelope me-1"
                               aria-hidden="true"></i>

                            {{ $user->email }}

                        </p>

                    </div>


                    <a href="{{ route(
                            'admin.users.index'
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
                     USER SUMMARY
                ================================================== --}}

                <div class="admin-edit-user-summary mb-4">

                    <span class="admin-edit-user-avatar"
                          aria-hidden="true">

                        {{ strtoupper(
                            substr(
                                $user->name,
                                0,
                                1
                            )
                        ) }}

                    </span>


                    <div class="flex-grow-1">

                        <strong>
                            {{ $user->name }}
                        </strong>


                        <div class="small text-muted">

                            {{ $user->email }}

                        </div>

                    </div>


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

                </div>


                {{-- =================================================
                     EDIT FORM
                ================================================== --}}

                <div class="dashboard-card">

                    <div class="admin-form-heading mb-4">

                        <span class="admin-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-person-lines-fill"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Account Information
                            </h2>


                            <p class="small text-muted mb-0">

                                Update the user's account details
                                and assigned role.

                            </p>

                        </div>

                    </div>


                    <form method="POST"
                          action="{{ route(
                              'admin.users.update',
                              $user
                          ) }}">

                        @csrf
                        @method('PUT')


                        {{-- Full Name --}}
                        <div class="mb-3">

                            <label for="name"
                                   class="form-label">

                                <i class="bi bi-person me-1"
                                   aria-hidden="true"></i>

                                Full Name

                            </label>


                            <input type="text"
                                   class="form-control
                                          @error('name') is-invalid @enderror"
                                   id="name"
                                   name="name"
                                   value="{{ old(
                                       'name',
                                       $user->name
                                   ) }}"
                                   autocomplete="name"
                                   required>


                            @error('name')

                                <div class="aq-form-error">

                                    <i class="bi bi-exclamation-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>


                        {{-- Email --}}
                        <div class="mb-3">

                            <label for="email"
                                   class="form-label">

                                <i class="bi bi-envelope me-1"
                                   aria-hidden="true"></i>

                                Email Address

                            </label>


                            <input type="email"
                                   class="form-control
                                          @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old(
                                       'email',
                                       $user->email
                                   ) }}"
                                   autocomplete="email"
                                   required>


                            @error('email')

                                <div class="aq-form-error">

                                    <i class="bi bi-exclamation-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>


                        {{-- Role --}}
                        <div class="mb-4">

                            <label for="role_id"
                                   class="form-label">

                                <i class="bi bi-person-badge me-1"
                                   aria-hidden="true"></i>

                                Role

                            </label>


                            <select class="form-select
                                           @error('role_id') is-invalid @enderror"
                                    id="role_id"
                                    name="role_id"
                                    required
                                    @disabled(
                                        auth()->id() === $user->id
                                    )>

                                @foreach($roles as $role)

                                    <option value="{{ $role->id }}"
                                        @selected(
                                            old(
                                                'role_id',
                                                $user->role_id
                                            )
                                            == $role->id
                                        )>

                                        {{ $role->name }}

                                    </option>

                                @endforeach

                            </select>


                            @error('role_id')

                                <div class="aq-form-error">

                                    <i class="bi bi-exclamation-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $message }}

                                </div>

                            @enderror


                            @if(auth()->id() === $user->id)

                                <input type="hidden"
                                       name="role_id"
                                       value="{{ $user->role_id }}">


                                <div class="admin-role-lock-note mt-2">

                                    <i class="bi bi-shield-lock"
                                       aria-hidden="true"></i>

                                    <span>
                                        You cannot change your own role.
                                    </span>

                                </div>

                            @endif

                        </div>


                        {{-- Actions --}}
                        <div class="d-flex
                                    flex-wrap
                                    gap-2">

                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           px-4">

                                <i class="bi bi-check2-circle me-1"
                                   aria-hidden="true"></i>

                                Save Changes

                            </button>


                            <a href="{{ route(
                                    'admin.users.index'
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