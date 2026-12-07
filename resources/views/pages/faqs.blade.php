@extends('layouts.app')

@section('title', 'Frequently Asked Questions - AQDesk')

@section(
    'meta_description',
    'Find answers to frequently asked questions about AQDesk accounts, community features, projects, events, opportunities and platform usage.'
)

@section('content')

{{-- =========================================================
     PAGE HERO
========================================================= --}}

<section class="public-page-hero">

    <div class="container">

        <x-breadcrumbs
            :items="[
                [
                    'label' => 'Home',
                    'url' => route('home')
                ],
                [
                    'label' => 'FAQs'
                ]
            ]"
        />


        <div class="row justify-content-center text-center">

            <div class="col-lg-8">

                <div class="public-hero-icon"
                     aria-hidden="true">

                    <i class="bi bi-question-circle"></i>

                </div>


                <span class="hero-label">

                    <i class="bi bi-chat-square-dots me-1"
                       aria-hidden="true"></i>

                    FAQs

                </span>


                <h1 class="display-5 fw-bold mt-3 mb-3">

                    Frequently Asked Questions

                </h1>


                <p class="lead text-muted mb-0">

                    Find answers to common questions
                    about using the AQDesk platform.

                </p>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
     FAQ CONTENT
========================================================= --}}

<section class="public-content-section">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-9">

                <div class="faq-section-intro mb-4">

                    <span class="faq-section-intro-icon"
                          aria-hidden="true">

                        <i class="bi bi-lightbulb"></i>

                    </span>


                    <div>

                        <h2 class="h5 fw-bold mb-1">
                            AQDesk Help & Information
                        </h2>


                        <p class="text-muted mb-0">

                            Select a question below to view
                            more information about AQDesk.

                        </p>

                    </div>

                </div>


                <div class="accordion
                            aq-faq-accordion"
                     id="aqdeskFaqs">


                    {{-- =================================================
                         FAQ 1
                    ================================================== --}}

                    <div class="accordion-item">

                        <h2 class="accordion-header">

                            <button class="accordion-button"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqOne"
                                    aria-expanded="true"
                                    aria-controls="faqOne">

                                <span class="faq-question-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-info-circle"></i>

                                </span>

                                <span>
                                    What is AQDesk?
                                </span>

                            </button>

                        </h2>


                        <div id="faqOne"
                             class="accordion-collapse collapse show"
                             data-bs-parent="#aqdeskFaqs">

                            <div class="accordion-body">

                                AQDesk is a community and
                                knowledge-sharing platform
                                designed for students,
                                educators, researchers and
                                professionals.

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         FAQ 2
                    ================================================== --}}

                    <div class="accordion-item">

                        <h2 class="accordion-header">

                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqTwo"
                                    aria-expanded="false"
                                    aria-controls="faqTwo">

                                <span class="faq-question-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-chat-square-text"></i>

                                </span>

                                <span>
                                    Can I ask and answer questions?
                                </span>

                            </button>

                        </h2>


                        <div id="faqTwo"
                             class="accordion-collapse collapse"
                             data-bs-parent="#aqdeskFaqs">

                            <div class="accordion-body">

                                Yes. Registered users can
                                ask questions, add categories
                                and tags, post answers and
                                upvote useful answers.

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         FAQ 3
                    ================================================== --}}

                    <div class="accordion-item">

                        <h2 class="accordion-header">

                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqThree"
                                    aria-expanded="false"
                                    aria-controls="faqThree">

                                <span class="faq-question-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-people"></i>

                                </span>

                                <span>
                                    Can users collaborate on projects?
                                </span>

                            </button>

                        </h2>


                        <div id="faqThree"
                             class="accordion-collapse collapse"
                             data-bs-parent="#aqdeskFaqs">

                            <div class="accordion-body">

                                Yes. AQDesk includes project
                                workspaces where users can
                                invite collaborators, share
                                files and exchange project
                                feedback.

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         FAQ 4
                    ================================================== --}}

                    <div class="accordion-item">

                        <h2 class="accordion-header">

                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqFour"
                                    aria-expanded="false"
                                    aria-controls="faqFour">

                                <span class="faq-question-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-briefcase"></i>

                                </span>

                                <span>
                                    Does AQDesk include jobs and internships?
                                </span>

                            </button>

                        </h2>


                        <div id="faqFour"
                             class="accordion-collapse collapse"
                             data-bs-parent="#aqdeskFaqs">

                            <div class="accordion-body">

                                Yes. Users can browse available
                                jobs and internship opportunities,
                                prepare applications and track
                                their application status.

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         FAQ 5
                    ================================================== --}}

                    <div class="accordion-item">

                        <h2 class="accordion-header">

                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqFive"
                                    aria-expanded="false"
                                    aria-controls="faqFive">

                                <span class="faq-question-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-calendar-event"></i>

                                </span>

                                <span>
                                    Can I join events and webinars?
                                </span>

                            </button>

                        </h2>


                        <div id="faqFive"
                             class="accordion-collapse collapse"
                             data-bs-parent="#aqdeskFaqs">

                            <div class="accordion-body">

                                Yes. AQDesk provides events
                                and webinars that registered
                                users can explore and register
                                to attend.

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         FAQ 6
                    ================================================== --}}

                    <div class="accordion-item">

                        <h2 class="accordion-header">

                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqSix"
                                    aria-expanded="false"
                                    aria-controls="faqSix">

                                <span class="faq-question-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-person-workspace"></i>

                                </span>

                                <span>
                                    Does AQDesk provide consulting?
                                </span>

                            </button>

                        </h2>


                        <div id="faqSix"
                             class="accordion-collapse collapse"
                             data-bs-parent="#aqdeskFaqs">

                            <div class="accordion-body">

                                AQDesk users can submit
                                consultation requests, review
                                proposals and track consultation
                                progress through their account.

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         FAQ 7
                    ================================================== --}}

                    <div class="accordion-item">

                        <h2 class="accordion-header">

                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqSeven"
                                    aria-expanded="false"
                                    aria-controls="faqSeven">

                                <span class="faq-question-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-person-circle"></i>

                                </span>

                                <span>
                                    Is an account required?
                                </span>

                            </button>

                        </h2>


                        <div id="faqSeven"
                             class="accordion-collapse collapse"
                             data-bs-parent="#aqdeskFaqs">

                            <div class="accordion-body">

                                Public content can be viewed
                                without signing in, but actions
                                such as asking questions,
                                collaborating, applying for
                                opportunities and managing
                                consultations require an account.

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         FAQ 8
                    ================================================== --}}

                    <div class="accordion-item">

                        <h2 class="accordion-header">

                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqEight"
                                    aria-expanded="false"
                                    aria-controls="faqEight">

                                <span class="faq-question-icon"
                                      aria-hidden="true">

                                    <i class="bi bi-key"></i>

                                </span>

                                <span>
                                    How do I reset my password?
                                </span>

                            </button>

                        </h2>


                        <div id="faqEight"
                             class="accordion-collapse collapse"
                             data-bs-parent="#aqdeskFaqs">

                            <div class="accordion-body">

                                Use the Forgot Password link
                                on the login page. AQDesk will
                                provide a secure password reset
                                process for your registered
                                account email.

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =====================================================
                     CONTACT HELP
                ====================================================== --}}

                <div class="faq-help-card mt-5">

                    <div class="faq-help-card-icon"
                         aria-hidden="true">

                        <i class="bi bi-headset"></i>

                    </div>


                    <div class="flex-grow-1">

                        <h2 class="h5 fw-bold mb-1">
                            Still need help?
                        </h2>


                        <p class="text-muted mb-0">

                            Contact the AQDesk team if your
                            question is not answered above.

                        </p>

                    </div>


                    <a href="{{ route('contact') }}"
                       class="btn btn-aq-outline btn-sm">

                        <i class="bi bi-envelope me-1"
                           aria-hidden="true"></i>

                        Contact Us

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection