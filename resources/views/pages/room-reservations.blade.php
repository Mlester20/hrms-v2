@extends('layouts.user')

@section('title', 'My Room Reservations')

@section('content')

<div class="container py-4 bg-gray-400">

    <h3 class="text-center mb-4">My Room Reservations</h3>

    @if($reservations->isEmpty())
        <div class="text-center py-5">
            <h5 class="text-muted">No reservations yet.</h5>
        </div>
    @else

        <div class="row g-4">
            @foreach($reservations as $booking)

                <div class="col-md-6 col-lg-4">
                    <div class="card booking-card h-100">

                        {{-- Header --}}
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Room #{{ $booking->room->roomNumber }}</span>
                                   
                            <span class="badge 
                                @if($booking->status == 'pending') bg-warning
                                @elseif($booking->status == 'confirmed') bg-success
                                @elseif($booking->status == 'cancelled') bg-danger
                                @else bg-secondary
                                @endif
                            ">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>

                        {{-- Body --}}
                        <div class="card-body">

                            <p class="mb-1">
                                <i class="bi bi-calendar-check"></i>
                                <strong>Check-in:</strong> {{ $booking->check_in_date ? $booking->check_in_date->format('M d, Y') : 'N/A' }}
                            </p>

                            <p class="mb-1">
                                <i class="bi bi-calendar-x"></i>
                                <strong>Check-out:</strong> {{ $booking->check_out_date ? $booking->check_out_date->format('M d, Y') : 'N/A' }}
                            </p>

                            <p class="mb-2">
                                <strong>Total:</strong> ₱{{ number_format($booking->total_price, 2) }}
                            </p>

                            <span class="badge 
                                @if($booking->payment_status == 'paid') bg-success
                                @elseif($booking->payment_status == 'partially_paid') bg-info
                                @else bg-secondary
                                @endif
                            ">
                                {{ ucfirst(str_replace('_', ' ', $booking->payment_status)) }}
                            </span>

                        </div>

                        {{-- Footer --}}
                        <div class="card-footer text-end bg-white border-0">
                            <button 
                                class="btn btn-outline-primary btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#bookingModal{{ $booking->id }}">
                                View Details
                            </button>
                        </div>

                    </div>
                </div>

                {{-- 🔍 Modal --}}
                <div class="modal fade" id="bookingModal{{ $booking->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title">Booking Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">

                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Room:</strong> {{ $booking->room->roomNumber }}</p>
                                        <p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>
                                        <p><strong>Payment:</strong> {{ ucfirst(str_replace('_', ' ', $booking->payment_status)) }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <p><strong>Check-in:</strong> {{ $booking->check_in_date->format('M d, Y') }}</p>
                                        <p><strong>Check-out:</strong> {{ $booking->check_out_date->format('M d, Y') }}</p>
                                        <p><strong>Total Price:</strong> ₱{{ number_format($booking->total_price, 2) }}</p>
                                    </div>
                                </div>

                                <hr>

                                <div>
                                    <strong>Special Requests:</strong>
                                    <p class="text-muted">
                                        {{ $booking->special_requests ?? 'No special requests.' }}
                                    </p>
                                </div>

                                <div>
                                    <strong>Booked On:</strong>
                                    <p>{{ $booking->created_at ? $booking->created_at->format('M d, Y h:i A') : 'N/A' }}</p>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>

            @endforeach
        </div>

    @endif

</div>



@endsection
