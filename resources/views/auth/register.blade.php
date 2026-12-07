@extends('layouts.app')

@section('title', 'Create Account - AQDesk')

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

                        <div class="auth-page-icon
                                    auth-register-icon"
                             aria-hidden="true">

                            <i class="bi bi-person-plus"></i>

                        </div>


                        <div class="text-center mb-4">

                            <span class="section-kicker">
                                Join AQDesk
                            </span>


                            <h1 class="auth-heading h3 mt-2 mb-2">

                                Create your AQDesk account

                            </h1>


                            <p class="auth-subtitle mb-0">

                                Join the technology knowledge-sharing
                                community.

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
                             REGISTRATION FORM
                        ================================================== --}}

                        <form method="POST"
                              action="{{ route('register.store') }}">

                            @csrf


                            {{-- =================================================
                                 FULL NAME
                            ================================================== --}}

                            <div class="mb-3">

                                <label for="name"
                                       class="form-label">

                                    <i class="bi bi-person me-1"
                                       aria-hidden="true"></i>

                                    Full Name

                                    <span class="aq-required">*</span>

                                </label>


                                <input type="text"
                                       class="form-control
                                              @error('name') is-invalid @enderror"
                                       id="name"
                                       name="name"
                                       value="{{ old('name') }}"
                                       placeholder="Enter your full name"
                                       required
                                       autofocus
                                       autocomplete="name"
                                       maxlength="255">


                                @error('name')

                                    <div class="aq-form-error">

                                        <i class="bi bi-exclamation-circle me-1"
                                           aria-hidden="true"></i>

                                        {{ $message }}

                                    </div>

                                @enderror

                            </div>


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
                                       class="form-control
                                              @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="Enter your email address"
                                       required
                                       autocomplete="email"
                                       maxlength="255">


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

                            <div class="mb-3">

                                <label for="password"
                                       class="form-label">

                                    <i class="bi bi-lock me-1"
                                       aria-hidden="true"></i>

                                    Password

                                    <span class="aq-required">*</span>

                                </label>


                                <div class="aq-password-field">

                                    <input type="password"
                                           class="form-control
                                                  @error('password') is-invalid @enderror"
                                           id="password"
                                           name="password"
                                           required
                                           minlength="8"
                                           autocomplete="new-password"
                                           placeholder="Enter your password">


                                    <button type="button"
                                            class="aq-password-toggle"
                                            data-password-toggle="password"
                                            aria-label="Show password">

                                        Show

                                    </button>

                                </div>


                                <div class="aq-password-rules
                                            auth-password-rules">

                                    <i class="bi bi-shield-check me-1"
                                       aria-hidden="true"></i>

                                    Use at least 8 characters.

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
                                 CONFIRM PASSWORD
                            ================================================== --}}

                            <div class="mb-4">

                                <label for="password_confirmation"
                                       class="form-label">

                                    <i class="bi bi-key me-1"
                                       aria-hidden="true"></i>

                                    Confirm Password

                                    <span class="aq-required">*</span>

                                </label>


                                <div class="aq-password-field">

                                    <input type="password"
                                           class="form-control"
                                           id="password_confirmation"
                                           name="password_confirmation"
                                           required
                                           minlength="8"
                                           autocomplete="new-password"
                                           placeholder="Confirm your password">


                                    <button type="button"
                                            class="aq-password-toggle"
                                            data-password-toggle="password_confirmation"
                                            aria-label="Show password">

                                        Show

                                    </button>

                                </div>


                                @error('password_confirmation')

                                    <div class="aq-form-error">

                                        <i class="bi bi-exclamation-circle me-1"
                                           aria-hidden="true"></i>

                                        {{ $message }}

                                    </div>

                                @enderror

                            </div>


                            {{-- =================================================
                                 TERMS / PRIVACY NOTICE
                            ================================================== --}}

                            <div class="register-legal-notice
                                        register-legal-notice-modern
                                        mb-4">

                                <span class="register-legal-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-shield-check"></i>

                                </span>


                                <p class="small text-muted mb-0">

                                    By creating an account, you agree to the

                                    <a href="{{ route('terms') }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="fw-semibold">

                                        <i class="bi bi-file-text me-1"
                                           aria-hidden="true"></i>

                                        Terms & Conditions

                                    </a>

                                    and acknowledge the

                                    <a href="{{ route('privacy') }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="fw-semibold">

                                        <i class="bi bi-lock me-1"
                                           aria-hidden="true"></i>

                                        Privacy Policy

                                    </a>.

                                </p>

                            </div>


                            {{-- =================================================
                                 SUBMIT
                            ================================================== --}}

                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           w-100
                                           py-2">

                                <i class="bi bi-person-check me-1"
                                   aria-hidden="true"></i>

                                Create Account

                            </button>


                            {{-- =================================================
                                 SIGN IN
                            ================================================== --}}

                            <div class="auth-divider">

                                <span>
                                    Already a member?
                                </span>

                            </div>


                            <p class="text-center
                                      text-muted
                                      mb-0">

                                Already have an account?

                                <a href="{{ route('login') }}"
                                   class="fw-bold
                                          auth-create-account-link">

                                    <i class="bi bi-box-arrow-in-right me-1"
                                       aria-hidden="true"></i>

                                    Sign in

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