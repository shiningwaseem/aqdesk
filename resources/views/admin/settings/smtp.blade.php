@extends('layouts.app')

@section('title', 'SMTP Settings - AQDesk')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-9">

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

                            <i class="bi bi-envelope-gear
                                      admin-title-icon"
                               aria-hidden="true"></i>

                            SMTP Settings

                        </h1>


                        <p class="dashboard-subtitle mb-0">

                            Configure outgoing AQDesk email
                            delivery including password reset emails.

                        </p>

                    </div>

                </div>


                {{-- =================================================
                     SUCCESS
                ================================================== --}}

                @if(session('success'))

                    <div class="alert
                                alert-success
                                admin-alert"
                         role="status">

                        <i class="bi bi-check-circle-fill"
                           aria-hidden="true"></i>

                        <div>
                            {{ session('success') }}
                        </div>

                    </div>

                @endif


                {{-- =================================================
                     ERRORS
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
                                Please check the following:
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
                     SMTP CONFIGURATION
                ================================================== --}}

                <div class="dashboard-card mb-4">

                    <div class="admin-form-heading mb-4">

                        <span class="admin-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-envelope-at"></i>

                        </span>

                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Mail Server Configuration
                            </h2>

                            <p class="small text-muted mb-0">

                                Configure the SMTP account AQDesk
                                should use for outgoing mail.

                            </p>

                        </div>

                    </div>


                    <form method="POST"
                          action="{{ route(
                              'admin.settings.smtp.update'
                          ) }}">

                        @csrf
                        @method('PUT')


                        {{-- Enable --}}
                        <div class="smtp-enable-card mb-4">

                            <div>

                                <strong>

                                    <i class="bi bi-power me-1"
                                       aria-hidden="true"></i>

                                    Enable Admin SMTP

                                </strong>

                                <div class="small text-muted mt-1">

                                    When enabled, these settings
                                    override the default .env mail configuration.

                                </div>

                            </div>


                            <div class="form-check form-switch">

                                <input type="hidden"
                                       name="enabled"
                                       value="0">

                                <input class="form-check-input"
                                       type="checkbox"
                                       role="switch"
                                       id="enabled"
                                       name="enabled"
                                       value="1"
                                       @checked(
                                           old(
                                               'enabled',
                                               $setting?->enabled ?? false
                                           )
                                       )>

                            </div>

                        </div>


                        <div class="row">

                            {{-- Host --}}
                            <div class="col-md-8 mb-3">

                                <label for="host"
                                       class="form-label">

                                    <i class="bi bi-server me-1"
                                       aria-hidden="true"></i>

                                    SMTP Host

                                </label>


                                <input type="text"
                                       name="host"
                                       id="host"
                                       class="form-control
                                              @error('host') is-invalid @enderror"
                                       value="{{ old(
                                           'host',
                                           $setting?->host
                                       ) }}"
                                       placeholder="smtp.example.com">

                            </div>


                            {{-- Port --}}
                            <div class="col-md-4 mb-3">

                                <label for="port"
                                       class="form-label">

                                    <i class="bi bi-hdd-network me-1"
                                       aria-hidden="true"></i>

                                    Port

                                </label>


                                <input type="number"
                                       name="port"
                                       id="port"
                                       class="form-control
                                              @error('port') is-invalid @enderror"
                                       min="1"
                                       max="65535"
                                       value="{{ old(
                                           'port',
                                           $setting?->port ?? 587
                                       ) }}">

                            </div>

                        </div>


                        <div class="row">

                            {{-- Encryption --}}
                            <div class="col-md-4 mb-3">

                                <label for="encryption"
                                       class="form-label">

                                    <i class="bi bi-lock me-1"
                                       aria-hidden="true"></i>

                                    Encryption

                                </label>


                                <select name="encryption"
                                        id="encryption"
                                        class="form-select
                                               @error('encryption') is-invalid @enderror">

                                    <option value="tls"
                                        @selected(
                                            old(
                                                'encryption',
                                                $setting?->encryption ?? 'tls'
                                            ) === 'tls'
                                        )>

                                        TLS / STARTTLS

                                    </option>


                                    <option value="ssl"
                                        @selected(
                                            old(
                                                'encryption',
                                                $setting?->encryption
                                            ) === 'ssl'
                                        )>

                                        SSL / SMTPS

                                    </option>


                                    <option value="none"
                                        @selected(
                                            old(
                                                'encryption',
                                                $setting?->encryption
                                            ) === 'none'
                                        )>

                                        None

                                    </option>

                                </select>

                            </div>


                            {{-- Username --}}
                            <div class="col-md-8 mb-3">

                                <label for="username"
                                       class="form-label">

                                    <i class="bi bi-person me-1"
                                       aria-hidden="true"></i>

                                    SMTP Username

                                </label>


                                <input type="text"
                                       name="username"
                                       id="username"
                                       class="form-control
                                              @error('username') is-invalid @enderror"
                                       value="{{ old(
                                           'username',
                                           $setting?->username
                                       ) }}"
                                       autocomplete="off"
                                       placeholder="mail@example.com">

                            </div>

                        </div>


                        {{-- Password --}}
                        <div class="mb-3">

                            <label for="password"
                                   class="form-label">

                                <i class="bi bi-key me-1"
                                   aria-hidden="true"></i>

                                SMTP Password

                            </label>


                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control
                                          @error('password') is-invalid @enderror"
                                   autocomplete="new-password"
                                   placeholder="{{
                                       $hasPassword
                                           ? 'Leave blank to keep saved password'
                                           : 'Enter SMTP password'
                                   }}">


                            <div class="form-text">

                                @if($hasPassword)

                                    <i class="bi bi-shield-check me-1"
                                       aria-hidden="true"></i>

                                    An encrypted SMTP password
                                    is already stored.

                                @else

                                    <i class="bi bi-info-circle me-1"
                                       aria-hidden="true"></i>

                                    Enter the password supplied
                                    by your mail provider.

                                @endif

                            </div>

                        </div>


                        <hr class="my-4">


                        <div class="row">

                            {{-- From Email --}}
                            <div class="col-md-6 mb-3">

                                <label for="from_address"
                                       class="form-label">

                                    <i class="bi bi-envelope me-1"
                                       aria-hidden="true"></i>

                                    From Email

                                </label>


                                <input type="email"
                                       name="from_address"
                                       id="from_address"
                                       class="form-control
                                              @error('from_address') is-invalid @enderror"
                                       value="{{ old(
                                           'from_address',
                                           $setting?->from_address
                                       ) }}"
                                       placeholder="noreply@aqdesk.site">

                            </div>


                            {{-- From Name --}}
                            <div class="col-md-6 mb-3">

                                <label for="from_name"
                                       class="form-label">

                                    <i class="bi bi-person-badge me-1"
                                       aria-hidden="true"></i>

                                    From Name

                                </label>


                                <input type="text"
                                       name="from_name"
                                       id="from_name"
                                       class="form-control
                                              @error('from_name') is-invalid @enderror"
                                       value="{{ old(
                                           'from_name',
                                           $setting?->from_name ?? 'AQDesk'
                                       ) }}"
                                       placeholder="AQDesk">

                            </div>

                        </div>


                        <div class="d-flex
                                    flex-wrap
                                    gap-2
                                    mt-2">

                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           px-4">

                                <i class="bi bi-floppy me-1"
                                   aria-hidden="true"></i>

                                Save SMTP Settings

                            </button>

                        </div>

                    </form>

                </div>


                {{-- =================================================
                     TEST EMAIL
                ================================================== --}}

                <div class="dashboard-card">

                    <div class="admin-form-heading mb-4">

                        <span class="admin-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-send-check"></i>

                        </span>

                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Send Test Email
                            </h2>

                            <p class="small text-muted mb-0">

                                Verify that the saved SMTP
                                configuration can deliver email.

                            </p>

                        </div>

                    </div>


                    <form method="POST"
                          action="{{ route(
                              'admin.settings.smtp.test'
                          ) }}">

                        @csrf


                        <div class="row g-3">

                            <div class="col-lg-9">

                                <label for="test_email"
                                       class="form-label">

                                    <i class="bi bi-envelope-check me-1"
                                       aria-hidden="true"></i>

                                    Test Recipient

                                </label>


                                <input type="email"
                                       name="test_email"
                                       id="test_email"
                                       class="form-control"
                                       value="{{ old(
                                           'test_email',
                                           auth()->user()->email
                                       ) }}"
                                       required>

                            </div>


                            <div class="col-lg-3
                                        d-flex
                                        align-items-end">

                                <button type="submit"
                                        class="btn
                                               btn-aq-outline
                                               w-100">

                                    <i class="bi bi-send me-1"
                                       aria-hidden="true"></i>

                                    Send Test

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection