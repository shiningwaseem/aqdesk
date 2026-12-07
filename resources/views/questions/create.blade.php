@extends('layouts.app')

@section('title', 'Ask a Question - AQDesk')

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
                            'label' => 'Home',
                            'url' => route('home')
                        ],
                        [
                            'label' => 'Questions',
                            'url' => route('questions.index')
                        ],
                        [
                            'label' => 'Ask a Question'
                        ]
                    ]"
                />


                {{-- =====================================================
                     PAGE HEADER
                ====================================================== --}}

                <x-page-header
                    kicker="Community Q&A"
                    title="Ask a Question"
                    description="Describe your question clearly, choose a relevant category and select useful tags to help the AQDesk community provide better answers."
                    secondaryText="Browse Questions"
                    :secondaryUrl="route('questions.index')"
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

                            <i class="bi bi-exclamation-triangle"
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
                     QUESTION FORM
                ====================================================== --}}

                <div class="dashboard-card">

                    {{-- Form Intro --}}
                    <div class="question-form-heading">

                        <div class="question-form-heading-icon"
                             aria-hidden="true">

                            <i class="bi bi-patch-question"></i>

                        </div>

                        <div>

                            <h2 class="h5 fw-bold mb-1">
                                Question Details
                            </h2>

                            <p class="small text-muted mb-0">
                                Give the community enough information
                                to understand and answer your question.
                            </p>

                        </div>

                    </div>


                    <hr class="my-4">


                    <form method="POST"
                          action="{{ route('questions.store') }}">

                        @csrf


                        {{-- =================================================
                             QUESTION TITLE
                        ================================================== --}}

                        <div class="mb-4">

                            <label for="title"
                                   class="form-label">

                                <i class="bi bi-type-h1 me-1"
                                   aria-hidden="true"></i>

                                Question Title

                                <span class="aq-required">
                                    *
                                </span>

                            </label>


                            <input type="text"
                                   class="form-control
                                   @error('title') is-invalid @enderror"
                                   id="title"
                                   name="title"
                                   value="{{ old('title') }}"
                                   maxlength="255"
                                   required
                                   autofocus
                                   placeholder="e.g. How does Laravel middleware work?">


                            @error('title')

                                <div class="aq-form-error">

                                    <i class="bi bi-exclamation-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $message }}

                                </div>

                            @enderror


                            <div class="form-text">

                                <i class="bi bi-info-circle me-1"
                                   aria-hidden="true"></i>

                                Write a clear title that summarizes
                                your technical question.

                            </div>

                        </div>


                        {{-- =================================================
                             CATEGORY
                        ================================================== --}}

                        <div class="mb-4">

                            <label for="category_id"
                                   class="form-label">

                                <i class="bi bi-folder2-open me-1"
                                   aria-hidden="true"></i>

                                Category

                                <span class="aq-required">
                                    *
                                </span>

                            </label>


                            <select class="form-select
                                    @error('category_id') is-invalid @enderror"
                                    id="category_id"
                                    name="category_id"
                                    required>

                                <option value="">
                                    Select Category
                                </option>


                                @foreach($categories as $category)

                                    <option value="{{ $category->id }}"
                                        @selected(
                                            old('category_id')
                                            == $category->id
                                        )>

                                        {{ $category->name }}

                                    </option>

                                @endforeach

                            </select>


                            @error('category_id')

                                <div class="aq-form-error">

                                    <i class="bi bi-exclamation-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $message }}

                                </div>

                            @enderror


                            <div class="form-text">

                                <i class="bi bi-info-circle me-1"
                                   aria-hidden="true"></i>

                                Choose the category that best matches
                                your question.

                            </div>

                        </div>


                        {{-- =================================================
                             QUESTION DETAILS
                        ================================================== --}}

                        <div class="mb-4">

                            <label for="body"
                                   class="form-label">

                                <i class="bi bi-card-text me-1"
                                   aria-hidden="true"></i>

                                Question Details

                                <span class="aq-required">
                                    *
                                </span>

                            </label>


                            <textarea class="form-control
                                      @error('body') is-invalid @enderror"
                                      id="body"
                                      name="body"
                                      rows="10"
                                      maxlength="10000"
                                      required
                                      placeholder="Explain your question clearly and include relevant details...">{{ old('body') }}</textarea>


                            @error('body')

                                <div class="aq-form-error">

                                    <i class="bi bi-exclamation-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $message }}

                                </div>

                            @enderror


                            <div class="form-text">

                                <i class="bi bi-lightbulb me-1"
                                   aria-hidden="true"></i>

                                Include enough detail so other
                                community members can understand
                                and answer your question.

                            </div>

                        </div>


                        {{-- =================================================
                             TAGS
                        ================================================== --}}

                        <div class="mb-4">

                            <label class="form-label d-block">

                                <i class="bi bi-tags me-1"
                                   aria-hidden="true"></i>

                                Tags

                                <span class="aq-required">
                                    *
                                </span>

                            </label>


                            <div class="tag-selector">

                                @foreach($tags as $tag)

                                    <label class="tag-option">

                                        <input type="checkbox"
                                               name="tags[]"
                                               value="{{ $tag->id }}"
                                               @checked(
                                                   in_array(
                                                       $tag->id,
                                                       old('tags', [])
                                                   )
                                               )>


                                        <span>

                                            <i class="bi bi-tag me-1"
                                               aria-hidden="true"></i>

                                            {{ $tag->name }}

                                        </span>

                                    </label>

                                @endforeach

                            </div>


                            @error('tags')

                                <div class="aq-form-error mt-2">

                                    <i class="bi bi-exclamation-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $message }}

                                </div>

                            @enderror


                            @error('tags.*')

                                <div class="aq-form-error mt-2">

                                    <i class="bi bi-exclamation-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $message }}

                                </div>

                            @enderror


                            <div class="form-text mt-2">

                                <i class="bi bi-info-circle me-1"
                                   aria-hidden="true"></i>

                                Select between 1 and 5 relevant tags.

                            </div>

                        </div>


                        {{-- =================================================
                             ACTIONS
                        ================================================== --}}

                        <div class="question-form-actions">

                            <button type="submit"
                                    class="btn
                                           btn-aq-primary
                                           px-4">

                                <i class="bi bi-send-check me-1"
                                   aria-hidden="true"></i>

                                Publish Question

                            </button>


                            <a href="{{ route('questions.index') }}"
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