@extends('layouts.app')

@section('title', 'My Questions - AQDesk')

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
                    'label' => 'My Questions'
                ]
            ]"
        />


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <x-page-header
            kicker="Community Q&A"
            title="My Questions"
            description="Review the questions you have submitted to AQDesk and follow their community activity."
            actionText="Ask New Question"
            :actionUrl="route('questions.create')"
            secondaryText="Browse Questions"
            :secondaryUrl="route('questions.index')"
        />


        {{-- =====================================================
             QUESTIONS
        ====================================================== --}}

        @forelse($questions as $question)

            <article class="question-card mb-3">

                {{-- Meta --}}
                <div class="question-meta
                            small
                            text-muted
                            mb-2">

                    <span>

                        <i class="bi bi-folder2-open me-1"
                           aria-hidden="true"></i>

                        {{ $question->category->name }}

                    </span>


                    <span>

                        <i class="bi bi-chat-left-text me-1"
                           aria-hidden="true"></i>

                        {{ $question->answers_count }}

                        {{
                            $question->answers_count === 1
                                ? 'answer'
                                : 'answers'
                        }}

                    </span>


                    <span>

                        <i class="bi bi-eye me-1"
                           aria-hidden="true"></i>

                        {{ $question->views }}

                        {{
                            $question->views === 1
                                ? 'view'
                                : 'views'
                        }}

                    </span>


                    <span>

                        <i class="bi bi-clock me-1"
                           aria-hidden="true"></i>

                        {{
                            $question
                                ->created_at
                                ->diffForHumans()
                        }}

                    </span>

                </div>


                {{-- Title --}}
                <h2 class="h5 fw-bold mb-2">

                    <a class="question-title"
                       href="{{ route(
                           'questions.show',
                           $question
                       ) }}">

                        {{ $question->title }}

                    </a>

                </h2>


                {{-- Tags --}}
                @if($question->tags->isNotEmpty())

                    <div class="d-flex
                                flex-wrap
                                gap-2
                                mt-3">

                        @foreach($question->tags as $tag)

                            <span class="question-tag">

                                <i class="bi bi-tag me-1"
                                   aria-hidden="true"></i>

                                {{ $tag->name }}

                            </span>

                        @endforeach

                    </div>

                @endif


                {{-- View Action --}}
                <div class="mt-3">

                    <a href="{{ route(
                            'questions.show',
                            $question
                        ) }}"
                       class="btn btn-sm btn-aq-outline">

                        <i class="bi bi-eye me-1"
                           aria-hidden="true"></i>

                        View Question

                    </a>

                </div>

            </article>


        @empty

            {{-- =================================================
                 EMPTY STATE
            ================================================== --}}

            <div class="dashboard-card
                        text-center
                        py-5">

                <div class="question-empty-answers-icon"
                     aria-hidden="true">

                    <i class="bi bi-patch-question"></i>

                </div>


                <h2 class="h5 fw-bold mb-2">
                    You haven't asked any questions yet
                </h2>


                <p class="text-muted mb-4">

                    Start a discussion by sharing your first
                    question with the AQDesk community.

                </p>


                <div class="d-flex
                            flex-wrap
                            justify-content-center
                            gap-2">

                    <a href="{{ route('questions.create') }}"
                       class="btn btn-aq-primary">

                        <i class="bi bi-plus-circle me-1"
                           aria-hidden="true"></i>

                        Ask Your First Question

                    </a>


                    <a href="{{ route('questions.index') }}"
                       class="btn btn-aq-outline">

                        <i class="bi bi-search me-1"
                           aria-hidden="true"></i>

                        Browse Questions

                    </a>

                </div>

            </div>

        @endforelse


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}

        @if($questions->hasPages())

            <div class="mt-4">

                {{ $questions->links() }}

            </div>

        @endif

    </div>

</section>

@endsection