@extends('layouts.app')

@section('title', 'Jobs & Opportunities - AQDesk')

@section(
    'meta_description',
    'Explore jobs, internships and professional opportunities available through the AQDesk community.'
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
                    'label' => 'Opportunities'
                ]
            ]"
        />


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        @auth

            <x-page-header
                kicker="Career Growth"
                title="Jobs & Opportunities"
                description="Explore current jobs and internships shared through AQDesk and discover opportunities that support your professional growth."
                secondaryText="My Applications"
                :secondaryUrl="route('applications.mine')"
            />

        @else

            <x-page-header
                kicker="Career Growth"
                title="Jobs & Opportunities"
                description="Explore current jobs and internships shared through AQDesk and discover opportunities that support your professional growth."
            />

        @endauth


        {{-- =====================================================
             SEARCH / FILTERS
        ====================================================== --}}

        <div class="dashboard-card mb-4">

            <div class="d-flex
                        align-items-center
                        gap-2
                        mb-3">

                <span class="opportunity-filter-icon"
                      aria-hidden="true">

                    <i class="bi bi-briefcase"></i>

                </span>

                <div>

                    <h2 class="h5 fw-bold mb-0">
                        Find Opportunities
                    </h2>

                    <small class="text-muted">
                        Search jobs and internships shared on AQDesk.
                    </small>

                </div>

            </div>


            <form method="GET"
                  action="{{ route('opportunities.index') }}">

                <div class="row g-3">

                    {{-- Search --}}
                    <div class="col-lg-7">

                        <label for="q"
                               class="form-label">

                            <i class="bi bi-search me-1"
                               aria-hidden="true"></i>

                            Search

                        </label>


                        <input type="search"
                               class="form-control"
                               id="q"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Search title, company or location">

                    </div>


                    {{-- Opportunity Type --}}
                    <div class="col-lg-3">

                        <label for="type"
                               class="form-label">

                            <i class="bi bi-funnel me-1"
                               aria-hidden="true"></i>

                            Opportunity Type

                        </label>


                        <select class="form-select"
                                id="type"
                                name="type">

                            <option value="">
                                All Opportunities
                            </option>


                            <option value="job"
                                @selected(
                                    request('type') === 'job'
                                )>

                                Jobs

                            </option>


                            <option value="internship"
                                @selected(
                                    request('type') === 'internship'
                                )>

                                Internships

                            </option>

                        </select>

                    </div>


                    {{-- Search Button --}}
                    <div class="col-lg-2 d-flex align-items-end">

                        <button type="submit"
                                class="btn
                                       btn-aq-primary
                                       w-100">

                            <i class="bi bi-search me-1"
                               aria-hidden="true"></i>

                            Search

                        </button>

                    </div>

                </div>


                {{-- Active Filters --}}
                @if(
                    request()->filled('q')
                    ||
                    request()->filled('type')
                )

                    <div class="d-flex
                                flex-wrap
                                justify-content-between
                                align-items-center
                                gap-2
                                mt-3
                                pt-3
                                border-top">

                        <div class="small text-muted">

                            <i class="bi bi-funnel-fill me-1"
                               aria-hidden="true"></i>

                            Search filters are currently applied.

                        </div>


                        <a href="{{ route('opportunities.index') }}"
                           class="btn
                                  btn-sm
                                  btn-aq-outline">

                            <i class="bi bi-x-circle me-1"
                               aria-hidden="true"></i>

                            Clear Filters

                        </a>

                    </div>

                @endif

            </form>

        </div>


        {{-- =====================================================
             OPPORTUNITY CARDS
        ====================================================== --}}

        <div class="row g-4">

            @forelse($opportunities as $opportunity)

                <div class="col-lg-6">

                    <article class="opportunity-card
                                    opportunity-list-card
                                    h-100">

                        {{-- Header --}}
                        <div class="d-flex
                                    justify-content-between
                                    align-items-start
                                    flex-wrap
                                    gap-3
                                    mb-3">

                            <span class="opportunity-type
                                {{
                                    $opportunity->type === 'internship'
                                        ? 'internship'
                                        : ''
                                }}">

                                @if($opportunity->type === 'internship')

                                    <i class="bi bi-mortarboard me-1"
                                       aria-hidden="true"></i>

                                @else

                                    <i class="bi bi-briefcase me-1"
                                       aria-hidden="true"></i>

                                @endif

                                {{ ucfirst($opportunity->type) }}

                            </span>


                            @if($opportunity->deadline)

                                <small class="opportunity-deadline">

                                    <i class="bi bi-calendar-event me-1"
                                       aria-hidden="true"></i>

                                    Deadline:

                                    <strong>
                                        {{ $opportunity
                                            ->deadline
                                            ->format('d M Y')
                                        }}
                                    </strong>

                                </small>

                            @endif

                        </div>


                        {{-- Title --}}
                        <h2 class="h5 fw-bold mb-2">

                            <a href="{{ route(
                                    'opportunities.show',
                                    $opportunity
                                ) }}"
                               class="question-title">

                                {{ $opportunity->title }}

                            </a>

                        </h2>


                        {{-- Company --}}
                        <div class="opportunity-company mb-2">

                            <i class="bi bi-building"
                               aria-hidden="true"></i>

                            <span>
                                {{ $opportunity->company_name }}
                            </span>

                        </div>


                        {{-- Location --}}
                        @if($opportunity->location)

                            <div class="opportunity-location mb-3">

                                <i class="bi bi-geo-alt"
                                   aria-hidden="true"></i>

                                <span>
                                    {{ $opportunity->location }}
                                </span>

                            </div>

                        @endif


                        {{-- Description --}}
                        <p class="text-muted
                                  opportunity-list-description">

                            {{ \Illuminate\Support\Str::limit(
                                $opportunity->description,
                                180
                            ) }}

                        </p>


                        {{-- Footer --}}
                        <div class="opportunity-list-footer">

                            <small class="opportunity-posted">

                                <i class="bi bi-clock-history me-1"
                                   aria-hidden="true"></i>

                                Posted

                                {{ $opportunity
                                    ->created_at
                                    ->diffForHumans()
                                }}

                            </small>


                            <a href="{{ route(
                                    'opportunities.show',
                                    $opportunity
                                ) }}"
                               class="btn
                                      btn-aq-outline
                                      btn-sm
                                      px-3">

                                <i class="bi bi-arrow-right-circle me-1"
                                   aria-hidden="true"></i>

                                View Details

                            </a>

                        </div>

                    </article>

                </div>


            @empty

                <div class="col-12">

                    @if(
                        request()->filled('q')
                        ||
                        request()->filled('type')
                    )

                        <div class="dashboard-card
                                    text-center
                                    py-5">

                            <div class="opportunity-empty-icon"
                                 aria-hidden="true">

                                <i class="bi bi-search"></i>

                            </div>


                            <h2 class="h5 fw-bold mb-2">
                                No Matching Opportunities
                            </h2>


                            <p class="text-muted mb-4">

                                We couldn't find any jobs or
                                internships matching your current
                                search or filters.

                            </p>


                            <a href="{{ route('opportunities.index') }}"
                               class="btn btn-aq-primary">

                                <i class="bi bi-x-circle me-1"
                                   aria-hidden="true"></i>

                                Clear Filters

                            </a>

                        </div>


                    @else

                        <div class="dashboard-card
                                    text-center
                                    py-5">

                            <div class="opportunity-empty-icon"
                                 aria-hidden="true">

                                <i class="bi bi-briefcase"></i>

                            </div>


                            <h2 class="h5 fw-bold mb-2">
                                No Opportunities Available
                            </h2>


                            <p class="text-muted mb-4">

                                There are currently no published
                                jobs or internships. New opportunities
                                will appear here when available.

                            </p>


                            <a href="{{ route('home') }}"
                               class="btn btn-aq-primary">

                                <i class="bi bi-house-door me-1"
                                   aria-hidden="true"></i>

                                Return Home

                            </a>

                        </div>

                    @endif

                </div>

            @endforelse

        </div>


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}

        @if($opportunities->hasPages())

            <div class="mt-4">

                {{ $opportunities->links() }}

            </div>

        @endif

    </div>

</section>

@endsection