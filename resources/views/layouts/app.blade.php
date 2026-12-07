<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">


    @php

        /*
        |--------------------------------------------------------------------------
        | Safe Shared Settings
        |--------------------------------------------------------------------------
        */

        $brandingSetting = $brandingSetting ?? null;
        $seoSetting = $seoSetting ?? null;
        $seoPages = $seoPages ?? collect();


        /*
        |--------------------------------------------------------------------------
        | Current SEO Page
        |--------------------------------------------------------------------------
        |
        | Only public pages listed here can be indexed.
        | Private/admin/account pages remain noindex automatically.
        |
        */

        $seoPageKey = null;


        if (request()->routeIs('home')) {

            $seoPageKey = 'home';

        } elseif (request()->routeIs('about')) {

            $seoPageKey = 'about';

        } elseif (request()->routeIs('how-it-works')) {

            $seoPageKey = 'how_it_works';

        } elseif (request()->routeIs('faqs')) {

            $seoPageKey = 'faqs';

        } elseif (request()->routeIs('contact')) {

            $seoPageKey = 'contact';

        } elseif (request()->routeIs('privacy')) {

            $seoPageKey = 'privacy';

        } elseif (request()->routeIs('terms')) {

            $seoPageKey = 'terms';

        } elseif (
            request()->routeIs(
                'questions.index',
                'questions.show'
            )
        ) {

            $seoPageKey = 'questions';

        } elseif (
            request()->routeIs(
                'events.index',
                'events.show'
            )
        ) {

            $seoPageKey = 'events';

        } elseif (
            request()->routeIs(
                'podcasts.index',
                'podcasts.show'
            )
        ) {

            $seoPageKey = 'podcasts';

        } elseif (
            request()->routeIs(
                'opportunities.index',
                'opportunities.show'
            )
        ) {

            $seoPageKey = 'opportunities';

        } elseif (
            request()->routeIs(
                'announcements.index',
                'announcements.show'
            )
        ) {

            $seoPageKey = 'announcements';

        }


        $seoPage = $seoPageKey
            ? $seoPages->get($seoPageKey)
            : null;


        /*
        |--------------------------------------------------------------------------
        | Detail Page Detection
        |--------------------------------------------------------------------------
        |
        | Detail pages usually contain content-specific titles/descriptions.
        | Their Blade-defined SEO gets priority over generic module SEO.
        |
        */

        $seoIsDetailPage = request()->routeIs(
            'questions.show',
            'events.show',
            'podcasts.show',
            'opportunities.show',
            'announcements.show'
        );


        /*
        |--------------------------------------------------------------------------
        | SEO Values Defined By Individual Views
        |--------------------------------------------------------------------------
        */

        $viewTitle = trim(
            $__env->yieldContent(
                'title',
                ''
            )
        );


        $viewDescription = trim(
            $__env->yieldContent(
                'meta_description',
                ''
            )
        );


        $viewKeywords = trim(
            $__env->yieldContent(
                'meta_keywords',
                ''
            )
        );


        /*
        |--------------------------------------------------------------------------
        | Global SEO Defaults
        |--------------------------------------------------------------------------
        */

        $globalSiteName = trim(
            (string) (
                $seoSetting?->site_name
                ?? 'AQDesk'
            )
        );


        if ($globalSiteName === '') {
            $globalSiteName = 'AQDesk';
        }


        $globalTitle = trim(
            (string) (
                $seoSetting?->default_title
                ?? 'AQDesk'
            )
        );


        if ($globalTitle === '') {
            $globalTitle = 'AQDesk';
        }


        $globalDescription = trim(
            (string) (
                $seoSetting?->default_description
                ?? 'AQDesk is a community-driven platform for knowledge sharing, collaboration, educational content and professional opportunities.'
            )
        );


        $globalKeywords = trim(
            (string) (
                $seoSetting?->default_keywords
                ?? ''
            )
        );


        /*
        |--------------------------------------------------------------------------
        | Page-Specific SEO
        |--------------------------------------------------------------------------
        */

        $pageTitle = trim(
            (string) (
                $seoPage?->meta_title
                ?? ''
            )
        );


        $pageDescription = trim(
            (string) (
                $seoPage?->meta_description
                ?? ''
            )
        );


        $pageKeywords = trim(
            (string) (
                $seoPage?->meta_keywords
                ?? ''
            )
        );


        /*
        |--------------------------------------------------------------------------
        | Final SEO Title
        |--------------------------------------------------------------------------
        |
        | Listing/static pages:
        | Admin SEO > View SEO > Global SEO
        |
        | Detail pages:
        | Content View SEO > Admin Module SEO > Global SEO
        |
        */

        if ($seoIsDetailPage) {

            $seoTitle =
                $viewTitle !== ''
                    ? $viewTitle
                    : (
                        $pageTitle !== ''
                            ? $pageTitle
                            : $globalTitle
                    );

        } else {

            $seoTitle =
                $pageTitle !== ''
                    ? $pageTitle
                    : (
                        $viewTitle !== ''
                            ? $viewTitle
                            : $globalTitle
                    );

        }


        /*
        |--------------------------------------------------------------------------
        | Final SEO Description
        |--------------------------------------------------------------------------
        */

        if ($seoIsDetailPage) {

            $seoDescription =
                $viewDescription !== ''
                    ? $viewDescription
                    : (
                        $pageDescription !== ''
                            ? $pageDescription
                            : $globalDescription
                    );

        } else {

            $seoDescription =
                $pageDescription !== ''
                    ? $pageDescription
                    : (
                        $viewDescription !== ''
                            ? $viewDescription
                            : $globalDescription
                    );

        }


        /*
        |--------------------------------------------------------------------------
        | Final Keywords
        |--------------------------------------------------------------------------
        */

        if (
            $seoIsDetailPage
            && $viewKeywords !== ''
        ) {

            $seoKeywords = $viewKeywords;

        } elseif ($pageKeywords !== '') {

            $seoKeywords = $pageKeywords;

        } else {

            $seoKeywords = $globalKeywords;

        }


        /*
        |--------------------------------------------------------------------------
        | Canonical URL
        |--------------------------------------------------------------------------
        */

        $seoCanonical = trim(
            $__env->yieldContent(
                'canonical',
                url()->current()
            )
        );


        /*
        |--------------------------------------------------------------------------
        | Open Graph Type
        |--------------------------------------------------------------------------
        */

        $defaultOgType =
            $seoIsDetailPage
                ? 'article'
                : 'website';


        $seoOgType = trim(
            $__env->yieldContent(
                'og_type',
                $defaultOgType
            )
        );


        /*
        |--------------------------------------------------------------------------
        | Robots
        |--------------------------------------------------------------------------
        */

        $isPublicSeoPage =
            $seoPageKey !== null;


        $globalIndexAllowed =
            $seoSetting?->robots_index
            ?? true;


        $globalFollowAllowed =
            $seoSetting?->robots_follow
            ?? true;


        $pageIndexAllowed =
            $seoPage?->indexable
            ?? true;


        $seoIndexable =
            $isPublicSeoPage
            && $globalIndexAllowed
            && $pageIndexAllowed;


        $seoFollowable =
            $isPublicSeoPage
            && $globalFollowAllowed;


        $seoRobots =
            ($seoIndexable ? 'index' : 'noindex')
            . ','
            . ($seoFollowable ? 'follow' : 'nofollow');


        /*
        |--------------------------------------------------------------------------
        | Social Sharing Image
        |--------------------------------------------------------------------------
        */

        $viewOgImage = trim(
            $__env->yieldContent(
                'og_image',
                ''
            )
        );


        if ($viewOgImage !== '') {

            $seoOgImage = $viewOgImage;

        } elseif ($seoSetting?->og_image_path) {

            $seoOgImage = asset(
                'storage/' .
                $seoSetting->og_image_path
            );

        } else {

            $seoOgImage = null;

        }


        /*
        |--------------------------------------------------------------------------
        | Twitter Card
        |--------------------------------------------------------------------------
        */

        $seoTwitterCard =
            $seoSetting?->twitter_card
            ?? 'summary_large_image';

    @endphp


    {{-- =====================================================
         PRIMARY SEO
    ====================================================== --}}

    <title>{{ $seoTitle }}</title>


    @if($seoDescription !== '')

        <meta name="description"
              content="{{ $seoDescription }}">

    @endif


    @if($seoKeywords !== '')

        <meta name="keywords"
              content="{{ $seoKeywords }}">

    @endif


    <meta name="robots"
          content="{{ $seoRobots }}">


    {{-- =====================================================
         DYNAMIC FAVICON
    ====================================================== --}}

    @if($brandingSetting?->favicon_path)

        <link rel="icon"
              href="{{
                  asset(
                      'storage/' .
                      $brandingSetting->favicon_path
                  )
              }}?v={{
                  $brandingSetting?->updated_at?->timestamp ?? 1
              }}">

    @else

        <link rel="icon"
              href="{{ asset('favicon.ico') }}">

    @endif


    {{-- =====================================================
         PUBLIC PAGE SEO
    ====================================================== --}}

    @if($isPublicSeoPage)

        <link rel="canonical"
              href="{{ $seoCanonical }}">


        {{-- Open Graph --}}
        <meta property="og:site_name"
              content="{{ $globalSiteName }}">

        <meta property="og:type"
              content="{{ $seoOgType }}">

        <meta property="og:title"
              content="{{ $seoTitle }}">

        @if($seoDescription !== '')

            <meta property="og:description"
                  content="{{ $seoDescription }}">

        @endif

        <meta property="og:url"
              content="{{ $seoCanonical }}">


        @if($seoOgImage)

            <meta property="og:image"
                  content="{{ $seoOgImage }}">

        @endif


        {{-- Twitter --}}
        <meta name="twitter:card"
              content="{{ $seoTwitterCard }}">

        <meta name="twitter:title"
              content="{{ $seoTitle }}">

        @if($seoDescription !== '')

            <meta name="twitter:description"
                  content="{{ $seoDescription }}">

        @endif


        @if($seoOgImage)

            <meta name="twitter:image"
                  content="{{ $seoOgImage }}">

        @endif

    @endif


    {{-- =====================================================
         APPLICATION ASSETS
    ====================================================== --}}

    @vite('resources/js/app.js')

</head>


<body>


    {{-- =====================================================
         ACCESSIBILITY SKIP LINK
    ====================================================== --}}

    <a href="#main-content"
       class="skip-link">

        Skip to main content

    </a>


    {{-- =====================================================
         MAIN NAVIGATION
    ====================================================== --}}

    <nav class="navbar navbar-expand-xl aq-navbar sticky-top">

        <div class="container">


            {{-- Brand --}}
            <a class="navbar-brand aq-navbar-brand"
               href="{{ route('home') }}">

                @if($brandingSetting?->logo_path)

                    <img
                        src="{{
                            asset(
                                'storage/' .
                                $brandingSetting->logo_path
                            )
                        }}?v={{
                            $brandingSetting?->updated_at?->timestamp ?? 1
                        }}"
                        class="aq-navbar-logo"
                        alt="AQDesk"
                    >

                @else

                    AQ<span>Desk</span>

                @endif

            </a>


            {{-- Mobile Toggle --}}
            <button class="navbar-toggler aq-navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#aqdeskNavbar"
                    aria-controls="aqdeskNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>


            <div class="collapse navbar-collapse"
                 id="aqdeskNavbar">


                {{-- =================================================
                     LEFT NAVIGATION
                ================================================== --}}

                <ul class="navbar-nav me-auto mb-2 mb-xl-0 aq-main-nav">


                    {{-- Home --}}
                    <li class="nav-item">

                        <a class="nav-link
                           {{ request()->routeIs('home') ? 'active' : '' }}"
                           href="{{ route('home') }}">

                            <i class="bi bi-house-door me-1"
                               aria-hidden="true"></i>

                            Home

                        </a>

                    </li>


                    {{-- Questions --}}
                    <li class="nav-item">

                        <a class="nav-link
                           {{ request()->routeIs('questions.*') ? 'active' : '' }}"
                           href="{{ route('questions.index') }}">

                            <i class="bi bi-question-circle me-1"
                               aria-hidden="true"></i>

                            Questions

                        </a>

                    </li>


                    {{-- =================================================
                         EXPLORE DROPDOWN
                    ================================================== --}}

                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle
                           {{
                               request()->routeIs(
                                   'events.*',
                                   'podcasts.*',
                                   'opportunities.*',
                                   'announcements.*'
                               )
                                   ? 'active'
                                   : ''
                           }}"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">

                            <i class="bi bi-compass me-1"
                               aria-hidden="true"></i>

                            Explore

                        </a>


                        <ul class="dropdown-menu aq-nav-dropdown">


                            {{-- Events --}}
                            <li>

                                <a class="dropdown-item"
                                   href="{{ route('events.index') }}">

                                    <span class="aq-dropdown-icon">

                                        <i class="bi bi-calendar-event"
                                           aria-hidden="true"></i>

                                    </span>

                                    <span>

                                        <strong>
                                            Events & Webinars
                                        </strong>

                                        <small>
                                            Join learning activities
                                        </small>

                                    </span>

                                </a>

                            </li>


                            {{-- Podcasts --}}
                            <li>

                                <a class="dropdown-item"
                                   href="{{ route('podcasts.index') }}">

                                    <span class="aq-dropdown-icon">

                                        <i class="bi bi-mic"
                                           aria-hidden="true"></i>

                                    </span>

                                    <span>

                                        <strong>
                                            Podcasts
                                        </strong>

                                        <small>
                                            Explore educational content
                                        </small>

                                    </span>

                                </a>

                            </li>


                            {{-- Opportunities --}}
                            <li>

                                <a class="dropdown-item"
                                   href="{{ route('opportunities.index') }}">

                                    <span class="aq-dropdown-icon">

                                        <i class="bi bi-briefcase"
                                           aria-hidden="true"></i>

                                    </span>

                                    <span>

                                        <strong>
                                            Opportunities
                                        </strong>

                                        <small>
                                            Jobs and internships
                                        </small>

                                    </span>

                                </a>

                            </li>


                            {{-- Announcements --}}
                            <li>

                                <a class="dropdown-item"
                                   href="{{ route('announcements.index') }}">

                                    <span class="aq-dropdown-icon">

                                        <i class="bi bi-megaphone"
                                           aria-hidden="true"></i>

                                    </span>

                                    <span>

                                        <strong>
                                            Announcements
                                        </strong>

                                        <small>
                                            Latest AQDesk updates
                                        </small>

                                    </span>

                                </a>

                            </li>

                        </ul>

                    </li>


                    {{-- =================================================
                         ABOUT DROPDOWN
                    ================================================== --}}

                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle
                           {{
                               request()->routeIs(
                                   'about',
                                   'how-it-works',
                                   'faqs',
                                   'contact'
                               )
                                   ? 'active'
                                   : ''
                           }}"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">

                            <i class="bi bi-info-circle me-1"
                               aria-hidden="true"></i>

                            About

                        </a>


                        <ul class="dropdown-menu
                                   aq-nav-dropdown
                                   aq-nav-dropdown-small">


                            <li>

                                <a class="dropdown-item aq-simple-dropdown-item"
                                   href="{{ route('about') }}">

                                    <i class="bi bi-info-circle me-2"
                                       aria-hidden="true"></i>

                                    About AQDesk

                                </a>

                            </li>


                            <li>

                                <a class="dropdown-item aq-simple-dropdown-item"
                                   href="{{ route('how-it-works') }}">

                                    <i class="bi bi-signpost-split me-2"
                                       aria-hidden="true"></i>

                                    How It Works

                                </a>

                            </li>


                            <li>

                                <a class="dropdown-item aq-simple-dropdown-item"
                                   href="{{ route('faqs') }}">

                                    <i class="bi bi-patch-question me-2"
                                       aria-hidden="true"></i>

                                    FAQs

                                </a>

                            </li>


                            <li>

                                <a class="dropdown-item aq-simple-dropdown-item"
                                   href="{{ route('contact') }}">

                                    <i class="bi bi-envelope me-2"
                                       aria-hidden="true"></i>

                                    Contact Us

                                </a>

                            </li>

                        </ul>

                    </li>

                </ul>


                {{-- =================================================
                     RIGHT SIDE NAVIGATION
                ================================================== --}}

                <div class="aq-navbar-actions">


                    {{-- =================================================
                         GUEST
                    ================================================== --}}

                    @guest

                        <a href="{{ route('login') }}"
                           class="aq-login-link">

                            <i class="bi bi-box-arrow-in-right me-1"
                               aria-hidden="true"></i>

                            Sign In

                        </a>


                        <a href="{{ route('register') }}"
                           class="btn
                                  btn-aq-primary
                                  aq-register-btn">

                            <i class="bi bi-person-plus me-1"
                               aria-hidden="true"></i>

                            Create Account

                        </a>


                    {{-- =================================================
                         AUTHENTICATED
                    ================================================== --}}

                    @else


                        @php

                            $navUser = auth()
                                ->user()
                                ->loadMissing('profile');


                            $navUnreadCount = $navUser
                                ->unreadNotifications()
                                ->count();


                            $navNotifications = $navUser
                                ->userNotifications()
                                ->latest()
                                ->take(5)
                                ->get();

                        @endphp


                        {{-- Ask Question --}}
                        <a href="{{ route('questions.create') }}"
                           class="btn
                                  btn-aq-primary
                                  aq-ask-btn">

                            <i class="bi bi-plus-circle me-1"
                               aria-hidden="true"></i>

                            Ask Question

                        </a>


                        {{-- =================================================
                             NOTIFICATION BELL
                        ================================================== --}}

                        <div class="dropdown">


                            <button class="aq-notification-button"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    aria-label="Notifications">


                                <span class="aq-bell-icon">

                                    <i class="bi bi-bell"
                                       aria-hidden="true"></i>

                                </span>


                                @if($navUnreadCount > 0)

                                    <span class="aq-notification-count">

                                        {{
                                            $navUnreadCount > 99
                                                ? '99+'
                                                : $navUnreadCount
                                        }}

                                    </span>

                                @endif

                            </button>


                            <div class="dropdown-menu
                                        dropdown-menu-end
                                        aq-notification-dropdown">


                                <div class="aq-notification-header">

                                    <div>

                                        <strong>

                                            <i class="bi bi-bell me-1"
                                               aria-hidden="true"></i>

                                            Notifications

                                        </strong>

                                        <small>

                                            {{ $navUnreadCount }}

                                            {{
                                                $navUnreadCount === 1
                                                    ? 'unread notification'
                                                    : 'unread notifications'
                                            }}

                                        </small>

                                    </div>


                                    <a href="{{ route('notifications.index') }}">

                                        View All

                                        <i class="bi bi-arrow-right ms-1"
                                           aria-hidden="true"></i>

                                    </a>

                                </div>


                                <div class="aq-notification-list">


                                    @forelse(
                                        $navNotifications
                                        as $notification
                                    )

                                        <form method="POST"
                                              action="{{ route(
                                                  'notifications.open',
                                                  $notification
                                              ) }}">

                                            @csrf


                                            <button type="submit"
                                                    class="
                                                        aq-nav-notification
                                                        {{
                                                            $notification->isUnread()
                                                                ? 'is-unread'
                                                                : ''
                                                        }}
                                                    ">


                                                <span class="aq-nav-notification-icon">

                                                    @if(
                                                        $notification->type
                                                        === 'announcement'
                                                    )

                                                        <i class="bi bi-megaphone"
                                                           aria-hidden="true"></i>

                                                    @else

                                                        <i class="bi bi-bell"
                                                           aria-hidden="true"></i>

                                                    @endif

                                                </span>


                                                <span class="aq-nav-notification-content">


                                                    <strong>

                                                        {{ \Illuminate\Support\Str::limit(
                                                            $notification->title,
                                                            45
                                                        ) }}

                                                    </strong>


                                                    <small>

                                                        {{ \Illuminate\Support\Str::limit(
                                                            $notification->message,
                                                            75
                                                        ) }}

                                                    </small>


                                                    <span>

                                                        <i class="bi bi-clock me-1"
                                                           aria-hidden="true"></i>

                                                        {{
                                                            $notification
                                                                ->created_at
                                                                ->diffForHumans()
                                                        }}

                                                    </span>

                                                </span>


                                                @if($notification->isUnread())

                                                    <span class="aq-unread-dot">
                                                    </span>

                                                @endif

                                            </button>

                                        </form>


                                    @empty


                                        <div class="aq-empty-notifications">

                                            <div>

                                                <i class="bi bi-bell-slash"
                                                   aria-hidden="true"></i>

                                            </div>

                                            <strong>
                                                No notifications
                                            </strong>

                                            <small>
                                                You're all caught up.
                                            </small>

                                        </div>


                                    @endforelse

                                </div>


                                @if($navNotifications->isNotEmpty())

                                    <div class="aq-notification-footer">

                                        <a href="{{ route(
                                                'notifications.index'
                                            ) }}">

                                            <i class="bi bi-bell me-1"
                                               aria-hidden="true"></i>

                                            View All Notifications

                                        </a>

                                    </div>

                                @endif

                            </div>

                        </div>


                        {{-- =================================================
                             ACCOUNT DROPDOWN
                        ================================================== --}}

                        <div class="dropdown">


                            <button class="aq-user-menu-button"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    aria-label="Open account menu">


                                @if($navUser->profile?->avatar)

                                    <img
                                        src="{{ asset(
                                            'storage/' .
                                            $navUser->profile->avatar
                                        ) }}"
                                        alt="{{ $navUser->name }} profile picture"
                                        class="aq-user-avatar
                                               aq-user-avatar-image"
                                    >

                                @else

                                    <span class="aq-user-avatar"
                                          aria-hidden="true">

                                        {{ strtoupper(
                                            substr(
                                                $navUser->name,
                                                0,
                                                1
                                            )
                                        ) }}

                                    </span>

                                @endif


                                <span class="aq-user-menu-name">

                                    <strong>

                                        {{ \Illuminate\Support\Str::limit(
                                            $navUser->name,
                                            18
                                        ) }}

                                    </strong>

                                    <small>

                                        @if($navUser->isAdmin())
                                            Administrator
                                        @else
                                            My Account
                                        @endif

                                    </small>

                                </span>


                                <span class="aq-user-chevron"
                                      aria-hidden="true">

                                    <i class="bi bi-chevron-down"></i>

                                </span>

                            </button>


                            <ul class="dropdown-menu
                                       dropdown-menu-end
                                       aq-user-dropdown">


                                {{-- User Info --}}
                                <li class="aq-user-dropdown-header">


                                    @if($navUser->profile?->avatar)

                                        <img
                                            src="{{ asset(
                                                'storage/' .
                                                $navUser->profile->avatar
                                            ) }}"
                                            alt="{{ $navUser->name }} profile picture"
                                            class="aq-user-avatar
                                                   aq-user-avatar-large
                                                   aq-user-avatar-image"
                                        >

                                    @else

                                        <span class="aq-user-avatar
                                                     aq-user-avatar-large"
                                              aria-hidden="true">

                                            {{ strtoupper(
                                                substr(
                                                    $navUser->name,
                                                    0,
                                                    1
                                                )
                                            ) }}

                                        </span>

                                    @endif


                                    <div>

                                        <strong>
                                            {{ $navUser->name }}
                                        </strong>

                                        <small>
                                            {{ $navUser->email }}
                                        </small>

                                    </div>

                                </li>


                                <li>
                                    <hr class="dropdown-divider">
                                </li>


                                {{-- Dashboard --}}
                                <li>

                                    <a class="dropdown-item"
                                       href="{{ route('dashboard') }}">

                                        <span aria-hidden="true">

                                            <i class="bi bi-speedometer2"></i>

                                        </span>

                                        @if($navUser->isAdmin())
                                            Admin Dashboard
                                        @else
                                            Dashboard
                                        @endif

                                    </a>

                                </li>


                                {{-- =================================================
                                     ADMIN SETTINGS
                                ================================================== --}}

                                @if($navUser->isAdmin())


                                    {{-- SMTP Settings --}}
                                    <li>

                                        <a class="dropdown-item"
                                           href="{{ route(
                                               'admin.settings.smtp.edit'
                                           ) }}">

                                            <span aria-hidden="true">

                                                <i class="bi bi-envelope-at"></i>

                                            </span>

                                            SMTP Settings

                                        </a>

                                    </li>


                                    {{-- Branding Settings --}}
                                    <li>

                                        <a class="dropdown-item"
                                           href="{{ route(
                                               'admin.settings.branding.edit'
                                           ) }}">

                                            <span aria-hidden="true">

                                                <i class="bi bi-palette"></i>

                                            </span>

                                            Branding Settings

                                        </a>

                                    </li>


                                    {{-- SEO Settings --}}
                                    <li>

                                        <a class="dropdown-item"
                                           href="{{ route(
                                               'admin.settings.seo.edit'
                                           ) }}">

                                            <span aria-hidden="true">

                                                <i class="bi bi-search"></i>

                                            </span>

                                            SEO Settings

                                        </a>

                                    </li>


                                @endif


                                {{-- Profile --}}
                                <li>

                                    <a class="dropdown-item"
                                       href="{{ route('profile.show') }}">

                                        <span aria-hidden="true">

                                            <i class="bi bi-person-circle"></i>

                                        </span>

                                        My Profile

                                    </a>

                                </li>


                                {{-- Projects --}}
                                <li>

                                    <a class="dropdown-item"
                                       href="{{ route('projects.index') }}">

                                        <span aria-hidden="true">

                                            <i class="bi bi-kanban"></i>

                                        </span>

                                        My Projects

                                    </a>

                                </li>


                                {{-- Project Invitations --}}
                                <li>

                                    <a class="dropdown-item"
                                       href="{{ route(
                                           'projects.invitations'
                                       ) }}">

                                        <span aria-hidden="true">

                                            <i class="bi bi-person-plus"></i>

                                        </span>

                                        Project Invitations

                                    </a>

                                </li>


                                {{-- Applications --}}
                                <li>

                                    <a class="dropdown-item"
                                       href="{{ route(
                                           'applications.mine'
                                       ) }}">

                                        <span aria-hidden="true">

                                            <i class="bi bi-file-earmark-person"></i>

                                        </span>

                                        My Applications

                                    </a>

                                </li>


                                {{-- Events --}}
                                <li>

                                    <a class="dropdown-item"
                                       href="{{ route('events.my') }}">

                                        <span aria-hidden="true">

                                            <i class="bi bi-calendar-check"></i>

                                        </span>

                                        My Events

                                    </a>

                                </li>


                                {{-- Consulting --}}
                                <li>

                                    <a class="dropdown-item"
                                       href="{{ route(
                                           'consultations.index'
                                       ) }}">

                                        <span aria-hidden="true">

                                            <i class="bi bi-person-workspace"></i>

                                        </span>

                                        My Consultations

                                    </a>

                                </li>


                                {{-- Newsletter --}}
                                <li>

                                    <a class="dropdown-item"
                                       href="{{ route(
                                           'newsletter.index'
                                       ) }}">

                                        <span aria-hidden="true">

                                            <i class="bi bi-envelope-paper"></i>

                                        </span>

                                        Newsletter

                                    </a>

                                </li>


                                {{-- Notifications --}}
                                <li>

                                    <a class="dropdown-item
                                              d-flex
                                              justify-content-between
                                              align-items-center
                                              gap-2"
                                       href="{{ route(
                                           'notifications.index'
                                       ) }}">

                                        <div class="d-flex
                                                    align-items-center
                                                    gap-2">

                                            <span class="d-inline-flex
                                                         align-items-center
                                                         justify-content-center"
                                                  aria-hidden="true">

                                                <i class="bi bi-bell"></i>

                                            </span>

                                            <span>
                                                Notifications
                                            </span>

                                        </div>


                                        @if($navUnreadCount > 0)

                                            <span class="badge
                                                         text-bg-danger">

                                                {{
                                                    $navUnreadCount > 99
                                                        ? '99+'
                                                        : $navUnreadCount
                                                }}

                                            </span>

                                        @endif

                                    </a>

                                </li>


                                <li>
                                    <hr class="dropdown-divider">
                                </li>


                                {{-- Logout --}}
                                <li>

                                    <form method="POST"
                                          action="{{ route('logout') }}">

                                        @csrf


                                        <button type="submit"
                                                class="dropdown-item
                                                       aq-logout-item">

                                            <span aria-hidden="true">

                                                <i class="bi bi-box-arrow-right"></i>

                                            </span>

                                            Sign Out

                                        </button>

                                    </form>

                                </li>

                            </ul>

                        </div>

                    @endguest

                </div>

            </div>

        </div>

    </nav>


    {{-- =====================================================
         MAIN CONTENT
    ====================================================== --}}

    <main id="main-content"
          tabindex="-1">


        @if(session('success'))

            <div class="container mt-4">

                <div class="alert
                            alert-success
                            alert-dismissible
                            fade show"
                     role="alert">

                    <i class="bi bi-check-circle me-1"
                       aria-hidden="true"></i>

                    {{ session('success') }}


                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Close">
                    </button>

                </div>

            </div>

        @endif


        @yield('content')

    </main>


    {{-- =====================================================
         FOOTER
    ====================================================== --}}

    <footer class="aq-footer">

        <div class="container">

            <div class="aq-footer-main">

                <div class="row g-5">


                    {{-- Brand --}}
                    <div class="col-lg-4 col-md-12">

                        <a href="{{ route('home') }}"
                           class="aq-footer-logo">

                            @if($brandingSetting?->logo_path)

                                <img
                                    src="{{
                                        asset(
                                            'storage/' .
                                            $brandingSetting->logo_path
                                        )
                                    }}?v={{
                                        $brandingSetting?->updated_at?->timestamp ?? 1
                                    }}"
                                    class="aq-footer-logo-image"
                                    alt="AQDesk"
                                >

                            @else

                                AQ<span>Desk</span>

                            @endif

                        </a>


                        <p class="aq-footer-description">

                            A community-driven platform for
                            knowledge sharing, collaboration,
                            learning and professional growth.

                        </p>


                        <div class="aq-footer-tagline">

                            <span>

                                <i class="bi bi-lightbulb me-1"
                                   aria-hidden="true"></i>

                                Knowledge

                            </span>

                            <span class="aq-footer-dot"
                                  aria-hidden="true">
                            </span>

                            <span>

                                <i class="bi bi-people me-1"
                                   aria-hidden="true"></i>

                                Collaboration

                            </span>

                            <span class="aq-footer-dot"
                                  aria-hidden="true">
                            </span>

                            <span>

                                <i class="bi bi-graph-up-arrow me-1"
                                   aria-hidden="true"></i>

                                Growth

                            </span>

                        </div>

                    </div>


                    {{-- Explore --}}
                    <div class="col-6 col-md-4 col-lg-2">

                        <h2 class="aq-footer-heading">

                            <i class="bi bi-compass me-1"
                               aria-hidden="true"></i>

                            Explore

                        </h2>


                        <ul class="aq-footer-links">

                            <li>
                                <a href="{{ route('questions.index') }}">
                                    Questions
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('events.index') }}">
                                    Events & Webinars
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('podcasts.index') }}">
                                    Podcasts
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('opportunities.index') }}">
                                    Opportunities
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('announcements.index') }}">
                                    Announcements
                                </a>
                            </li>

                        </ul>

                    </div>


                    {{-- AQDesk Links --}}
                    <div class="col-6 col-md-4 col-lg-2">

                        <h2 class="aq-footer-heading">

                            <i class="bi bi-info-circle me-1"
                               aria-hidden="true"></i>

                            AQDesk

                        </h2>


                        <ul class="aq-footer-links">

                            <li>
                                <a href="{{ route('about') }}">
                                    About Us
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('how-it-works') }}">
                                    How It Works
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('faqs') }}">
                                    FAQs
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('contact') }}">
                                    Contact Us
                                </a>
                            </li>


                            @auth

                                <li>

                                    <a href="{{ route(
                                            'newsletter.index'
                                        ) }}">

                                        Newsletter

                                    </a>

                                </li>

                            @endauth

                        </ul>

                    </div>


                    {{-- Member Area --}}
                    <div class="col-12 col-md-4 col-lg-4">

                        <div class="aq-footer-member-card">


                            @guest

                                <h2 class="aq-footer-member-title">

                                    <i class="bi bi-people me-1"
                                       aria-hidden="true"></i>

                                    Join the AQDesk Community

                                </h2>


                                <p>

                                    Create your account to ask
                                    questions, collaborate on projects
                                    and discover new opportunities.

                                </p>


                                <div class="d-flex
                                            flex-wrap
                                            gap-2">


                                    <a href="{{ route('register') }}"
                                       class="btn
                                              aq-footer-primary-btn">

                                        <i class="bi bi-person-plus me-1"
                                           aria-hidden="true"></i>

                                        Create Account

                                    </a>


                                    <a href="{{ route('login') }}"
                                       class="btn
                                              aq-footer-outline-btn">

                                        <i class="bi bi-box-arrow-in-right me-1"
                                           aria-hidden="true"></i>

                                        Sign In

                                    </a>

                                </div>


                            @else

                                <h2 class="aq-footer-member-title">

                                    <i class="bi bi-person-circle me-1"
                                       aria-hidden="true"></i>

                                    Your AQDesk

                                </h2>


                                <p>

                                    Continue learning, sharing and
                                    collaborating with the community.

                                </p>


                                <div class="aq-footer-member-links">


                                    <a href="{{ route('dashboard') }}">

                                        <i class="bi bi-speedometer2 me-1"
                                           aria-hidden="true"></i>

                                        Dashboard

                                    </a>


                                    <a href="{{ route(
                                            'projects.index'
                                        ) }}">

                                        <i class="bi bi-kanban me-1"
                                           aria-hidden="true"></i>

                                        Projects

                                    </a>


                                    <a href="{{ route(
                                            'consultations.index'
                                        ) }}">

                                        <i class="bi bi-person-workspace me-1"
                                           aria-hidden="true"></i>

                                        Consulting

                                    </a>

                                </div>

                            @endguest

                        </div>

                    </div>

                </div>

            </div>


            {{-- Footer Bottom --}}
            <div class="aq-footer-bottom">

                <div>

                    © {{ date('Y') }}
                    {{ $globalSiteName }}.
                    All rights reserved.

                </div>


                <div class="aq-footer-legal-links">

                    <a href="{{ route('privacy') }}">

                        <i class="bi bi-shield-check me-1"
                           aria-hidden="true"></i>

                        Privacy Policy

                    </a>


                    <span class="footer-link-separator"
                          aria-hidden="true">

                        <i class="bi bi-dot"></i>

                    </span>


                    <a href="{{ route('terms') }}">

                        <i class="bi bi-file-earmark-text me-1"
                           aria-hidden="true"></i>

                        Terms & Conditions

                    </a>


                    <span class="footer-link-separator"
                          aria-hidden="true">

                        <i class="bi bi-dot"></i>

                    </span>


                    <a href="{{ route('contact') }}">

                        <i class="bi bi-envelope me-1"
                           aria-hidden="true"></i>

                        Contact

                    </a>

                </div>

            </div>

        </div>

    </footer>


</body>

</html>