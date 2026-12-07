@extends('layouts.app')

@section('title', 'Newsletter - AQDesk')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-8">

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
                            'label' => 'Newsletter'
                        ]
                    ]"
                />


                {{-- =====================================================
                     PAGE HEADER
                ====================================================== --}}

                <x-page-header
                    kicker="Stay Updated"
                    title="AQDesk Newsletter"
                    description="Manage your newsletter subscription and stay informed about AQDesk community updates, announcements and educational news."
                />


                {{-- =====================================================
                     VALIDATION ERRORS
                ====================================================== --}}

                @if($errors->any())

                    <div class="alert alert-danger"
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


                {{-- =====================================================
                     NEWSLETTER CARD
                ====================================================== --}}

                <div class="dashboard-card">

                    {{-- =================================================
                         ACCOUNT EMAIL
                    ================================================== --}}

                    <div class="newsletter-email-box
                                newsletter-email-box-modern
                                mb-4">

                        <div class="newsletter-email-icon
                                    newsletter-email-icon-modern"
                             aria-hidden="true">

                            <i class="bi bi-envelope-at"></i>

                        </div>


                        <div>

                            <div class="small
                                        text-muted
                                        mb-1">

                                <i class="bi bi-person-check me-1"
                                   aria-hidden="true"></i>

                                Subscription Email

                            </div>


                            <strong class="newsletter-account-email">

                                {{ auth()->user()->email }}

                            </strong>


                            <div class="small
                                        text-muted
                                        mt-1">

                                AQDesk uses the email address
                                associated with your account.

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         ACTIVE SUBSCRIPTION
                    ================================================== --}}

                    @if(
                        $subscription
                        &&
                        $subscription->is_active
                    )

                        <div class="newsletter-status-box
                                    newsletter-active
                                    newsletter-status-modern
                                    mb-4">

                            <div class="newsletter-status-icon
                                        newsletter-status-icon-active"
                                 aria-hidden="true">

                                <i class="bi bi-check-circle-fill"></i>

                            </div>


                            <div>

                                <h2 class="h5 fw-bold mb-1">
                                    Newsletter Active
                                </h2>


                                <p class="mb-0">

                                    You are currently subscribed
                                    to the AQDesk newsletter and
                                    can receive community updates,
                                    announcements and educational news.

                                </p>


                                @if($subscription->subscribed_at)

                                    <div class="newsletter-status-date">

                                        <i class="bi bi-calendar-check"
                                           aria-hidden="true"></i>

                                        <span>

                                            Subscribed on

                                            <strong>

                                                {{ $subscription
                                                    ->subscribed_at
                                                    ->format(
                                                        'd M Y H:i'
                                                    )
                                                }}

                                            </strong>

                                        </span>

                                    </div>

                                @endif

                            </div>

                        </div>


                        {{-- =============================================
                             UNSUBSCRIBE AREA
                        ============================================== --}}

                        <div class="newsletter-action-area
                                    newsletter-action-area-modern">

                            <div class="newsletter-action-copy">

                                <span class="newsletter-action-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-envelope-dash"></i>

                                </span>


                                <div>

                                    <strong>
                                        Want to stop receiving updates?
                                    </strong>


                                    <p class="text-muted
                                              small
                                              mb-0
                                              mt-1">

                                        You can unsubscribe now
                                        and subscribe again at
                                        any time.

                                    </p>

                                </div>

                            </div>


                            <form method="POST"
                                  action="{{ route(
                                      'newsletter.unsubscribe'
                                  ) }}">

                                @csrf
                                @method('PATCH')


                                <button type="submit"
                                        class="btn
                                               btn-outline-danger"
                                        onclick="return confirm(
                                            'Are you sure you want to unsubscribe from the AQDesk newsletter?'
                                        )">

                                    <i class="bi bi-envelope-x me-1"
                                       aria-hidden="true"></i>

                                    Unsubscribe

                                </button>

                            </form>

                        </div>


                    {{-- =================================================
                         INACTIVE / NOT SUBSCRIBED
                    ================================================== --}}

                    @else

                        <div class="newsletter-status-box
                                    newsletter-inactive
                                    newsletter-status-modern
                                    mb-4">

                            <div class="newsletter-status-icon
                                        newsletter-status-icon-inactive"
                                 aria-hidden="true">

                                <i class="bi bi-envelope"></i>

                            </div>


                            <div>

                                <h2 class="h5 fw-bold mb-1">

                                    @if($subscription)

                                        Newsletter Inactive

                                    @else

                                        Not Subscribed

                                    @endif

                                </h2>


                                <p class="mb-0">

                                    Subscribe to receive AQDesk
                                    announcements, educational
                                    updates and community news.

                                </p>


                                @if(
                                    $subscription
                                    &&
                                    $subscription->unsubscribed_at
                                )

                                    <div class="newsletter-status-date">

                                        <i class="bi bi-calendar-x"
                                           aria-hidden="true"></i>

                                        <span>

                                            Unsubscribed on

                                            <strong>

                                                {{ $subscription
                                                    ->unsubscribed_at
                                                    ->format(
                                                        'd M Y H:i'
                                                    )
                                                }}

                                            </strong>

                                        </span>

                                    </div>

                                @endif

                            </div>

                        </div>


                        {{-- =============================================
                             NEWSLETTER BENEFITS
                        ============================================== --}}

                        <div class="newsletter-benefits
                                    newsletter-benefits-modern
                                    mb-4">

                            {{-- Announcements --}}
                            <div class="newsletter-benefit">

                                <span class="newsletter-benefit-icon
                                             newsletter-benefit-announcements"
                                      aria-hidden="true">

                                    <i class="bi bi-megaphone"></i>

                                </span>


                                <div>

                                    <strong>
                                        Announcements
                                    </strong>

                                    <small>
                                        Important AQDesk platform
                                        and community updates.
                                    </small>

                                </div>

                            </div>


                            {{-- Educational Updates --}}
                            <div class="newsletter-benefit">

                                <span class="newsletter-benefit-icon
                                             newsletter-benefit-learning"
                                      aria-hidden="true">

                                    <i class="bi bi-mortarboard"></i>

                                </span>


                                <div>

                                    <strong>
                                        Educational Updates
                                    </strong>

                                    <small>
                                        New events, webinars and
                                        learning content.
                                    </small>

                                </div>

                            </div>


                            {{-- Community News --}}
                            <div class="newsletter-benefit">

                                <span class="newsletter-benefit-icon
                                             newsletter-benefit-community"
                                      aria-hidden="true">

                                    <i class="bi bi-people"></i>

                                </span>


                                <div>

                                    <strong>
                                        Community News
                                    </strong>

                                    <small>
                                        Stay informed about AQDesk
                                        community activity.
                                    </small>

                                </div>

                            </div>

                        </div>


                        {{-- =============================================
                             SUBSCRIBE ACTION
                        ============================================== --}}

                        <div class="newsletter-subscribe-area">

                            <div>

                                <strong>
                                    Stay connected with AQDesk
                                </strong>

                                <p class="text-muted
                                          small
                                          mb-0
                                          mt-1">

                                    Subscribe using your account
                                    email and keep up with important
                                    platform updates.

                                </p>

                            </div>


                            <form method="POST"
                                  action="{{ route(
                                      'newsletter.subscribe'
                                  ) }}">

                                @csrf


                                <button type="submit"
                                        class="btn
                                               btn-aq-primary
                                               px-4">

                                    @if($subscription)

                                        <i class="bi bi-arrow-repeat me-1"
                                           aria-hidden="true"></i>

                                        Subscribe Again

                                    @else

                                        <i class="bi bi-envelope-check me-1"
                                           aria-hidden="true"></i>

                                        Subscribe to Newsletter

                                    @endif

                                </button>

                            </form>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</section>

@endsection