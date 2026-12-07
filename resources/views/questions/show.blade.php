@extends('layouts.app')

@section('title', $question->title . ' - AQDesk')

@section(
    'meta_description',
    \Illuminate\Support\Str::limit(
        \Illuminate\Support\Str::squish(
            strip_tags($question->body)
        ),
        155,
        ''
    )
)

@section(
    'canonical',
    route('questions.show', $question)
)

@section('og_type', 'article')

@section('content')

<section class="dashboard-wrapper">

    <div class="container">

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
                    'label' => $question->title
                ]
            ]"
        />


        {{-- =====================================================
             QUESTION
        ====================================================== --}}

        <article class="dashboard-card mb-4">

            {{-- Meta --}}
            <div class="question-detail-meta
                        small
                        text-muted
                        mb-3">

                <span>

                    <i class="bi bi-folder2-open me-1"
                       aria-hidden="true"></i>

                    {{ $question->category->name }}

                </span>


                <span>

                    <i class="bi bi-person me-1"
                       aria-hidden="true"></i>

                    Asked by {{ $question->user->name }}

                </span>


                <span>

                    <i class="bi bi-clock me-1"
                       aria-hidden="true"></i>

                    {{ $question->created_at->diffForHumans() }}

                </span>


                <span>

                    <i class="bi bi-eye me-1"
                       aria-hidden="true"></i>

                    {{ $question->views }} views

                </span>

            </div>


            {{-- Title --}}
            <h1 class="h2 fw-bold mb-3">

                <i class="bi bi-patch-question
                           question-detail-title-icon"
                   aria-hidden="true"></i>

                {{ $question->title }}

            </h1>


            {{-- Body --}}
            <div class="question-body mb-4">

                {!! nl2br(e($question->body)) !!}

            </div>


            {{-- Tags --}}
            <div class="d-flex flex-wrap gap-2">

                @foreach($question->tags as $tag)

                    <a href="{{ route(
                            'questions.index',
                            [
                                'tag' => $tag->slug
                            ]
                        ) }}"
                       class="question-tag">

                        <i class="bi bi-tag me-1"
                           aria-hidden="true"></i>

                        {{ $tag->name }}

                    </a>

                @endforeach

            </div>

        </article>


        {{-- =====================================================
             ANSWERS
        ====================================================== --}}

        <div id="answers">

            <div class="question-answer-heading">

                <div>

                    <span class="section-kicker">

                        <i class="bi bi-chat-left-text me-1"
                           aria-hidden="true"></i>

                        Community Responses

                    </span>


                    <h2 class="h4 fw-bold mb-0">

                        <i class="bi bi-chat-square-text me-1"
                           aria-hidden="true"></i>

                        {{ $question->answers->count() }}

                        {{
                            $question->answers->count() === 1
                                ? 'Answer'
                                : 'Answers'
                        }}

                    </h2>

                </div>

            </div>


            @forelse($question->answers as $answer)

                <article class="answer-card mb-3">

                    <div class="d-flex gap-3">


                        {{-- =========================================
                             VOTING
                        ========================================== --}}

                        <div class="vote-area">

                            @auth

                                <form method="POST"
                                      action="{{ route(
                                          'answers.vote',
                                          $answer
                                      ) }}">

                                    @csrf


                                    <button type="submit"
                                            class="vote-button
                                            {{
                                                in_array(
                                                    $answer->id,
                                                    $votedAnswerIds
                                                )
                                                    ? 'active'
                                                    : ''
                                            }}"
                                            aria-label="{{
                                                in_array(
                                                    $answer->id,
                                                    $votedAnswerIds
                                                )
                                                    ? 'Remove upvote from answer'
                                                    : 'Upvote answer'
                                            }}">

                                        <i class="bi bi-hand-thumbs-up-fill"
                                           aria-hidden="true"></i>

                                    </button>

                                </form>

                            @else

                                <span class="vote-button disabled"
                                      aria-hidden="true">

                                    <i class="bi bi-hand-thumbs-up"></i>

                                </span>

                            @endauth


                            <strong>
                                {{ $answer->votes_count }}
                            </strong>

                            <span class="small text-muted">
                                votes
                            </span>

                        </div>


                        {{-- =========================================
                             ANSWER CONTENT
                        ========================================== --}}

                        <div class="flex-grow-1">

                            <div class="question-body">

                                {!! nl2br(e($answer->body)) !!}

                            </div>


                            <div class="answer-author mt-4">

                                <span>

                                    <i class="bi bi-person-circle me-1"
                                       aria-hidden="true"></i>

                                    Answered by

                                    <strong>
                                        {{ $answer->user->name }}
                                    </strong>

                                </span>


                                <span>

                                    <i class="bi bi-clock me-1"
                                       aria-hidden="true"></i>

                                    {{
                                        $answer
                                            ->created_at
                                            ->diffForHumans()
                                    }}

                                </span>

                            </div>

                        </div>

                    </div>

                </article>


            @empty

                <div class="dashboard-card
                            question-empty-answers
                            text-center
                            py-5
                            mb-4">

                    <div class="question-empty-answers-icon"
                         aria-hidden="true">

                        <i class="bi bi-chat-square-text"></i>

                    </div>


                    <h3 class="h5 fw-bold">
                        No answers yet
                    </h3>

                    <p class="text-muted mb-0">

                        Be the first community member
                        to share a helpful response.

                    </p>

                </div>

            @endforelse

        </div>


        {{-- =====================================================
             POST ANSWER
        ====================================================== --}}

        <div class="dashboard-card mt-4">

            @auth

                <div class="answer-form-heading">

                    <div class="answer-form-heading-icon"
                         aria-hidden="true">

                        <i class="bi bi-pencil-square"></i>

                    </div>

                    <div>

                        <h3 class="h5 fw-bold mb-1">
                            Your Answer
                        </h3>

                        <p class="text-muted mb-0">
                            Share a clear and helpful response
                            with the AQDesk community.
                        </p>

                    </div>

                </div>


                <hr class="my-4">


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


                        @foreach($errors->all() as $error)

                            <div>
                                {{ $error }}
                            </div>

                        @endforeach

                    </div>

                @endif


                <form method="POST"
                      action="{{ route(
                          'answers.store',
                          $question
                      ) }}">

                    @csrf


                    <div class="mb-3">

                        <label for="answer-body"
                               class="form-label">

                            <i class="bi bi-chat-left-text me-1"
                               aria-hidden="true"></i>

                            Answer

                            <span class="aq-required">*</span>

                        </label>


                        <textarea class="form-control"
                                  id="answer-body"
                                  name="body"
                                  rows="7"
                                  maxlength="10000"
                                  required
                                  placeholder="Write a helpful answer...">{{ old('body') }}</textarea>


                        <div class="aq-field-help">

                            <i class="bi bi-info-circle me-1"
                               aria-hidden="true"></i>

                            Provide enough detail to make
                            your answer useful to the community.

                        </div>


                        @error('body')

                            <div class="aq-form-error">

                                <i class="bi bi-exclamation-circle me-1"
                                   aria-hidden="true"></i>

                                {{ $message }}

                            </div>

                        @enderror

                    </div>


                    <button type="submit"
                            class="btn
                                   btn-aq-primary
                                   px-4">

                        <i class="bi bi-send-check me-1"
                           aria-hidden="true"></i>

                        Post Answer

                    </button>

                </form>


            @else

                <div class="text-center py-3">

                    <div class="question-login-icon"
                         aria-hidden="true">

                        <i class="bi bi-person-lock"></i>

                    </div>


                    <h3 class="h5 fw-bold">
                        Want to answer this question?
                    </h3>

                    <p class="text-muted">
                        Sign in to participate in the
                        AQDesk discussion.
                    </p>

                    <a href="{{ route('login') }}"
                       class="btn btn-aq-primary">

                        <i class="bi bi-box-arrow-in-right me-1"
                           aria-hidden="true"></i>

                        Sign In

                    </a>

                </div>

            @endauth

        </div>

    </div>

</section>

@endsection