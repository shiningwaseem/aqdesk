@extends('layouts.app')

@section('title', 'Community Questions - AQDesk')

@section(
    'meta_description',
    'Browse community questions on AQDesk, explore topics and tags, share knowledge and discover answers from students, educators and professionals.'
)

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
                    'label' => 'Questions'
                ]
            ]"
        />


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        @auth

            <x-page-header
                kicker="Community Q&A"
                title="Questions"
                description="Explore questions from the AQDesk community, share your knowledge and join technical discussions."
                actionText="Ask Question"
                :actionUrl="route('questions.create')"
            />

        @else

            <x-page-header
                kicker="Community Q&A"
                title="Questions"
                description="Explore questions from the AQDesk community, share your knowledge and join technical discussions."
                actionText="Join AQDesk"
                :actionUrl="route('register')"
            />

        @endauth


        {{-- =====================================================
             SEARCH / FILTER
        ====================================================== --}}

        <div class="dashboard-card mb-4">

            <div class="d-flex
                        align-items-center
                        gap-2
                        mb-3">

                <span class="questions-section-icon"
                      aria-hidden="true">

                    <i class="bi bi-search"></i>

                </span>

                <div>

                    <h2 class="h5 fw-bold mb-0">
                        Find Questions
                    </h2>

                    <small class="text-muted">
                        Search the community or filter by category.
                    </small>

                </div>

            </div>


            <form method="GET"
                  action="{{ route('questions.index') }}">

                <div class="row g-3">

                    {{-- Search --}}
                    <div class="col-lg-6">

                        <label for="q"
                               class="form-label">

                            <i class="bi bi-search me-1"
                               aria-hidden="true"></i>

                            Search Questions

                        </label>

                        <input type="search"
                               class="form-control"
                               id="q"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Search by title or details">

                    </div>


                    {{-- Category --}}
                    <div class="col-lg-4">

                        <label for="category"
                               class="form-label">

                            <i class="bi bi-folder2-open me-1"
                               aria-hidden="true"></i>

                            Category

                        </label>

                        <select class="form-select"
                                id="category"
                                name="category">

                            <option value="">
                                All Categories
                            </option>

                            @foreach($categories as $category)

                                <option value="{{ $category->slug }}"
                                    @selected(
                                        request('category')
                                        ===
                                        $category->slug
                                    )>

                                    {{ $category->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Search Button --}}
                    <div class="col-lg-2 d-flex align-items-end">

                        <button type="submit"
                                class="btn btn-aq-primary w-100">

                            <i class="bi bi-search me-1"
                               aria-hidden="true"></i>

                            Search

                        </button>

                    </div>

                </div>


                {{-- Active Filter Utility --}}
                @if(
                    request()->filled('q')
                    ||
                    request()->filled('category')
                    ||
                    request()->filled('tag')
                )

                    <div class="d-flex
                                flex-wrap
                                align-items-center
                                justify-content-between
                                gap-2
                                mt-3
                                pt-3
                                border-top">

                        <div class="small text-muted">

                            <i class="bi bi-funnel me-1"
                               aria-hidden="true"></i>

                            Filters are currently applied.

                        </div>


                        <a href="{{ route('questions.index') }}"
                           class="btn btn-sm btn-aq-outline">

                            <i class="bi bi-x-circle me-1"
                               aria-hidden="true"></i>

                            Clear Filters

                        </a>

                    </div>

                @endif

            </form>

        </div>


        <div class="row align-items-start questions-index-layout">

            {{-- =================================================
                 QUESTIONS
            ================================================== --}}

            <div class="col-lg-9 questions-index-list">

                @forelse($questions as $question)

                    <article class="question-card mb-3">

                        <div class="d-flex
                                    flex-column
                                    flex-md-row
                                    gap-3">


                            {{-- =====================================
                                 QUESTION STATS
                            ====================================== --}}

                            <div class="question-stats">

                                <div>

                                    <span class="question-stat-icon"
                                          aria-hidden="true">

                                        <i class="bi bi-chat-left-text"></i>

                                    </span>

                                    <strong>
                                        {{ $question->answers_count }}
                                    </strong>

                                    <span>
                                        answers
                                    </span>

                                </div>


                                <div>

                                    <span class="question-stat-icon"
                                          aria-hidden="true">

                                        <i class="bi bi-eye"></i>

                                    </span>

                                    <strong>
                                        {{ $question->views }}
                                    </strong>

                                    <span>
                                        views
                                    </span>

                                </div>

                            </div>


                            {{-- =====================================
                                 QUESTION CONTENT
                            ====================================== --}}

                            <div class="flex-grow-1">


                                {{-- Meta --}}
                                <div class="question-meta
                                            small
                                            text-muted
                                            mb-2">

                                    <span>

                                        <i class="bi bi-folder2 me-1"
                                           aria-hidden="true"></i>

                                        {{ $question->category->name }}

                                    </span>


                                    <span>

                                        <i class="bi bi-person me-1"
                                           aria-hidden="true"></i>

                                        Asked by
                                        {{ $question->user->name }}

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


                                {{-- Excerpt --}}
                                <p class="text-muted mb-3">

                                    {{ \Illuminate\Support\Str::limit(
                                        $question->body,
                                        180
                                    ) }}

                                </p>


                                {{-- Tags --}}
                                <div class="d-flex
                                            flex-wrap
                                            gap-2">

                                    @foreach($question->tags as $tag)

                                        <a href="{{ route(
                                                'questions.index',
                                                [
                                                    'tag'
                                                        =>
                                                    $tag->slug
                                                ]
                                            ) }}"
                                           class="question-tag">

                                            <i class="bi bi-tag me-1"
                                               aria-hidden="true"></i>

                                            {{ $tag->name }}

                                        </a>

                                    @endforeach

                                </div>

                            </div>

                        </div>

                    </article>


                @empty


                    {{-- =============================================
                         SEARCH / FILTER — NO RESULTS
                    ============================================== --}}

                    @if(
                        request()->filled('q')
                        ||
                        request()->filled('category')
                        ||
                        request()->filled('tag')
                    )

                        <x-empty-state
                            iconClass="bi-search"
                            title="No Matching Questions"
                            message="We couldn't find any questions matching your current search or filters. Try changing your search terms or clearing the selected filters."
                            actionText="Clear Filters"
                            :actionUrl="route('questions.index')"
                            actionIcon="bi-x-circle"
                        />


                    @else


                        {{-- =========================================
                             NO QUESTIONS EXIST
                        ========================================== --}}

                        @auth

                            <x-empty-state
                                iconClass="bi-chat-square-question"
                                title="No Questions Yet"
                                message="No community questions have been published yet. Be the first member to start a discussion and share a question with the AQDesk community."
                                actionText="Ask a Question"
                                :actionUrl="route('questions.create')"
                                actionIcon="bi-plus-circle"
                            />

                        @else

                            <x-empty-state
                                iconClass="bi-chat-square-question"
                                title="No Questions Yet"
                                message="No community questions have been published yet. Create an AQDesk account to start a discussion and share your first question."
                                actionText="Create Account"
                                :actionUrl="route('register')"
                                actionIcon="bi-person-plus"
                                secondaryText="Sign In"
                                :secondaryUrl="route('login')"
                                secondaryIcon="bi-box-arrow-in-right"
                            />

                        @endauth

                    @endif

                @endforelse


                {{-- =================================================
                     PAGINATION
                ================================================== --}}

                @if($questions->hasPages())

                    <div class="mt-4">

                        {{ $questions->links() }}

                    </div>

                @endif

            </div>


            {{-- =================================================
                 SIDEBAR
            ================================================== --}}

            <div class="col-lg-3 mt-4 mt-lg-0 questions-index-sidebar">

                <div class="dashboard-card">


                    <div class="d-flex
                                align-items-center
                                gap-2
                                mb-3">

                        <span class="questions-sidebar-icon"
                              aria-hidden="true">

                            <i class="bi bi-tags"></i>

                        </span>

                        <h2 class="h5 fw-bold mb-0">
                            Popular Tags
                        </h2>

                    </div>


                    <div class="d-flex flex-wrap gap-2">

                        @forelse($tags as $tag)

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

                        @empty

                            <span class="small text-muted">

                                <i class="bi bi-info-circle me-1"
                                   aria-hidden="true"></i>

                                No tags available.

                            </span>

                        @endforelse

                    </div>


                    @auth

                        <hr>


                        <a href="{{ route('questions.mine') }}"
                           class="btn btn-aq-outline w-100">

                            <i class="bi bi-person-lines-fill me-1"
                               aria-hidden="true"></i>

                            My Questions

                        </a>

                    @endauth

                </div>

            </div>

        </div>

    </div>

</section>

@endsection