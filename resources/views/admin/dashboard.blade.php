@extends('layouts.master')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="row">
        <!-- Stat Cards -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar bg-light-primary p-50 me-3">
                            <span class="avatar-initial rounded-circle bg-primary"><i class="bx bx-building"></i></span>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="mb-0">{{ $totalRooms }}</h3>
                            <small class="text-muted">Total Rooms</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar bg-light-success p-50 me-3">
                            <span class="avatar-initial rounded-circle bg-success"><i class="bx bx-check"></i></span>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="mb-0">{{ $availableRooms }}</h3>
                            <small class="text-muted">Available Rooms</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar bg-light-warning p-50 me-3">
                            <span class="avatar-initial rounded-circle bg-warning"><i class="bx bx-calendar"></i></span>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="mb-0">{{ $totalBookings }}</h3>
                            <small class="text-muted">Total Bookings</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar bg-light-info p-50 me-3">
                            <span class="avatar-initial rounded-circle bg-info"><i class="bx bx-peso"></i></span>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="mb-0">₱{{ number_format($totalRevenue, 0) }}</h3>
                            <small class="text-muted">Total Revenue</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Booking Status Chart -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Booking Status Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="bookingStatusChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Payment Status Chart -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Payment Status Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="paymentStatusChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Revenue Trend Chart -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Booking Revenue Trend (Past 7 Days)</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueTrendChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Room Type Distribution -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Bookings by Room Type</h5>
                </div>
                <div class="card-body">
                    <canvas id="roomTypeChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Booking Status Chart
        const bookingStatusCtx = document.getElementById('bookingStatusChart').getContext('2d');
        new Chart(bookingStatusCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($bookingStatusLabels) !!},
                datasets: [{
                    data: {!! json_encode($bookingStatusData) !!},
                    backgroundColor: [
                        '#FFC107',
                        '#28A745',
                        '#DC3545',
                        '#6C757D'
                    ],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Payment Status Chart
        const paymentStatusCtx = document.getElementById('paymentStatusChart').getContext('2d');
        new Chart(paymentStatusCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($paymentStatusLabels) !!},
                datasets: [{
                    data: {!! json_encode($paymentStatusData) !!},
                    backgroundColor: [
                        '#FFC107',
                        '#28A745',
                        '#17A2B8',
                        '#6C757D'
                    ],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Revenue Trend Chart
        const revenueTrendCtx = document.getElementById('revenueTrendChart').getContext('2d');
        new Chart(revenueTrendCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($revenueTrendLabels) !!},
                datasets: [{
                    label: 'Revenue (₱)',
                    data: {!! json_encode($revenueTrendData) !!},
                    borderColor: '#696cff',
                    backgroundColor: 'rgba(105, 108, 255, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 2,
                    pointRadius: 4,
                    pointBackgroundColor: '#696cff',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₱' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // Room Type Chart
        const roomTypeCtx = document.getElementById('roomTypeChart').getContext('2d');
        new Chart(roomTypeCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($roomTypeLabels) !!},
                datasets: [{
                    label: 'Bookings',
                    data: {!! json_encode($roomTypeData) !!},
                    backgroundColor: '#696cff',
                    borderColor: '#696cff',
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection

