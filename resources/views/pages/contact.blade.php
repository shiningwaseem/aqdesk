@extends('layouts.app')

@section('title', 'Contact Us - AQDesk')

@section(
    'meta_description',
    'Contact the AQDesk team for questions, support, feedback or assistance with using the knowledge-sharing and collaboration platform.'
)

@section('content')

{{-- =========================================================
     PAGE HERO
========================================================= --}}

<section class="public-page-hero contact-page-hero">

    <div class="container">

        <x-breadcrumbs
            :items="[
                [
                    'label' => 'Home',
                    'url' => route('home')
                ],
                [
                    'label' => 'Contact Us'
                ]
            ]"
        />


        <div class="row justify-content-center text-center">

            <div class="col-lg-8">

                <div class="public-hero-icon"
                     aria-hidden="true">

                    <i class="bi bi-envelope-paper"></i>

                </div>


                <span class="hero-label">

                    <i class="bi bi-headset me-1"
                       aria-hidden="true"></i>

                    Contact AQDesk

                </span>


                <h1 class="display-5 fw-bold mt-3 mb-3">
                    How Can We Help?
                </h1>


                <p class="lead text-muted mb-0">

                    Have a question, suggestion or need
                    support using AQDesk? Send us a message
                    and our team will review your enquiry.

                </p>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
     CONTACT SECTION
========================================================= --}}

<section class="contact-section">

    <div class="container">

        <div class="row g-4 g-lg-5">

            {{-- =================================================
                 LEFT SIDE
            ================================================== --}}

            <div class="col-lg-5">

                <div class="contact-info-card">

                    <span class="section-kicker">

                        <i class="bi bi-chat-dots me-1"
                           aria-hidden="true"></i>

                        Get in Touch

                    </span>


                    <h2 class="section-heading">
                        We'd Like to Hear From You
                    </h2>


                    <p class="text-muted">

                        Whether you have a question about
                        AQDesk features, need account support
                        or simply want to provide feedback,
                        you can contact us using the form.

                    </p>


                    <div class="contact-help-list">

                        {{-- Platform Support --}}
                        <div class="contact-help-item
                                    contact-help-item-modern">

                            <div class="contact-help-icon
                                        contact-help-icon-modern"
                                 aria-hidden="true">

                                <i class="bi bi-headset"></i>

                            </div>


                            <div>

                                <h3 class="h6 fw-bold mb-1">
                                    Platform Support
                                </h3>


                                <p class="text-muted mb-0">

                                    Get help with your AQDesk
                                    account and platform features.

                                </p>

                            </div>

                        </div>


                        {{-- Community Questions --}}
                        <div class="contact-help-item
                                    contact-help-item-modern">

                            <div class="contact-help-icon
                                        contact-help-icon-modern"
                                 aria-hidden="true">

                                <i class="bi bi-chat-square-text"></i>

                            </div>


                            <div>

                                <h3 class="h6 fw-bold mb-1">
                                    Community Questions
                                </h3>


                                <p class="text-muted mb-0">

                                    Ask about questions, projects,
                                    events or opportunities.

                                </p>

                            </div>

                        </div>


                        {{-- Feedback --}}
                        <div class="contact-help-item
                                    contact-help-item-modern">

                            <div class="contact-help-icon
                                        contact-help-icon-modern"
                                 aria-hidden="true">

                                <i class="bi bi-chat-heart"></i>

                            </div>


                            <div>

                                <h3 class="h6 fw-bold mb-1">
                                    Feedback
                                </h3>


                                <p class="text-muted mb-0">

                                    Share suggestions that could
                                    improve the AQDesk community.

                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         RESPONSE BOX
                    ================================================== --}}

                    <div class="contact-response-box
                                contact-response-box-modern">

                        <span class="contact-response-icon"
                              aria-hidden="true">

                            <i class="bi bi-shield-check"></i>

                        </span>


                        <div>

                            <strong>
                                AQDesk Community Support
                            </strong>


                            <p class="mb-0 mt-1">

                                Messages are reviewed through
                                the AQDesk administration system.

                            </p>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 CONTACT FORM
            ================================================== --}}

            <div class="col-lg-7">

                <div class="contact-form-card">

                    <div class="contact-form-heading mb-4">

                        <span class="contact-form-heading-icon"
                              aria-hidden="true">

                            <i class="bi bi-send"></i>

                        </span>


                        <div>

                            <h2 class="h3 fw-bold mb-2">
                                Send Us a Message
                            </h2>


                            <p class="text-muted mb-0">

                                Complete the form below and provide
                                as much detail as possible.

                            </p>

                        </div>

                    </div>


                    {{-- =================================================
                         SUCCESS
                    ================================================== --}}

                    @if(session('success'))

                        <div class="alert
                                    alert-success
                                    contact-alert"
                             role="alert">

                            <i class="bi bi-check-circle-fill"
                               aria-hidden="true"></i>


                            <div>
                                {{ session('success') }}
                            </div>

                        </div>

                    @endif


                    {{-- =================================================
                         VALIDATION
                    ================================================== --}}

                    @if($errors->any())

                        <div class="alert
                                    alert-danger
                                    contact-alert"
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


                    <form method="POST"
                          action="{{ route('contact.store') }}">

                        @csrf


                        {{-- =================================================
                             HONEYPOT
                        ================================================== --}}

                        <div class="contact-honeypot"
                             aria-hidden="true">

                            <label for="website">
                                Website
                            </label>


                            <input type="text"
                                   name="website"
                                   id="website"
                                   tabindex="-1"
                                   autocomplete="off">

                        </div>


                        <div class="row g-3">

                            {{-- =================================================
                                 NAME
                            ================================================== --}}

                            <div class="col-md-6">

                                <label for="name"
                                       class="form-label">

                                    <i class="bi bi-person me-1"
                                       aria-hidden="true"></i>

                                    Your Name

                                    <span class="text-danger">*</span>

                                </label>


                                <input type="text"
                                       name="name"
                                       id="name"
                                       class="form-control
                                              @error('name') is-invalid @enderror"
                                       value="{{ old(
                                           'name',
                                           auth()->user()?->name
                                       ) }}"
                                       placeholder="Enter your name"
                                       maxlength="100"
                                       autocomplete="name"
                                       required>

                            </div>


                            {{-- =================================================
                                 EMAIL
                            ================================================== --}}

                            <div class="col-md-6">

                                <label for="email"
                                       class="form-label">

                                    <i class="bi bi-envelope me-1"
                                       aria-hidden="true"></i>

                                    Email Address

                                    <span class="text-danger">*</span>

                                </label>


                                <input type="email"
                                       name="email"
                                       id="email"
                                       class="form-control
                                              @error('email') is-invalid @enderror"
                                       value="{{ old(
                                           'email',
                                           auth()->user()?->email
                                       ) }}"
                                       placeholder="you@example.com"
                                       maxlength="255"
                                       autocomplete="email"
                                       required>

                            </div>


                            {{-- =================================================
                                 SUBJECT
                            ================================================== --}}

                            <div class="col-12">

                                <label for="subject"
                                       class="form-label">

                                    <i class="bi bi-chat-left-text me-1"
                                       aria-hidden="true"></i>

                                    Subject

                                    <span class="text-danger">*</span>

                                </label>


                                <input type="text"
                                       name="subject"
                                       id="subject"
                                       class="form-control
                                              @error('subject') is-invalid @enderror"
                                       value="{{ old('subject') }}"
                                       placeholder="What would you like to contact us about?"
                                       maxlength="255"
                                       required>

                            </div>


                            {{-- =================================================
                                 MESSAGE
                            ================================================== --}}

                            <div class="col-12">

                                <label for="message"
                                       class="form-label">

                                    <i class="bi bi-card-text me-1"
                                       aria-hidden="true"></i>

                                    Message

                                    <span class="text-danger">*</span>

                                </label>


                                <textarea name="message"
                                          id="message"
                                          class="form-control
                                                 @error('message') is-invalid @enderror"
                                          rows="7"
                                          maxlength="5000"
                                          placeholder="Please provide details about your enquiry..."
                                          required>{{ old('message') }}</textarea>


                                <div class="form-text">

                                    <i class="bi bi-info-circle me-1"
                                       aria-hidden="true"></i>

                                    Minimum 20 characters.

                                </div>

                            </div>


                            {{-- =================================================
                                 SUBMIT
                            ================================================== --}}

                            <div class="col-12 mt-4">

                                <button type="submit"
                                        class="btn
                                               btn-aq-primary
                                               px-4">

                                    <i class="bi bi-send me-1"
                                       aria-hidden="true"></i>

                                    Send Message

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