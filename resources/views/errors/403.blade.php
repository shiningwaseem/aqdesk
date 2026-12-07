@extends('layouts.app')

@section('title', 'Access Denied - AQDesk')

@section('content')

<section class="aq-error-page">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-8 col-xl-7">

                <div class="aq-error-card text-center">

                    <div class="aq-error-code">
                        403
                    </div>

                    <div class="aq-error-icon">
                        !
                    </div>

                    <h1 class="aq-error-title">
                        Access Denied
                    </h1>

                    <p class="aq-error-text">
                        You do not have permission to access
                        this page or perform this action.
                    </p>

                    <div class="aq-error-actions">

                        @auth

                            <a href="{{ route('dashboard') }}"
                               class="btn btn-aq-primary">

                                Go to Dashboard

                            </a>

                        @else

                            <a href="{{ route('login') }}"
                               class="btn btn-aq-primary">

                                Sign In

                            </a>

                        @endauth


                        <a href="{{ route('home') }}"
                           class="btn btn-aq-outline">

                            Back to Homepage

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection