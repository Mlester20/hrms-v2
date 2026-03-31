@extends('layouts.master')

@section('title', 'Bookings')

@section('content')
    @if($message = session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bx bx-check-circle me-2"></i>
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <h5 class="card-header">
            Bookings Management
        </h5>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Room #</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        <tr>
                            <td>{{ $booking->user->name }}</td>
                            <td>{{ $booking->room->roomNumber }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d, Y') }}</td>
                            <td>
                                <form method="POST" action="{{ route('bookings.update', $booking->id) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <select class="form-select form-select-sm" name="status" onchange="this.form.submit()">
                                        <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('bookings.update', $booking->id) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <select class="form-select form-select-sm" name="payment_status" onchange="this.form.submit()">
                                        <option value="pending" {{ $booking->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="paid" {{ $booking->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="partial" {{ $booking->payment_status == 'partial' ? 'selected' : '' }}>Partial</option>
                                        <option value="refunded" {{ $booking->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewBookingModal" 
                                    data-booking-id="{{ $booking->id }}">
                                    <i class="bx bx-eye"></i> View
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- View Booking Modal -->
    <div class="modal fade" id="viewBookingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Booking Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalContent">
                    <div class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Handle modal opening and data loading
        document.getElementById('viewBookingModal').addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const bookingId = button.getAttribute('data-booking-id');
            const modalContent = document.getElementById('modalContent');

            // Fetch booking details via API
            fetch(`/api/bookings/${bookingId}`)
                .then(response => response.json())
                .then(data => {
                    const booking = data.booking;
                    console.log('Booking Data:', booking); // Debug line
                    const checkInDate = new Date(booking.check_in_date);
                    const checkOutDate = new Date(booking.check_out_date);
                    const nights = Math.floor((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24));

                    let html = `
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="mb-2 text-muted fw-bold">BOOKING INFORMATION</h6>
                                <p class="mb-1"><strong>Booking ID:</strong> ${booking.id}</p>

                                
                            </div>
                            <div class="col-md-6">
                                <h6 class="mb-2 text-muted fw-bold">CUSTOMER INFORMATION</h6>
                                <p class="mb-1"><strong>Name:</strong> ${booking.user.name}</p>
                                <p class="mb-1"><strong>Email:</strong> ${booking.user.email}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="mb-2 text-muted fw-bold">ROOM INFORMATION</h6>
                                <p class="mb-1"><strong>Room Number:</strong> ${booking.room.roomNumber}</p>
                                <p class="mb-1"><strong>Room Type:</strong> ${booking.room.room_type.title}</p>
                                <p class="mb-1"><strong>Details:</strong> ${booking.room.room_type.details}</p>
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="mb-2 text-muted fw-bold">BOOKING DATES</h6>
                                <p class="mb-1"><strong>Check-in:</strong> ${checkInDate.toLocaleDateString('en-US', {year: 'numeric', month: 'short', day: 'numeric'})}</p>
                                <p class="mb-1"><strong>Check-out:</strong> ${checkOutDate.toLocaleDateString('en-US', {year: 'numeric', month: 'short', day: 'numeric'})}</p>
                                <p class="mb-1"><strong>Duration:</strong> ${nights} nights</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="mb-2 text-muted fw-bold">PRICING & STATUS</h6>
                                <p class="mb-1"><strong>Total Price:</strong> <span class="text-success fw-bold fs-5">₱${parseFloat(booking.total_price).toFixed(2)}</span></p>
                                <p class="mb-1"><strong>Payment Status:</strong> <span class="badge bg-${booking.payment_status === 'paid' ? 'success' : booking.payment_status === 'pending' ? 'warning' : 'secondary'}">${booking.payment_status.toUpperCase()}</span></p>
                            </div>
                        </div>
                    `;

                    if (booking.special_requests) {
                        html += `
                            <hr>
                            <h6 class="mb-2 text-muted fw-bold">SPECIAL REQUESTS</h6>
                            <p>${booking.special_requests}</p>
                        `;
                    }

                    modalContent.innerHTML = html;
                })
                .catch(error => {
                    console.error('Error:', error);
                    modalContent.innerHTML = '<p class="text-danger">Error loading booking details</p>';
                });
        });
    </script>
@endsection