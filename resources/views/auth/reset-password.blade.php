@extends('layouts.app')

@section('title', 'Reset Password - AQDesk')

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
                                    auth-reset-icon"
                             aria-hidden="true">

                            <i class="bi bi-shield-lock"></i>

                        </div>


                        <div class="text-center mb-4">

                            <span class="section-kicker">
                                Account Security
                            </span>


                            <h1 class="auth-heading h3 mt-2 mb-2">

                                Reset Password

                            </h1>


                            <p class="auth-subtitle mb-0">

                                Enter a new password for your
                                AQDesk account.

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
                             RESET FORM
                        ================================================== --}}

                        <form method="POST"
                              action="{{ route('password.update') }}">

                            @csrf


                            {{-- Reset Token --}}
                            <input type="hidden"
                                   name="token"
                                   value="{{ $token }}">


                            {{-- =================================================
                                 EMAIL ADDRESS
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
                                       name="email"
                                       id="email"
                                       class="form-control
                                              @error('email') is-invalid @enderror"
                                       value="{{ old(
                                           'email',
                                           $email
                                       ) }}"
                                       placeholder="Enter your email address"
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


                            {{-- =================================================
                                 NEW PASSWORD
                            ================================================== --}}

                            <div class="mb-3">

                                <label for="password"
                                       class="form-label">

                                    <i class="bi bi-key me-1"
                                       aria-hidden="true"></i>

                                    New Password

                                    <span class="aq-required">*</span>

                                </label>


                                <div class="aq-password-field">

                                    <input type="password"
                                           name="password"
                                           id="password"
                                           class="form-control
                                                  @error('password') is-invalid @enderror"
                                           placeholder="Enter your new password"
                                           autocomplete="new-password"
                                           minlength="8"
                                           required>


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

                                    Password must contain at least
                                    8 characters.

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

                                    <i class="bi bi-key-fill me-1"
                                       aria-hidden="true"></i>

                                    Confirm New Password

                                    <span class="aq-required">*</span>

                                </label>


                                <div class="aq-password-field">

                                    <input type="password"
                                           name="password_confirmation"
                                           id="password_confirmation"
                                           class="form-control
                                                  @error('password_confirmation') is-invalid @enderror"
                                           placeholder="Confirm your new password"
                                           autocomplete="new-password"
                                           minlength="8"
                                           required>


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
                                 SECURITY NOTICE
                            ================================================== --}}

                            <div class="auth-reset-security-note mb-4">

                                <span class="auth-reset-security-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-shield-check"></i>

                                </span>


                                <div>

                                    <strong>
                                        Choose a secure password
                                    </strong>


                                    <p class="small
                                              text-muted
                                              mb-0
                                              mt-1">

                                        Use a password that is difficult
                                        to guess and different from passwords
                                        you use on other services.

                                    </p>

                                </div>

                            </div>


                            {{-- =================================================
                                 RESET BUTTON
                            ================================================== --}}

                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           w-100
                                           py-2">

                                <i class="bi bi-shield-check me-1"
                                   aria-hidden="true"></i>

                                Reset Password

                            </button>

                        </form>


                        {{-- =================================================
                             LOGIN LINK
                        ================================================== --}}

                        <div class="auth-divider">

                            <span>
                                Back to your account
                            </span>

                        </div>


                        <div class="text-center">

                            <a href="{{ route('login') }}"
                               class="auth-back-login-link">

                                <i class="bi bi-arrow-left me-1"
                                   aria-hidden="true"></i>

                                Back to Login

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection