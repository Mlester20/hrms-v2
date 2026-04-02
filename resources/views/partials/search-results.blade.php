{{-- Search Results Partial --}}
@if($availableRooms->count() > 0)
    <div class="row mt-5">
        <div class="col-lg-12">
            <h4 class="mb-4">Available Rooms (<span class="badge bg-success">{{ $availableRooms->count() }}</span>)</h4>
            <div class="row g-4">
                @foreach($availableRooms as $room)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm room-card">
                            {{-- Room Image --}}
                            <div class="position-relative" style="height: 200px; overflow: hidden;">
                                @if($room->images && is_array($room->images) && count($room->images) > 0)
                                    <img 
                                        src="{{ asset('storage/' . $room->images[0]) }}" 
                                        class="card-img-top" 
                                        alt="Room {{ $room->roomNumber }}"
                                        style="height: 100%; object-fit: cover;"
                                    >
                                @else
                                    <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                                        <span class="text-muted">No Image Available</span>
                                    </div>
                                @endif
                            </div>

                            <div class="card-body">
                                <h5 class="card-title">Room #{{ $room->roomNumber }}</h5>
                                <p class="card-text text-muted mb-2">
                                    <strong>Type:</strong> {{ $room->roomType->title }}
                                </p>
                                <p class="card-text mb-3">
                                    <strong class="text-primary" style="font-size: 1.25rem;">₱{{ number_format($room->price, 2) }}</strong>
                                    <small class="text-muted">/night</small>
                                </p>

                                {{-- Room Details --}}
                                @if($room->freebies && is_array($room->freebies) && count($room->freebies) > 0)
                                    <div class="mb-3">
                                        <small class="text-muted"><strong>Amenities:</strong></small>
                                        <ul class="list-unstyled small mt-1">
                                            @foreach($room->freebies as $freebie)
                                                <li><i class="fas fa-check-circle text-success"></i> {{ $freebie }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                {{-- Booking Info --}}
                                <div class="alert alert-info alert-sm py-2 px-3" role="alert">
                                    <small>
                                        <strong>Dates:</strong><br>
                                        {{ $checkInDate->format('M d, Y') }} to {{ $checkOutDate->format('M d, Y') }}<br>
                                        <strong>{{ $checkOutDate->diffInDays($checkInDate) }} night(s)</strong>
                                    </small>
                                </div>

                                <div class="d-grid gap-2 mt-3">
                                    <a 
                                        href="{{ route('pages.bookings') }}?room_id={{ $room->id }}&check_in={{ $checkInDate->format('Y-m-d') }}&check_out={{ $checkOutDate->format('Y-m-d') }}" 
                                        class="btn btn-primary btn-sm"
                                    >
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@else
    <div class="alert alert-warning alert-dismissible fade show mt-5" role="alert">
        <i class="fas fa-info-circle"></i>
        <strong>No Available Rooms</strong><br>
        Sorry, no rooms are available for the selected dates and room type. Please try different dates or room types.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
