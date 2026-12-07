@extends('layouts.app')

@section('title', 'Page Not Found - AQDesk')

@section('content')

<section class="aq-error-page">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-8 col-xl-7">

                <div class="aq-error-card text-center">

                    <div class="aq-error-code">
                        404
                    </div>

                    <div class="aq-error-icon">
                        ?
                    </div>

                    <h1 class="aq-error-title">
                        Page Not Found
                    </h1>

                    <p class="aq-error-text">
                        The page you are looking for may have
                        been moved, removed or the address may
                        have been entered incorrectly.
                    </p>

                    <div class="aq-error-actions">

                        <a href="{{ route('home') }}"
                           class="btn btn-aq-primary">

                            Go to Homepage

                        </a>

                        <a href="{{ route('questions.index') }}"
                           class="btn btn-aq-outline">

                            Explore Questions

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection