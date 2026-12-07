@extends('layouts.app')

@section('title', 'Edit Profile - AQDesk')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        {{-- =====================================================
             BREADCRUMBS
        ====================================================== --}}

        <x-breadcrumbs
            :items="[
                [
                    'label' => 'Dashboard',
                    'url' => route('dashboard')
                ],
                [
                    'label' => 'My Profile',
                    'url' => route('profile.show')
                ],
                [
                    'label' => 'Edit Profile'
                ]
            ]"
        />


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <x-page-header
            kicker="My Account"
            title="Edit Profile"
            description="Update your personal and professional information, profile picture or account password."
            secondaryText="Back to Profile"
            :secondaryUrl="route('profile.show')"
        />


        {{-- =====================================================
             VALIDATION SUMMARY
        ====================================================== --}}

        @if($errors->any())

            <div class="alert alert-danger mb-4"
                 role="alert">

                <div class="d-flex
                            align-items-center
                            gap-2
                            mb-2">

                    <i class="bi bi-exclamation-triangle-fill"
                       aria-hidden="true"></i>

                    <strong>
                        Please correct the following:
                    </strong>

                </div>

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        <div class="row g-4">

            {{-- =================================================
                 PROFILE INFORMATION
            ================================================== --}}

            <div class="col-lg-8">

                <div class="dashboard-card">

                    {{-- Section Heading --}}
                    <div class="profile-edit-section-heading">

                        <span class="profile-edit-section-icon"
                              aria-hidden="true">

                            <i class="bi bi-person-lines-fill"></i>

                        </span>

                        <div>

                            <span class="section-kicker">
                                Personal Information
                            </span>

                            <h2 class="h4 fw-bold mt-2 mb-1">
                                Profile Information
                            </h2>

                            <p class="text-muted mb-0">
                                Keep your AQDesk profile information
                                accurate and up to date.
                            </p>

                        </div>

                    </div>


                    {{-- =================================================
                         PROFILE PICTURE
                    ================================================== --}}

                    <div class="profile-avatar-editor
                                profile-avatar-editor-modern
                                mt-4
                                mb-4">

                        <div class="profile-avatar-editor-preview">

                            @if($user->profile?->avatar)

                                <img
                                    src="{{ asset(
                                        'storage/' .
                                        $user->profile->avatar
                                    ) }}"
                                    alt="{{ $user->name }} profile picture"
                                    class="profile-edit-avatar"
                                    id="avatarPreview"
                                >

                            @else

                                <div
                                    class="profile-edit-avatar
                                           profile-edit-avatar-fallback"
                                    id="avatarFallback"
                                >

                                    {{ strtoupper(
                                        substr(
                                            $user->name,
                                            0,
                                            1
                                        )
                                    ) }}

                                </div>

                                <img
                                    src=""
                                    alt="Profile picture preview"
                                    class="profile-edit-avatar d-none"
                                    id="avatarPreview"
                                >

                            @endif


                            <span class="profile-avatar-edit-badge"
                                  aria-hidden="true">

                                <i class="bi bi-camera"></i>

                            </span>

                        </div>


                        <div class="profile-avatar-editor-copy">

                            <div class="d-flex
                                        align-items-center
                                        gap-2
                                        mb-1">

                                <i class="bi bi-image
                                          text-primary"
                                   aria-hidden="true"></i>

                                <h3 class="h6 fw-bold mb-0">
                                    Profile Picture
                                </h3>

                            </div>


                            <p class="text-muted small mb-0">

                                Upload a JPG, JPEG, PNG or WebP image.
                                Maximum file size is 2 MB.

                            </p>


                            @if($user->profile?->avatar)

                                <form
                                    method="POST"
                                    action="{{ route(
                                        'profile.avatar.destroy'
                                    ) }}"
                                    class="mt-3"
                                    onsubmit="return confirm(
                                        'Are you sure you want to remove your profile picture?'
                                    );"
                                >

                                    @csrf
                                    @method('DELETE')


                                    <button
                                        type="submit"
                                        class="btn
                                               btn-sm
                                               btn-outline-danger"
                                    >

                                        <i class="bi bi-trash me-1"
                                           aria-hidden="true"></i>

                                        Remove Profile Picture

                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>


                    {{-- =================================================
                         MAIN PROFILE FORM
                    ================================================== --}}

                    <form
                        method="POST"
                        action="{{ route('profile.update') }}"
                        enctype="multipart/form-data"
                    >

                        @csrf
                        @method('PUT')


                        {{-- =============================================
                             AVATAR UPLOAD
                        ============================================== --}}

                        <div class="mb-4">

                            <label
                                for="avatar"
                                class="form-label"
                            >

                                <i class="bi bi-cloud-arrow-up me-1"
                                   aria-hidden="true"></i>

                                Change Profile Picture

                                <span class="text-muted fw-normal">
                                    (Optional)
                                </span>

                            </label>


                            <input
                                type="file"
                                class="form-control
                                       @error('avatar') is-invalid @enderror"
                                id="avatar"
                                name="avatar"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            >


                            @error('avatar')

                                <div class="aq-form-error">

                                    <i class="bi bi-exclamation-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $message }}

                                </div>

                            @enderror


                            <div class="form-text">

                                <i class="bi bi-info-circle me-1"
                                   aria-hidden="true"></i>

                                JPG, JPEG, PNG or WebP only.
                                Maximum file size: 2 MB.

                            </div>

                        </div>


                        <div class="row">

                            {{-- =========================================
                                 FULL NAME
                            ========================================== --}}

                            <div class="col-md-6 mb-4">

                                <label
                                    for="name"
                                    class="form-label"
                                >

                                    <i class="bi bi-person me-1"
                                       aria-hidden="true"></i>

                                    Full Name

                                    <span class="aq-required">*</span>

                                </label>


                                <input
                                    type="text"
                                    class="form-control
                                           @error('name') is-invalid @enderror"
                                    id="name"
                                    name="name"
                                    value="{{ old(
                                        'name',
                                        $user->name
                                    ) }}"
                                    maxlength="255"
                                    autocomplete="name"
                                    required
                                >


                                @error('name')

                                    <div class="aq-form-error">

                                        <i class="bi bi-exclamation-circle me-1"
                                           aria-hidden="true"></i>

                                        {{ $message }}

                                    </div>

                                @enderror

                            </div>


                            {{-- =========================================
                                 EMAIL - LOCKED
                            ========================================== --}}

                            <div class="col-md-6 mb-4">

                                <label
                                    for="email"
                                    class="form-label"
                                >

                                    <i class="bi bi-envelope me-1"
                                       aria-hidden="true"></i>

                                    Email Address

                                    <span class="ms-1 text-muted">

                                        <i class="bi bi-lock-fill"
                                           aria-hidden="true"></i>

                                    </span>

                                </label>


                                <input
                                    type="email"
                                    class="form-control bg-light"
                                    id="email"
                                    value="{{ $user->email }}"
                                    autocomplete="email"
                                    disabled
                                    readonly
                                    aria-describedby="emailHelp"
                                >


                                <div
                                    id="emailHelp"
                                    class="form-text"
                                >

                                    <i class="bi bi-lock-fill me-1"
                                       aria-hidden="true"></i>

                                    Your account email address cannot
                                    be changed from your profile.

                                </div>

                            </div>

                        </div>


                        {{-- =============================================
                             HEADLINE
                        ============================================== --}}

                        <div class="mb-4">

                            <label
                                for="headline"
                                class="form-label"
                            >

                                <i class="bi bi-briefcase me-1"
                                   aria-hidden="true"></i>

                                Professional Headline

                                <span class="text-muted fw-normal">
                                    (Optional)
                                </span>

                            </label>


                            <input
                                type="text"
                                class="form-control
                                       @error('headline') is-invalid @enderror"
                                id="headline"
                                name="headline"
                                value="{{ old(
                                    'headline',
                                    $user->profile?->headline
                                ) }}"
                                maxlength="255"
                                placeholder="e.g. Computer Science Student"
                            >


                            @error('headline')

                                <div class="aq-form-error">

                                    <i class="bi bi-exclamation-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $message }}

                                </div>

                            @enderror


                            <div class="form-text">

                                <i class="bi bi-info-circle me-1"
                                   aria-hidden="true"></i>

                                A short description of your
                                academic or professional role.

                            </div>

                        </div>


                        <div class="row">

                            {{-- =========================================
                                 INSTITUTION
                            ========================================== --}}

                            <div class="col-md-6 mb-4">

                                <label
                                    for="institution"
                                    class="form-label"
                                >

                                    <i class="bi bi-building me-1"
                                       aria-hidden="true"></i>

                                    Institution / Organization

                                    <span class="text-muted fw-normal">
                                        (Optional)
                                    </span>

                                </label>


                                <input
                                    type="text"
                                    class="form-control
                                           @error('institution') is-invalid @enderror"
                                    id="institution"
                                    name="institution"
                                    value="{{ old(
                                        'institution',
                                        $user->profile?->institution
                                    ) }}"
                                    maxlength="255"
                                    placeholder="e.g. Virtual University"
                                >


                                @error('institution')

                                    <div class="aq-form-error">

                                        <i class="bi bi-exclamation-circle me-1"
                                           aria-hidden="true"></i>

                                        {{ $message }}

                                    </div>

                                @enderror

                            </div>


                            {{-- =========================================
                                 LOCATION
                            ========================================== --}}

                            <div class="col-md-6 mb-4">

                                <label
                                    for="location"
                                    class="form-label"
                                >

                                    <i class="bi bi-geo-alt me-1"
                                       aria-hidden="true"></i>

                                    Location

                                    <span class="text-muted fw-normal">
                                        (Optional)
                                    </span>

                                </label>


                                <input
                                    type="text"
                                    class="form-control
                                           @error('location') is-invalid @enderror"
                                    id="location"
                                    name="location"
                                    value="{{ old(
                                        'location',
                                        $user->profile?->location
                                    ) }}"
                                    maxlength="255"
                                    placeholder="e.g. Lahore, Pakistan"
                                >


                                @error('location')

                                    <div class="aq-form-error">

                                        <i class="bi bi-exclamation-circle me-1"
                                           aria-hidden="true"></i>

                                        {{ $message }}

                                    </div>

                                @enderror

                            </div>

                        </div>


                        {{-- =============================================
                             BIO
                        ============================================== --}}

                        <div class="mb-4">

                            <label
                                for="bio"
                                class="form-label"
                            >

                                <i class="bi bi-card-text me-1"
                                   aria-hidden="true"></i>

                                Bio

                                <span class="text-muted fw-normal">
                                    (Optional)
                                </span>

                            </label>


                            <textarea
                                class="form-control
                                       @error('bio') is-invalid @enderror"
                                id="bio"
                                name="bio"
                                rows="6"
                                maxlength="2000"
                                placeholder="Tell the AQDesk community about yourself..."
                            >{{ old(
                                'bio',
                                $user->profile?->bio
                            ) }}</textarea>


                            @error('bio')

                                <div class="aq-form-error">

                                    <i class="bi bi-exclamation-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $message }}

                                </div>

                            @enderror


                            <div class="form-text">

                                <i class="bi bi-info-circle me-1"
                                   aria-hidden="true"></i>

                                Maximum 2000 characters.

                            </div>

                        </div>


                        <hr class="my-4">


                        {{-- =============================================
                             PROFILE ACTIONS
                        ============================================== --}}

                        <div class="profile-edit-actions">

                            <button
                                type="submit"
                                class="btn
                                       btn-aq-primary
                                       px-4"
                            >

                                <i class="bi bi-check2-circle me-1"
                                   aria-hidden="true"></i>

                                Save Profile

                            </button>


                            <a
                                href="{{ route('profile.show') }}"
                                class="btn
                                       btn-aq-outline
                                       px-4"
                            >

                                <i class="bi bi-x-circle me-1"
                                   aria-hidden="true"></i>

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>


            {{-- =================================================
                 PASSWORD / SECURITY
            ================================================== --}}

            <div class="col-lg-4">

                <div class="dashboard-card">

                    {{-- Security Heading --}}
                    <div class="profile-security-heading">

                        <span class="profile-security-heading-icon"
                              aria-hidden="true">

                            <i class="bi bi-shield-lock"></i>

                        </span>


                        <div>

                            <span class="section-kicker">
                                Security
                            </span>

                            <h2 class="h4 fw-bold mt-2 mb-1">
                                Change Password
                            </h2>

                            <p class="text-muted mb-0">

                                Enter your current password before
                                choosing a new one.

                            </p>

                        </div>

                    </div>


                    <form
                        method="POST"
                        action="{{ route(
                            'profile.password.update'
                        ) }}"
                        class="mt-4"
                    >

                        @csrf
                        @method('PUT')


                        {{-- =============================================
                             CURRENT PASSWORD
                        ============================================== --}}

                        <div class="mb-4">

                            <label
                                for="current_password"
                                class="form-label"
                            >

                                <i class="bi bi-lock me-1"
                                   aria-hidden="true"></i>

                                Current Password

                                <span class="aq-required">*</span>

                            </label>


                            <div class="aq-password-field">

                                <input
                                    type="password"
                                    class="form-control
                                           @error('current_password') is-invalid @enderror"
                                    id="current_password"
                                    name="current_password"
                                    autocomplete="current-password"
                                    required
                                >


                                <button
                                    type="button"
                                    class="aq-password-toggle"
                                    data-password-toggle="current_password"
                                    aria-label="Show password"
                                >

                                    Show

                                </button>

                            </div>


                            @error('current_password')

                                <div class="aq-form-error">

                                    <i class="bi bi-exclamation-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>


                        {{-- =============================================
                             NEW PASSWORD
                        ============================================== --}}

                        <div class="mb-4">

                            <label
                                for="password"
                                class="form-label"
                            >

                                <i class="bi bi-key me-1"
                                   aria-hidden="true"></i>

                                New Password

                                <span class="aq-required">*</span>

                            </label>


                            <div class="aq-password-field">

                                <input
                                    type="password"
                                    class="form-control
                                           @error('password') is-invalid @enderror"
                                    id="password"
                                    name="password"
                                    minlength="8"
                                    autocomplete="new-password"
                                    required
                                >


                                <button
                                    type="button"
                                    class="aq-password-toggle"
                                    data-password-toggle="password"
                                    aria-label="Show password"
                                >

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


                            <div class="aq-password-rules">

                                <i class="bi bi-shield-check me-1"
                                   aria-hidden="true"></i>

                                Use at least 8 characters.

                            </div>

                        </div>


                        {{-- =============================================
                             CONFIRM PASSWORD
                        ============================================== --}}

                        <div class="mb-4">

                            <label
                                for="password_confirmation"
                                class="form-label"
                            >

                                <i class="bi bi-key-fill me-1"
                                   aria-hidden="true"></i>

                                Confirm New Password

                                <span class="aq-required">*</span>

                            </label>


                            <div class="aq-password-field">

                                <input
                                    type="password"
                                    class="form-control"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    minlength="8"
                                    autocomplete="new-password"
                                    required
                                >


                                <button
                                    type="button"
                                    class="aq-password-toggle"
                                    data-password-toggle="password_confirmation"
                                    aria-label="Show password"
                                >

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


                        <button
                            type="submit"
                            class="btn
                                   btn-aq-outline
                                   w-100"
                        >

                            <i class="bi bi-shield-check me-1"
                               aria-hidden="true"></i>

                            Change Password

                        </button>

                    </form>

                </div>


                {{-- =================================================
                     SECURITY NOTICE
                ================================================== --}}

                <div class="profile-security-note
                            profile-security-note-modern
                            mt-4">

                    <div class="profile-security-note-icon
                                profile-security-note-icon-modern"
                         aria-hidden="true">

                        <i class="bi bi-shield-exclamation"></i>

                    </div>


                    <div>

                        <strong>
                            Account Security
                        </strong>


                        <p class="mb-0">

                            Use a password that is difficult
                            to guess and avoid sharing your
                            AQDesk login credentials.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection