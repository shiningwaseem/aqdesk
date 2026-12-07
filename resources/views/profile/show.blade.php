@extends('layouts.app')

@section('title', 'My Profile - AQDesk')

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
                    'label' => 'My Profile'
                ]
            ]"
        />


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <x-page-header
            kicker="My Account"
            title="My Profile"
            description="Review your AQDesk profile, account details and the information visible across your community activity."
            actionText="Edit Profile"
            :actionUrl="route('profile.edit')"
        />


        <div class="row g-4">

            {{-- =================================================
                 PROFILE SUMMARY
            ================================================== --}}

            <div class="col-lg-4">

                <div class="dashboard-card
                            profile-summary-card
                            text-center">

                    {{-- Profile Picture --}}
                    <div class="profile-show-avatar-wrap">

                        @if($user->profile?->avatar)

                            <img
                                src="{{ asset(
                                    'storage/' .
                                    $user->profile->avatar
                                ) }}"
                                alt="{{ $user->name }} profile picture"
                                class="profile-avatar-large
                                       profile-avatar-image
                                       mx-auto"
                            >

                        @else

                            <div class="profile-avatar
                                        profile-avatar-large
                                        mx-auto">

                                {{ strtoupper(
                                    substr(
                                        $user->name,
                                        0,
                                        1
                                    )
                                ) }}

                            </div>

                        @endif


                        <span class="profile-avatar-status"
                              title="AQDesk member"
                              aria-label="AQDesk member">

                            <i class="bi bi-check"
                               aria-hidden="true"></i>

                        </span>

                    </div>


                    {{-- Name --}}
                    <h2 class="h4 fw-bold mt-3 mb-1">

                        {{ $user->name }}

                    </h2>


                    {{-- Headline --}}
                    @if($user->profile?->headline)

                        <p class="text-muted mb-3">

                            {{ $user->profile->headline }}

                        </p>

                    @else

                        <p class="text-muted mb-3">

                            AQDesk Community Member

                        </p>

                    @endif


                    {{-- Role --}}
                    <span class="role-badge
                                 profile-role-badge">

                        <i class="bi bi-person-badge me-1"
                           aria-hidden="true"></i>

                        {{ $user->role->name ?? 'User' }}

                    </span>


                    <div class="profile-summary-divider"></div>


                    {{-- Summary Meta --}}
                    <div class="profile-summary-meta
                                profile-summary-meta-modern">

                        {{-- Email --}}
                        <div>

                            <span class="profile-summary-meta-icon"
                                  aria-hidden="true">

                                <i class="bi bi-envelope"></i>

                            </span>


                            <div>

                                <span>
                                    Email
                                </span>

                                <strong>
                                    {{ $user->email }}
                                </strong>

                            </div>

                        </div>


                        {{-- Member Since --}}
                        <div>

                            <span class="profile-summary-meta-icon"
                                  aria-hidden="true">

                                <i class="bi bi-calendar-check"></i>

                            </span>


                            <div>

                                <span>
                                    Member Since
                                </span>

                                <strong>

                                    {{ $user
                                        ->created_at
                                        ->format('M Y')
                                    }}

                                </strong>

                            </div>

                        </div>

                    </div>


                    {{-- Edit --}}
                    <a href="{{ route('profile.edit') }}"
                       class="btn
                              btn-aq-outline
                              w-100
                              mt-4">

                        <i class="bi bi-pencil-square me-1"
                           aria-hidden="true"></i>

                        Edit Profile

                    </a>

                </div>

            </div>


            {{-- =================================================
                 PROFILE INFORMATION
            ================================================== --}}

            <div class="col-lg-8">

                <div class="dashboard-card">

                    {{-- Heading --}}
                    <div class="profile-section-heading
                                profile-section-heading-modern">

                        <span class="profile-section-heading-icon"
                              aria-hidden="true">

                            <i class="bi bi-person-lines-fill"></i>

                        </span>


                        <div>

                            <span class="section-kicker">
                                Account Details
                            </span>


                            <h2 class="h4
                                       fw-bold
                                       mt-2
                                       mb-1">

                                Profile Information

                            </h2>


                            <p class="text-muted mb-0">

                                Your personal and professional
                                AQDesk profile information.

                            </p>

                        </div>

                    </div>


                    {{-- =================================================
                         FULL NAME
                    ================================================== --}}

                    <div class="profile-info-row
                                profile-info-row-modern">

                        <div class="profile-info-label">

                            <i class="bi bi-person"
                               aria-hidden="true"></i>

                            Full Name

                        </div>


                        <div class="profile-info-value">

                            {{ $user->name }}

                        </div>

                    </div>


                    {{-- =================================================
                         EMAIL
                    ================================================== --}}

                    <div class="profile-info-row
                                profile-info-row-modern">

                        <div class="profile-info-label">

                            <i class="bi bi-envelope"
                               aria-hidden="true"></i>

                            Email Address

                        </div>


                        <div class="profile-info-value
                                    profile-info-email">

                            {{ $user->email }}

                        </div>

                    </div>


                    {{-- =================================================
                         ROLE
                    ================================================== --}}

                    <div class="profile-info-row
                                profile-info-row-modern">

                        <div class="profile-info-label">

                            <i class="bi bi-person-badge"
                               aria-hidden="true"></i>

                            Account Role

                        </div>


                        <div class="profile-info-value">

                            <span class="role-badge
                                         profile-role-badge">

                                <i class="bi bi-shield-check me-1"
                                   aria-hidden="true"></i>

                                {{ $user->role->name ?? 'User' }}

                            </span>

                        </div>

                    </div>


                    {{-- =================================================
                         HEADLINE
                    ================================================== --}}

                    <div class="profile-info-row
                                profile-info-row-modern">

                        <div class="profile-info-label">

                            <i class="bi bi-briefcase"
                               aria-hidden="true"></i>

                            Headline

                        </div>


                        <div class="profile-info-value">

                            @if($user->profile?->headline)

                                {{ $user->profile->headline }}

                            @else

                                <span class="profile-not-provided">

                                    <i class="bi bi-dash-circle me-1"
                                       aria-hidden="true"></i>

                                    Not provided

                                </span>

                            @endif

                        </div>

                    </div>


                    {{-- =================================================
                         INSTITUTION
                    ================================================== --}}

                    <div class="profile-info-row
                                profile-info-row-modern">

                        <div class="profile-info-label">

                            <i class="bi bi-building"
                               aria-hidden="true"></i>

                            Institution

                        </div>


                        <div class="profile-info-value">

                            @if($user->profile?->institution)

                                {{ $user->profile->institution }}

                            @else

                                <span class="profile-not-provided">

                                    <i class="bi bi-dash-circle me-1"
                                       aria-hidden="true"></i>

                                    Not provided

                                </span>

                            @endif

                        </div>

                    </div>


                    {{-- =================================================
                         LOCATION
                    ================================================== --}}

                    <div class="profile-info-row
                                profile-info-row-modern">

                        <div class="profile-info-label">

                            <i class="bi bi-geo-alt"
                               aria-hidden="true"></i>

                            Location

                        </div>


                        <div class="profile-info-value">

                            @if($user->profile?->location)

                                {{ $user->profile->location }}

                            @else

                                <span class="profile-not-provided">

                                    <i class="bi bi-dash-circle me-1"
                                       aria-hidden="true"></i>

                                    Not provided

                                </span>

                            @endif

                        </div>

                    </div>


                    {{-- =================================================
                         BIO
                    ================================================== --}}

                    <div class="profile-info-row
                                profile-info-row-modern
                                profile-bio-row
                                border-0">

                        <div class="profile-info-label">

                            <i class="bi bi-card-text"
                               aria-hidden="true"></i>

                            Bio

                        </div>


                        <div class="profile-info-value">

                            @if($user->profile?->bio)

                                {!! nl2br(
                                    e($user->profile->bio)
                                ) !!}

                            @else

                                <span class="profile-not-provided">

                                    <i class="bi bi-dash-circle me-1"
                                       aria-hidden="true"></i>

                                    Not provided

                                </span>

                            @endif

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     PROFILE COMPLETION
                ================================================== --}}

                @if(
                    !$user->profile?->headline
                    || !$user->profile?->institution
                    || !$user->profile?->location
                    || !$user->profile?->bio
                )

                    <div class="profile-completion-card
                                profile-completion-card-modern
                                mt-4">

                        <div class="profile-completion-icon
                                    profile-completion-icon-modern"
                             aria-hidden="true">

                            <i class="bi bi-person-plus"></i>

                        </div>


                        <div class="flex-grow-1">

                            <strong>
                                Complete Your Profile
                            </strong>


                            <p class="mb-0">

                                Add your headline, institution,
                                location and bio to make your
                                AQDesk profile more informative.

                            </p>

                        </div>


                        <a href="{{ route('profile.edit') }}"
                           class="btn
                                  btn-aq-outline
                                  btn-sm">

                            <i class="bi bi-pencil-square me-1"
                               aria-hidden="true"></i>

                            Complete Profile

                        </a>

                    </div>

                @endif

            </div>

        </div>

    </div>

</section>

@endsection