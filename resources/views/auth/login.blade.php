@extends('layouts.app')

@section('title', 'Login - AQDesk')

@section('content')

<section class="auth-wrapper">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-6 col-xl-5">

                <div class="auth-card">

                    <div class="auth-content">

                        {{-- =================================================
                             HEADER
                        ================================================== --}}

                        <div class="auth-page-icon"
                             aria-hidden="true">

                            <i class="bi bi-box-arrow-in-right"></i>

                        </div>


                        <div class="text-center mb-4">

                            <span class="section-kicker">
                                Member Access
                            </span>


                            <h1 class="auth-heading h3 mt-2 mb-2">
                                Welcome back
                            </h1>


                            <p class="auth-subtitle mb-0">
                                Sign in to continue to AQDesk.
                            </p>

                        </div>


                        {{-- =================================================
                             VALIDATION ERRORS
                        ================================================== --}}

                        @if($errors->any())

                            <div class="alert
                                        alert-danger
                                        auth-error-alert"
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


                        {{-- =================================================
                             LOGIN FORM
                        ================================================== --}}

                        <form method="POST"
                              action="{{ route('login.store') }}">

                            @csrf


                            {{-- =================================================
                                 EMAIL
                            ================================================== --}}

                            <div class="mb-3">

                                <label for="email"
                                       class="form-label">

                                    <i class="bi bi-envelope me-1"
                                       aria-hidden="true"></i>

                                    Email Address

                                    <span class="aq-required">*</span>

                                </label>


                                <input type="email"
                                       id="email"
                                       name="email"
                                       class="form-control
                                              @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}"
                                       placeholder="Enter your email address"
                                       required
                                       autofocus
                                       autocomplete="email">


                                @error('email')

                                    <div class="aq-form-error">

                                        <i class="bi bi-exclamation-circle me-1"
                                           aria-hidden="true"></i>

                                        {{ $message }}

                                    </div>

                                @enderror

                            </div>


                            {{-- =================================================
                                 PASSWORD
                            ================================================== --}}

                            <div class="mb-2">

                                <label for="password"
                                       class="form-label">

                                    <i class="bi bi-lock me-1"
                                       aria-hidden="true"></i>

                                    Password

                                    <span class="aq-required">*</span>

                                </label>


                                <div class="aq-password-field">

                                    <input type="password"
                                           id="password"
                                           name="password"
                                           class="form-control
                                                  @error('password') is-invalid @enderror"
                                           placeholder="Enter your password"
                                           required
                                           autocomplete="current-password">


                                    <button type="button"
                                            class="aq-password-toggle"
                                            data-password-toggle="password"
                                            aria-label="Show password">

                                        Show

                                    </button>

                                </div>


                                @error('password')

                                    <div class="aq-form-error">

                                        <i class="bi bi-exclamation-circle me-1"
                                           aria-hidden="true"></i>

                                        {{ $message }}

                                    </div>

                                @enderror

                            </div>


                            {{-- =================================================
                                 FORGOT PASSWORD
                            ================================================== --}}

                            <div class="text-end mb-3">

                                <a href="{{ route('password.request') }}"
                                   class="auth-forgot-link">

                                    <i class="bi bi-key me-1"
                                       aria-hidden="true"></i>

                                    Forgot Password?

                                </a>

                            </div>


                            {{-- =================================================
                                 REMEMBER ME
                            ================================================== --}}

                            <div class="form-check
                                        auth-remember-check
                                        mb-4">

                                <input class="form-check-input"
                                       type="checkbox"
                                       id="remember"
                                       name="remember"
                                       @checked(old('remember'))>


                                <label class="form-check-label"
                                       for="remember">

                                    <i class="bi bi-shield-check me-1"
                                       aria-hidden="true"></i>

                                    Remember me

                                </label>

                            </div>


                            {{-- =================================================
                                 SIGN IN
                            ================================================== --}}

                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           w-100
                                           py-2">

                                <i class="bi bi-box-arrow-in-right me-1"
                                   aria-hidden="true"></i>

                                Sign In

                            </button>


                            {{-- =================================================
                                 CREATE ACCOUNT
                            ================================================== --}}

                            <div class="auth-divider">

                                <span>
                                    New to AQDesk?
                                </span>

                            </div>


                            <p class="text-center
                                      text-muted
                                      mb-0">

                                Don't have an account?

                                <a href="{{ route('register') }}"
                                   class="fw-bold
                                          auth-create-account-link">

                                    <i class="bi bi-person-plus me-1"
                                       aria-hidden="true"></i>

                                    Create one

                                </a>

                            </p>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection