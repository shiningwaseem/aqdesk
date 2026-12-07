@extends('layouts.app')

@section('title', 'Server Error - AQDesk')

@section('content')

<section class="aq-error-page">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-8 col-xl-7">

                <div class="aq-error-card text-center">

                    <div class="aq-error-code">
                        500
                    </div>

                    <div class="aq-error-icon">
                        !
                    </div>

                    <h1 class="aq-error-title">
                        Something Went Wrong
                    </h1>

                    <p class="aq-error-text">
                        AQDesk encountered an unexpected
                        problem while processing your request.
                        Please try again shortly.
                    </p>

                    <div class="aq-error-actions">

                        <a href="{{ route('home') }}"
                           class="btn btn-aq-primary">

                            Return Home

                        </a>

                        <a href="{{ route('contact') }}"
                           class="btn btn-aq-outline">

                            Contact Support

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection