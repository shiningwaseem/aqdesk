@extends('layouts.app')

@section('title', 'Administrator Dashboard - AQDesk')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        {{-- =====================================================
             ADMIN HEADER
        ====================================================== --}}
        <div class="dashboard-header
                    d-flex flex-column flex-md-row
                    justify-content-between
                    align-items-md-center gap-3">

            <div>

                <span class="role-badge">
                    <i class="bi bi-shield-lock me-1"
                       aria-hidden="true"></i>
                    Administrator
                </span>

                <h1 class="dashboard-title h2 mt-3 mb-1">
                    <i class="bi bi-speedometer2 me-2"
                       aria-hidden="true"></i>
                    Admin Dashboard
                </h1>

                <p class="dashboard-subtitle mb-0">
                    Welcome, {{ $user->name }}.
                    Manage AQDesk platform activity.
                </p>

            </div>


            <a href="{{ route(
                    'admin.contact-messages.index'
                ) }}"
               class="btn btn-aq-outline">

                <i class="bi bi-envelope me-1"
                   aria-hidden="true"></i>

                Contact Messages

                @if($stats['new_contact_messages'] > 0)

                    <span class="badge
                                 text-bg-danger
                                 ms-1">

                        {{
                            $stats['new_contact_messages'] > 99
                                ? '99+'
                                : $stats['new_contact_messages']
                        }}

                    </span>

                @endif

            </a>

        </div>


        {{-- =====================================================
             DASHBOARD STATISTICS
        ====================================================== --}}
        <div class="row g-4 mb-5">


            {{-- Users --}}
            <div class="col-sm-6 col-lg-4 col-xl-2">

                <div class="stat-card
                            admin-stat-card
                            h-100">

                    <div class="admin-stat-card-head">

                        <div class="admin-stat-icon">
                            <i class="bi bi-people"
                               aria-hidden="true"></i>
                        </div>

                        <div class="stat-label">
                            Total Users
                        </div>

                    </div>

                    <div class="stat-value">
                        {{ $stats['users'] }}
                    </div>

                </div>

            </div>


            {{-- Questions --}}
            <div class="col-sm-6 col-lg-4 col-xl-2">

                <div class="stat-card
                            admin-stat-card
                            h-100">

                    <div class="admin-stat-card-head">

                        <div class="admin-stat-icon">
                            <i class="bi bi-question-circle"
                               aria-hidden="true"></i>
                        </div>

                        <div class="stat-label">
                            Questions
                        </div>

                    </div>

                    <div class="stat-value">
                        {{ $stats['questions'] }}
                    </div>

                </div>

            </div>


            {{-- Answers --}}
            <div class="col-sm-6 col-lg-4 col-xl-2">

                <div class="stat-card
                            admin-stat-card
                            h-100">

                    <div class="admin-stat-card-head">

                        <div class="admin-stat-icon">
                            <i class="bi bi-chat-left-text"
                               aria-hidden="true"></i>
                        </div>

                        <div class="stat-label">
                            Answers
                        </div>

                    </div>

                    <div class="stat-value">
                        {{ $stats['answers'] }}
                    </div>

                </div>

            </div>


            {{-- Opportunities --}}
            <div class="col-sm-6 col-lg-4 col-xl-2">

                <div class="stat-card
                            admin-stat-card
                            h-100">

                    <div class="admin-stat-card-head">

                        <div class="admin-stat-icon">
                            <i class="bi bi-briefcase"
                               aria-hidden="true"></i>
                        </div>

                        <div class="stat-label">
                            Opportunities
                        </div>

                    </div>

                    <div class="stat-value">
                        {{ $stats['opportunities'] }}
                    </div>

                </div>

            </div>


            {{-- Contact Messages --}}
            <div class="col-sm-6 col-lg-4 col-xl-2">

                <div class="stat-card
                            admin-stat-card
                            h-100">

                    <div class="admin-stat-card-head">

                        <div class="admin-stat-icon">
                            <i class="bi bi-envelope"
                               aria-hidden="true"></i>
                        </div>

                        <div class="stat-label">
                            Contact Messages
                        </div>

                    </div>

                    <div class="stat-value">
                        {{ $stats['contact_messages'] }}
                    </div>

                </div>

            </div>


            {{-- New Messages --}}
            <div class="col-sm-6 col-lg-4 col-xl-2">

                <div class="stat-card
                            admin-stat-card
                            h-100">

                    <div class="admin-stat-card-head">

                        <div class="admin-stat-icon
                                    admin-stat-icon-alert">

                            <i class="bi bi-envelope-exclamation"
                               aria-hidden="true"></i>

                        </div>

                        <div class="stat-label">
                            New Messages
                        </div>

                    </div>

                    <div class="stat-value">
                        {{ $stats['new_contact_messages'] }}
                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             ADMIN MANAGEMENT
        ====================================================== --}}
        <div class="admin-management-section">

            <div class="admin-section-heading">

                <div>

                    <span class="section-kicker">

                        <i class="bi bi-grid me-1"
                           aria-hidden="true"></i>

                        Administration

                    </span>

                    <h2 class="h4 fw-bold mb-1">

                        <i class="bi bi-sliders me-2"
                           aria-hidden="true"></i>

                        Platform Management

                    </h2>

                    <p class="text-muted mb-0">
                        Manage the main administrative areas
                        of the AQDesk platform.
                    </p>

                </div>

            </div>


            <div class="row g-4">


                {{-- User Management --}}
                <div class="col-md-6 col-xl-4">

                    <div class="dashboard-card
                                admin-management-card
                                h-100">

                        <div class="admin-management-card-body">

                            <div class="admin-management-icon">
                                <i class="bi bi-people"
                                   aria-hidden="true"></i>
                            </div>

                            <div class="admin-management-label">
                                Accounts
                            </div>

                            <h3 class="h5 fw-bold">
                                User Management
                            </h3>

                            <p class="text-muted">
                                View, edit, activate and deactivate
                                AQDesk user accounts.
                            </p>

                        </div>


                        <div class="admin-management-actions">

                            <a href="{{ route(
                                    'admin.users.index'
                                ) }}"
                               class="btn btn-aq-primary">

                                <i class="bi bi-people me-1"
                                   aria-hidden="true"></i>

                                Manage Users

                            </a>

                        </div>

                    </div>

                </div>


                {{-- Opportunities --}}
                <div class="col-md-6 col-xl-4">

                    <div class="dashboard-card
                                admin-management-card
                                h-100">

                        <div class="admin-management-card-body">

                            <div class="admin-management-icon">
                                <i class="bi bi-briefcase"
                                   aria-hidden="true"></i>
                            </div>

                            <div class="admin-management-label">
                                Careers
                            </div>

                            <h3 class="h5 fw-bold">
                                Opportunities
                            </h3>

                            <p class="text-muted">
                                Manage jobs and internships
                                available through the AQDesk
                                platform.
                            </p>

                        </div>


                        <div class="admin-management-actions">

                            <a href="{{ route(
                                    'admin.opportunities.index'
                                ) }}"
                               class="btn btn-aq-primary">

                                <i class="bi bi-list-ul me-1"
                                   aria-hidden="true"></i>

                                Manage

                            </a>


                            <a href="{{ route(
                                    'admin.opportunities.create'
                                ) }}"
                               class="btn btn-aq-outline">

                                <i class="bi bi-plus-lg me-1"
                                   aria-hidden="true"></i>

                                Create

                            </a>

                        </div>

                    </div>

                </div>


                {{-- Events & Podcasts --}}
                <div class="col-md-6 col-xl-4">

                    <div class="dashboard-card
                                admin-management-card
                                h-100">

                        <div class="admin-management-card-body">

                            <div class="admin-management-icon">
                                <i class="bi bi-calendar-event"
                                   aria-hidden="true"></i>
                            </div>

                            <div class="admin-management-label">
                                Learning Content
                            </div>

                            <h3 class="h5 fw-bold">
                                Events & Podcasts
                            </h3>

                            <p class="text-muted">
                                Manage events, webinars and
                                educational podcast content.
                            </p>

                        </div>


                        <div class="admin-management-actions">

                            <a href="{{ route(
                                    'admin.events.index'
                                ) }}"
                               class="btn btn-aq-primary">

                                <i class="bi bi-calendar-event me-1"
                                   aria-hidden="true"></i>

                                Events

                            </a>


                            <a href="{{ route(
                                    'admin.podcasts.index'
                                ) }}"
                               class="btn btn-aq-outline">

                                <i class="bi bi-mic me-1"
                                   aria-hidden="true"></i>

                                Podcasts

                            </a>

                        </div>

                    </div>

                </div>


                {{-- Consulting --}}
                <div class="col-md-6 col-xl-4">

                    <div class="dashboard-card
                                admin-management-card
                                h-100">

                        <div class="admin-management-card-body">

                            <div class="admin-management-icon">
                                <i class="bi bi-person-workspace"
                                   aria-hidden="true"></i>
                            </div>

                            <div class="admin-management-label">
                                Services
                            </div>

                            <h3 class="h5 fw-bold">
                                Consulting
                            </h3>

                            <p class="text-muted">
                                Review consultation requests,
                                proposals and client progress.
                            </p>

                        </div>


                        <div class="admin-management-actions">

                            <a href="{{ route(
                                    'admin.consultations.index'
                                ) }}"
                               class="btn btn-aq-primary">

                                <i class="bi bi-journal-check me-1"
                                   aria-hidden="true"></i>

                                Manage Consultations

                            </a>

                        </div>

                    </div>

                </div>


                {{-- Announcements --}}
                <div class="col-md-6 col-xl-4">

                    <div class="dashboard-card
                                admin-management-card
                                h-100">

                        <div class="admin-management-card-body">

                            <div class="admin-management-icon">
                                <i class="bi bi-megaphone"
                                   aria-hidden="true"></i>
                            </div>

                            <div class="admin-management-label">
                                Communication
                            </div>

                            <h3 class="h5 fw-bold">
                                Announcements
                            </h3>

                            <p class="text-muted">
                                Create and publish platform
                                announcements and community
                                updates.
                            </p>

                        </div>


                        <div class="admin-management-actions">

                            <a href="{{ route(
                                    'admin.announcements.index'
                                ) }}"
                               class="btn btn-aq-primary">

                                <i class="bi bi-list-ul me-1"
                                   aria-hidden="true"></i>

                                Manage

                            </a>


                            <a href="{{ route(
                                    'admin.announcements.create'
                                ) }}"
                               class="btn btn-aq-outline">

                                <i class="bi bi-plus-lg me-1"
                                   aria-hidden="true"></i>

                                Create

                            </a>

                        </div>

                    </div>

                </div>


                {{-- Contact Messages --}}
                <div class="col-md-6 col-xl-4">

                    <div class="dashboard-card
                                admin-management-card
                                admin-management-card-contact
                                h-100">

                        <div class="admin-management-card-body">

                            <div class="d-flex
                                        justify-content-between
                                        align-items-start
                                        gap-3">

                                <div class="admin-management-icon">
                                    <i class="bi bi-envelope-paper"
                                       aria-hidden="true"></i>
                                </div>


                                @if(
                                    $stats['new_contact_messages'] > 0
                                )

                                    <span class="badge
                                                 text-bg-danger">

                                        {{
                                            $stats[
                                                'new_contact_messages'
                                            ]
                                        }}
                                        New

                                    </span>

                                @endif

                            </div>


                            <div class="admin-management-label">
                                Support
                            </div>

                            <h3 class="h5 fw-bold">
                                Contact Messages
                            </h3>

                            <p class="text-muted">
                                Review public enquiries and track
                                contact messages through to
                                resolution.
                            </p>

                        </div>


                        <div class="admin-management-actions">

                            <a href="{{ route(
                                    'admin.contact-messages.index'
                                ) }}"
                               class="btn btn-aq-primary">

                                <i class="bi bi-inbox me-1"
                                   aria-hidden="true"></i>

                                Manage Messages

                            </a>


                            @if(
                                $stats['new_contact_messages'] > 0
                            )

                                <a href="{{ route(
                                        'admin.contact-messages.index',
                                        [
                                            'status' => 'new'
                                        ]
                                    ) }}"
                                   class="btn btn-aq-outline">

                                    <i class="bi bi-envelope-exclamation
                                               me-1"
                                       aria-hidden="true"></i>

                                    View New

                                </a>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             ADMIN ANALYTICS
        ====================================================== --}}
        <div class="admin-analytics-section">

            <div class="d-flex
                        flex-column
                        flex-md-row
                        justify-content-between
                        align-items-md-end
                        gap-3
                        mb-4">

                <div>

                    <span class="section-kicker">

                        <i class="bi bi-bar-chart-line me-1"
                           aria-hidden="true"></i>

                        Platform Analytics

                    </span>

                    <h2 class="h4 fw-bold mb-1">

                        <i class="bi bi-graph-up-arrow me-2"
                           aria-hidden="true"></i>

                        AQDesk Performance Overview

                    </h2>

                    <p class="text-muted mb-0">
                        Live statistics generated from the
                        AQDesk database.
                    </p>

                </div>

            </div>


            <div class="row g-4">


                {{-- Platform Overview --}}
                <div class="col-lg-7">

                    <div class="dashboard-card h-100">

                        <div class="admin-chart-heading">

                            <div class="admin-chart-heading-icon">

                                <i class="bi bi-bar-chart"
                                   aria-hidden="true"></i>

                            </div>

                            <div>

                                <h3 class="h5 fw-bold mb-1">
                                    Platform Overview
                                </h3>

                                <p class="small text-muted mb-0">
                                    Current records across the main
                                    AQDesk modules.
                                </p>

                            </div>

                        </div>


                        <div class="admin-chart-container">

                            <canvas
                                id="adminPlatformOverviewChart"
                                data-labels='@json(
                                    $chartData["overview"]["labels"]
                                )'
                                data-values='@json(
                                    $chartData["overview"]["values"]
                                )'
                                role="img"
                                aria-label="Bar chart showing AQDesk users, questions, answers, opportunities and contact messages"
                            >
                                AQDesk platform overview chart.
                            </canvas>

                        </div>

                    </div>

                </div>


                {{-- Published Content --}}
                <div class="col-lg-5">

                    <div class="dashboard-card h-100">

                        <div class="admin-chart-heading">

                            <div class="admin-chart-heading-icon">

                                <i class="bi bi-pie-chart"
                                   aria-hidden="true"></i>

                            </div>

                            <div>

                                <h3 class="h5 fw-bold mb-1">
                                    Published Content
                                </h3>

                                <p class="small text-muted mb-0">
                                    Distribution of public content
                                    currently available on AQDesk.
                                </p>

                            </div>

                        </div>


                        <div class="admin-chart-container
                                    admin-chart-container-doughnut">

                            <canvas
                                id="adminContentDistributionChart"
                                data-labels='@json(
                                    $chartData["distribution"]["labels"]
                                )'
                                data-values='@json(
                                    $chartData["distribution"]["values"]
                                )'
                                role="img"
                                aria-label="Doughnut chart showing published AQDesk content distribution"
                            >
                                AQDesk published content
                                distribution chart.
                            </canvas>

                        </div>

                    </div>

                </div>


                {{-- Platform Growth --}}
                <div class="col-12">

                    <div class="dashboard-card">

                        <div class="admin-chart-heading">

                            <div class="admin-chart-heading-icon">

                                <i class="bi bi-graph-up"
                                   aria-hidden="true"></i>

                            </div>

                            <div>

                                <h3 class="h5 fw-bold mb-1">
                                    Platform Growth
                                </h3>

                                <p class="small text-muted mb-0">
                                    New users and questions created
                                    during the last six months.
                                </p>

                            </div>

                        </div>


                        <div class="admin-chart-container
                                    admin-chart-container-growth">

                            <canvas
                                id="adminGrowthChart"
                                data-labels='@json(
                                    $chartData["growth"]["labels"]
                                )'
                                data-users='@json(
                                    $chartData["growth"]["users"]
                                )'
                                data-questions='@json(
                                    $chartData["growth"]["questions"]
                                )'
                                role="img"
                                aria-label="Line chart showing AQDesk user and question growth during the last six months"
                            >
                                AQDesk six month platform
                                growth chart.
                            </canvas>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection