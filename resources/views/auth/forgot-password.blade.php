@extends('layouts.app')

@section('title', 'Forgot Password - AQDesk')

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
                                    auth-forgot-icon"
                             aria-hidden="true">

                            <i class="bi bi-key"></i>

                        </div>


                        <div class="text-center mb-4">

                            <span class="section-kicker">
                                Account Recovery
                            </span>


                            <h1 class="auth-heading h3 mt-2 mb-2">
                                Forgot Password?
                            </h1>


                            <p class="auth-subtitle mb-0">

                                Enter your registered email address
                                and we will send you a password reset link.

                            </p>

                        </div>


                        {{-- =================================================
                             SUCCESS MESSAGE
                        ================================================== --}}

                        @if(session('status'))

                            <div class="alert
                                        alert-success
                                        auth-status-alert"
                                 role="alert">

                                <i class="bi bi-check-circle-fill"
                                   aria-hidden="true"></i>


                                <div>
                                    {{ session('status') }}
                                </div>

                            </div>

                        @endif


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
                             RESET REQUEST FORM
                        ================================================== --}}

                        <form method="POST"
                              action="{{ route('password.email') }}">

                            @csrf


                            <div class="mb-4">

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
                                       value="{{ old('email') }}"
                                       placeholder="Enter your email address"
                                       autocomplete="email"
                                       required
                                       autofocus>


                                @error('email')

                                    <div class="aq-form-error">

                                        <i class="bi bi-exclamation-circle me-1"
                                           aria-hidden="true"></i>

                                        {{ $message }}

                                    </div>

                                @enderror


                                <div class="form-text">

                                    <i class="bi bi-info-circle me-1"
                                       aria-hidden="true"></i>

                                    Use the email address associated
                                    with your AQDesk account.

                                </div>

                            </div>


                            {{-- =================================================
                                 SUBMIT
                            ================================================== --}}

                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           w-100
                                           py-2">

                                <i class="bi bi-send me-1"
                                   aria-hidden="true"></i>

                                Send Password Reset Link

                            </button>

                        </form>


                        {{-- =================================================
                             LOGIN LINK
                        ================================================== --}}

                        <div class="auth-divider">

                            <span>
                                Remembered your password?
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