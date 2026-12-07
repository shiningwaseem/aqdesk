@extends('layouts.app')

@section('title', 'Notifications - AQDesk')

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
                    'label' => 'Notifications'
                ]
            ]"
        />


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <x-page-header
            kicker="Account Updates"
            title="Notifications"
            :description="
                $unreadCount > 0
                    ? 'You have ' . $unreadCount . ' unread ' .
                        ($unreadCount === 1
                            ? 'notification'
                            : 'notifications') .
                        '. Review important AQDesk announcements and account updates.'
                    : 'You are all caught up. Review your AQDesk announcements and previous account updates here.'
            "
        />


        {{-- =====================================================
             NOTIFICATION TOOLBAR
        ====================================================== --}}

        @if($unreadCount > 0)

            <div class="notification-page-toolbar
                        notification-page-toolbar-modern">

                <div class="notification-toolbar-summary">

                    <span class="notification-toolbar-icon"
                          aria-hidden="true">

                        <i class="bi bi-bell-fill"></i>

                    </span>


                    <div>

                        <div class="notification-page-toolbar-text">

                            <strong>
                                {{ $unreadCount }}
                            </strong>

                            unread

                            {{
                                $unreadCount === 1
                                    ? 'notification'
                                    : 'notifications'
                            }}

                        </div>


                        <small class="text-muted">
                            Review your latest AQDesk updates.
                        </small>

                    </div>

                </div>


                <form method="POST"
                      action="{{ route(
                          'notifications.read-all'
                      ) }}">

                    @csrf
                    @method('PATCH')


                    <button type="submit"
                            class="btn btn-aq-outline">

                        <i class="bi bi-check2-all me-1"
                           aria-hidden="true"></i>

                        Mark All as Read

                    </button>

                </form>

            </div>

        @endif


        {{-- =====================================================
             NOTIFICATIONS LIST
        ====================================================== --}}

        @if($notifications->isNotEmpty())

            <div class="dashboard-card
                        notification-list-card
                        p-0
                        overflow-hidden">

                @foreach($notifications as $notification)

                    <article class="
                        notification-item
                        notification-item-modern
                        {{
                            $notification->isUnread()
                                ? 'notification-unread'
                                : ''
                        }}
                    ">

                        {{-- =========================================
                             ICON
                        ========================================== --}}

                        <div class="
                            notification-icon
                            notification-icon-modern
                            {{
                                $notification->type === 'announcement'
                                    ? 'notification-icon-announcement'
                                    : ''
                            }}
                        "
                             aria-hidden="true">

                            @if(
                                $notification->type
                                === 'announcement'
                            )

                                <i class="bi bi-megaphone-fill"></i>

                            @else

                                <i class="bi bi-bell-fill"></i>

                            @endif

                        </div>


                        {{-- =========================================
                             CONTENT
                        ========================================== --}}

                        <div class="flex-grow-1
                                    notification-content">

                            {{-- Title / Badge --}}
                            <div class="d-flex
                                        justify-content-between
                                        align-items-start
                                        flex-wrap
                                        gap-2">

                                <h2 class="h6 fw-bold mb-1">

                                    {{ $notification->title }}

                                </h2>


                                @if($notification->isUnread())

                                    <span class="
                                        notification-unread-badge
                                        notification-unread-badge-modern
                                    ">

                                        <i class="bi bi-circle-fill"
                                           aria-hidden="true"></i>

                                        New

                                    </span>

                                @else

                                    <span class="notification-read-state">

                                        <i class="bi bi-check2"
                                           aria-hidden="true"></i>

                                        Read

                                    </span>

                                @endif

                            </div>


                            {{-- Message --}}
                            <p class="text-muted
                                      notification-message
                                      mb-2">

                                {{ $notification->message }}

                            </p>


                            {{-- Meta --}}
                            <div class="notification-meta">

                                <span>

                                    <i class="bi bi-clock"
                                       aria-hidden="true"></i>

                                    {{ $notification
                                        ->created_at
                                        ->diffForHumans()
                                    }}

                                </span>


                                <span>

                                    @if(
                                        $notification->type
                                        === 'announcement'
                                    )

                                        <i class="bi bi-megaphone"
                                           aria-hidden="true"></i>

                                        Announcement

                                    @else

                                        <i class="bi bi-info-circle"
                                           aria-hidden="true"></i>

                                        Account Update

                                    @endif

                                </span>

                            </div>


                            {{-- =========================================
                                 ACTIONS
                            ========================================== --}}

                            <div class="notification-actions">

                                {{-- Open --}}
                                @if($notification->url)

                                    <form method="POST"
                                          action="{{ route(
                                              'notifications.open',
                                              $notification
                                          ) }}">

                                        @csrf


                                        <button type="submit"
                                                class="btn
                                                       btn-aq-primary
                                                       btn-sm">

                                            <i class="bi bi-box-arrow-up-right me-1"
                                               aria-hidden="true"></i>

                                            Open

                                        </button>

                                    </form>

                                @endif


                                {{-- Mark Read --}}
                                @if($notification->isUnread())

                                    <form method="POST"
                                          action="{{ route(
                                              'notifications.read',
                                              $notification
                                          ) }}">

                                        @csrf
                                        @method('PATCH')


                                        <button type="submit"
                                                class="btn
                                                       btn-aq-outline
                                                       btn-sm">

                                            <i class="bi bi-check2 me-1"
                                               aria-hidden="true"></i>

                                            Mark as Read

                                        </button>

                                    </form>

                                @endif

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>


        @else

            {{-- =================================================
                 EMPTY STATE
            ================================================== --}}

            <div class="dashboard-card
                        text-center
                        py-5">

                <div class="notification-empty-icon"
                     aria-hidden="true">

                    <i class="bi bi-bell-slash"></i>

                </div>


                <h2 class="h5 fw-bold mb-2">
                    You're All Caught Up
                </h2>


                <p class="text-muted mb-4">

                    You currently have no notifications.
                    Important AQDesk updates and announcements
                    will appear here.

                </p>


                <a href="{{ route('announcements.index') }}"
                   class="btn btn-aq-primary">

                    <i class="bi bi-megaphone me-1"
                       aria-hidden="true"></i>

                    View Announcements

                </a>

            </div>

        @endif


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}

        @if($notifications->hasPages())

            <div class="mt-4">

                {{ $notifications->links() }}

            </div>

        @endif

    </div>

</section>

@endsection