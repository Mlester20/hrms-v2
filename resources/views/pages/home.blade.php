@extends('layouts.user')

@section('content')
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content fade-in" id="heroContent">
            <h1>Explore! Discover! Live!</h1>
            <p>The best hotel for your family!</p>
        </div>
    </section>


    {{-- left side and right side content --}}
    <section class="about-hotel-section mt-5">
        <div class="container">
            <div class="row align-items-center">

                {{-- LEFT SIDE (TEXT) --}}
                <div class="col-lg-6 mb-4 mb-lg-0">
                    @foreach($descriptions as $description)
                        <h5 class="about-title">{{ $description->title }}</h5>
                        <p class="about-text">{{ $description->content }}</p>
                    @endforeach
                </div>

                {{-- RIGHT SIDE (STATIC IMAGE) --}}
                <div class="col-lg-6 text-center">
                    <div class="about-image-wrapper">
                        <img src="{{ asset('img/loginbg.jpg') }}" alt="Hotel Image" class="img-fluid about-image">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- check availability section --}}
    <section class="check-availability-section mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="text-center mb-4">Check Room Availability</h2>
                    <p class="text-center mb-5">Find the perfect room for your stay!</p>
                </div>
            </div>
        </div>
    </section>

@endsection