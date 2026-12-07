@extends('layouts.app')

@section('title', 'Book Consultation - AQDesk')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-9">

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
                            'label' => 'Consultations',
                            'url' => route('consultations.index')
                        ],
                        [
                            'label' => 'Book Consultation'
                        ]
                    ]"
                />


                {{-- =====================================================
                     PAGE HEADER
                ====================================================== --}}

                <x-page-header
                    kicker="Professional Guidance"
                    title="Book a Consultation"
                    description="Describe your requirements and request professional consultation support through AQDesk."
                    secondaryText="My Consultations"
                    :secondaryUrl="route('consultations.index')"
                />


                {{-- =====================================================
                     VALIDATION SUMMARY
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
                     FORM CARD
                ====================================================== --}}

                <div class="dashboard-card">

                    {{-- Form Heading --}}
                    <div class="consultation-create-heading">

                        <span class="consultation-create-heading-icon"
                              aria-hidden="true">

                            <i class="bi bi-chat-square-text"></i>

                        </span>


                        <div>

                            <h2 class="h5 fw-bold mb-0">
                                Consultation Request
                            </h2>

                            <small class="text-muted">
                                Tell us what professional guidance
                                you need.
                            </small>

                        </div>

                    </div>


                    <form method="POST"
                          action="{{ route('consultations.store') }}">

                        @csrf


                        {{-- =================================================
                             SUBJECT
                        ================================================== --}}

                        <div class="mb-4">

                            <label for="subject"
                                   class="form-label">

                                <i class="bi bi-type-h1 me-1"
                                   aria-hidden="true"></i>

                                Consultation Subject

                                <span class="aq-required">*</span>

                            </label>


                            <input type="text"
                                   name="subject"
                                   id="subject"
                                   class="form-control
                                          @error('subject') is-invalid @enderror"
                                   maxlength="255"
                                   value="{{ old('subject') }}"
                                   placeholder="What do you need help with?"
                                   required
                                   autofocus>


                            @error('subject')

                                <div class="aq-form-error">

                                    <i class="bi bi-exclamation-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $message }}

                                </div>

                            @enderror


                            <div class="form-text">

                                <i class="bi bi-lightbulb me-1"
                                   aria-hidden="true"></i>

                                Use a short and clear subject that
                                summarizes what you need help with.

                            </div>

                        </div>


                        {{-- =================================================
                             DETAILS
                        ================================================== --}}

                        <div class="mb-4">

                            <label for="details"
                                   class="form-label">

                                <i class="bi bi-card-text me-1"
                                   aria-hidden="true"></i>

                                Requirements / Details

                                <span class="aq-required">*</span>

                            </label>


                            <textarea name="details"
                                      id="details"
                                      class="form-control
                                             @error('details') is-invalid @enderror"
                                      rows="9"
                                      maxlength="10000"
                                      placeholder="Explain your requirements, problem or consultation objectives..."
                                      required>{{ old('details') }}</textarea>


                            @error('details')

                                <div class="aq-form-error">

                                    <i class="bi bi-exclamation-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $message }}

                                </div>

                            @enderror


                            <div class="form-text">

                                <i class="bi bi-info-circle me-1"
                                   aria-hidden="true"></i>

                                Provide enough information for the
                                consultant to understand your request
                                and consultation objectives.

                            </div>

                        </div>


                        {{-- =================================================
                             PREFERRED DATE
                        ================================================== --}}

                        <div class="mb-4">

                            <label for="preferred_at"
                                   class="form-label">

                                <i class="bi bi-calendar-heart me-1"
                                   aria-hidden="true"></i>

                                Preferred Date & Time

                                <span class="text-muted fw-normal">
                                    (Optional)
                                </span>

                            </label>


                            <input type="datetime-local"
                                   name="preferred_at"
                                   id="preferred_at"
                                   class="form-control
                                          @error('preferred_at') is-invalid @enderror"
                                   value="{{ old('preferred_at') }}">


                            @error('preferred_at')

                                <div class="aq-form-error">

                                    <i class="bi bi-exclamation-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $message }}

                                </div>

                            @enderror


                            <div class="form-text">

                                <i class="bi bi-clock me-1"
                                   aria-hidden="true"></i>

                                Select your preferred appointment
                                date and time. The final appointment
                                may be confirmed or adjusted later.

                            </div>

                        </div>


                        {{-- =================================================
                             WHAT HAPPENS NEXT
                        ================================================== --}}

                        <div class="consultation-form-note
                                    consultation-form-note-modern
                                    mb-4">

                            <div class="consultation-form-note-icon"
                                 aria-hidden="true">

                                <i class="bi bi-info-circle"></i>

                            </div>


                            <div>

                                <strong>
                                    What happens next?
                                </strong>


                                <p class="mb-0">

                                    After submitting your request,
                                    AQDesk administrators can review
                                    your requirements, send a proposal
                                    and arrange a consultation time.

                                </p>

                            </div>

                        </div>


                        <hr class="my-4">


                        {{-- =================================================
                             ACTIONS
                        ================================================== --}}

                        <div class="consultation-create-actions">

                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           px-4">

                                <i class="bi bi-send-check me-1"
                                   aria-hidden="true"></i>

                                Submit Consultation Request

                            </button>


                            <a href="{{ route('consultations.index') }}"
                               class="btn
                                      btn-aq-outline
                                      px-4">

                                <i class="bi bi-x-circle me-1"
                                   aria-hidden="true"></i>

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection