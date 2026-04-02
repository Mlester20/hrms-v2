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
    <section class="check-availability-section mt-5 mb-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="text-center mb-4">Check Room Availability</h2>
                    <p class="text-center mb-5">Find the perfect room for your stay!</p>
                </div>
            </div>

            {{-- Search Form --}}
            <div class="row mb-5">
                <div class="col-lg-8 offset-lg-2">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <form id="searchForm">
                                @csrf
                                <div class="row g-3">
                                    {{-- Check-in Date --}}
                                    <div class="col-md-4">
                                        <label for="check_in_date" class="form-label">Check-in Date</label>
                                        <input 
                                            type="date" 
                                            class="form-control" 
                                            id="check_in_date" 
                                            name="check_in_date"
                                            value="{{ old('check_in_date', request('check_in_date')) }}"
                                            min="{{ now()->format('Y-m-d') }}"
                                            required
                                        >
                                        <div class="invalid-feedback d-block" id="check_in_date_error"></div>
                                    </div>

                                    {{-- Check-out Date --}}
                                    <div class="col-md-4">
                                        <label for="check_out_date" class="form-label">Check-out Date</label>
                                        <input 
                                            type="date" 
                                            class="form-control" 
                                            id="check_out_date" 
                                            name="check_out_date"
                                            value="{{ old('check_out_date', request('check_out_date')) }}"
                                            min="{{ now()->addDay()->format('Y-m-d') }}"
                                            required
                                        >
                                        <div class="invalid-feedback d-block" id="check_out_date_error"></div>
                                    </div>

                                    {{-- Room Type --}}
                                    <div class="col-md-4">
                                        <label for="room_type_id" class="form-label">Room Type</label>
                                        <select 
                                            class="form-select" 
                                            id="room_type_id" 
                                            name="room_type_id"
                                        >
                                            <option value="">-- Select Room Type --</option>
                                            @foreach($roomTypes as $type)
                                                <option 
                                                    value="{{ $type->id }}"
                                                    {{ old('room_type_id', request('room_type_id')) == $type->id ? 'selected' : '' }}
                                                >
                                                    {{ $type->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback d-block" id="room_type_id_error"></div>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary w-100" id="searchBtn">
                                            <i class="fas fa-search"></i> <span id="searchBtnText">Search Rooms</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Search Results Container --}}
            <div id="searchResults"></div>
        </div>
    </section>

    {{-- Gallery Rooms Section --}}
    <section class="gallery-rooms-section mt-5 mb-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-12">
                    <h2 class="text-center mb-2">Our Rooms Gallery</h2>
                    <p class="text-center text-muted">Discover our exquisite collection of rooms</p>
                </div>
            </div>

            {{-- Rooms Gallery Grid (3 Columns) --}}
            <div class="row g-4">
                @forelse($rooms as $room)
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="card room-card shadow-sm h-100 overflow-hidden">
                            {{-- Room Image Carousel --}}
                            @if($room->images && count($room->images) > 0)
                                <div id="carousel-{{ $room->id }}" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        @foreach($room->images as $index => $image)
                                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                <img 
                                                    src="{{ asset('storage/' . $image) }}" 
                                                    alt="Room {{ $room->RoomNumber }}" 
                                                    class="d-block w-100"
                                                    style="height: 250px; object-fit: cover;"
                                                >
                                            </div>
                                        @endforeach
                                    </div>
                                    @if(count($room->images) > 1)
                                        <button 
                                            class="carousel-control-prev" 
                                            type="button" 
                                            data-bs-target="#carousel-{{ $room->id }}" 
                                            data-bs-slide="prev"
                                        >
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        </button>
                                        <button 
                                            class="carousel-control-next" 
                                            type="button" 
                                            data-bs-target="#carousel-{{ $room->id }}" 
                                            data-bs-slide="next"
                                        >
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        </button>
                                    @endif
                                </div>
                            @else
                                <img 
                                    src="{{ asset('img/loginbg.jpg') }}" 
                                    alt="Room {{ $room->RoomNumber }}" 
                                    class="card-img-top"
                                    style="height: 250px; object-fit: cover;"
                                >
                            @endif

                            {{-- Room Card Body --}}
                            <div class="card-body d-flex flex-column">
                                <div class="mb-3">
                                    <h5 class="card-title mb-2">Room {{ $room->roomNumber }}</h5>
                                </div>

                                {{-- Room Details --}}
                                <div class="mb-3">
                                    <p class="mb-2">
                                        <strong class="text-primary">${{ number_format($room->price, 2) }}</strong>
                                        <span class="text-muted small">/night</span>
                                    </p>
                                
                                </div>

                                {{-- View Details Button --}}
                                <div class="mt-auto">
                                    <button class="btn btn-outline-primary w-100 btn-sm" data-bs-toggle="modal" data-bs-target="#roomModal-{{ $room->id }}">
                                        <i class="fas fa-eye me-2"></i>View Details
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Room Details Modal --}}
                    <div class="modal fade" id="roomModal-{{ $room->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Room {{ $room->roomNumber }} - {{ $room->roomType->title }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row mb-4">
                                        <div class="col-md-7">
                                            @if($room->images && count($room->images) > 0)
                                                <img 
                                                    src="{{ asset('storage/' . $room->images[0]) }}" 
                                                    alt="Room {{ $room->roomNumber }}" 
                                                    class="img-fluid rounded"
                                                >
                                            @else
                                                <img 
                                                    src="{{ asset('img/loginbg.jpg') }}" 
                                                    alt="Room {{ $room->roomNumber }}" 
                                                    class="img-fluid rounded"
                                                >
                                            @endif
                                        </div>
                                        <div class="col-md-5">
                                            <h6 class="mb-3">Room Details</h6>
                                            <p class="mb-2">
                                                <strong>Room Type:</strong> {{ $room->roomType->title }}
                                            </p>
                                            <p class="mb-2">
                                                <strong>Room Number:</strong> {{ $room->roomNumber }}
                                            </p>
                                            <p class="mb-2">
                                                <strong class="text-primary">Price: ${{ number_format($room->price, 2) }}/night</strong>
                                            </p>
                                            @if($room->freebies && count($room->freebies) > 0)
                                                <h6 class="mt-3 mb-2">Freebies:</h6>
                                                <ul class="list-unstyled small">
                                                    @foreach($room->freebies as $freebie)
                                                        <li><i class="fas fa-check text-success me-2"></i>{{ $freebie }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <a href="{{ route('pages.bookings') }}" class="btn btn-primary">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center" role="alert">
                            <i class="fas fa-inbox me-2"></i>No rooms available at the moment.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>


    {{-- AJAX Search Script --}}
    <script>
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const searchBtn = document.getElementById('searchBtn');
            const searchBtnText = document.getElementById('searchBtnText');
            const resultsContainer = document.getElementById('searchResults');
            
            // Show loading state
            searchBtn.disabled = true;
            searchBtnText.textContent = 'Searching...';
            
            // Clear previous errors
            document.getElementById('check_in_date_error').textContent = '';
            document.getElementById('check_out_date_error').textContent = '';
            document.getElementById('room_type_id_error').textContent = '';
            
            const formData = new FormData(this);
            
            fetch('{{ route("rooms.search") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    resultsContainer.innerHTML = data.html;
                } else {
                    // Show validation errors
                    if (data.errors.check_in_date) {
                        document.getElementById('check_in_date_error').textContent = data.errors.check_in_date[0];
                    }
                    if (data.errors.check_out_date) {
                        document.getElementById('check_out_date_error').textContent = data.errors.check_out_date[0];
                    }
                    if (data.errors.room_type_id) {
                        document.getElementById('room_type_id_error').textContent = data.errors.room_type_id[0];
                    }
                    resultsContainer.innerHTML = '';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                resultsContainer.innerHTML = '<div class="alert alert-danger">An error occurred. Please try again.</div>';
            })
            .finally(() => {
                searchBtn.disabled = false;
                searchBtnText.textContent = 'Search Rooms';
            });
        });
    </script>

@endsection