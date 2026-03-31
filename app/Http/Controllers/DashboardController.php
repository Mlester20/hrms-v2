<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Total stats
        $totalRooms = Room::count();
        $totalBookings = Booking::count();
        $availableRooms = Room::whereDoesntHave('bookings', function ($query) {
            $query->where('status', '!=', 'cancelled');
        })->count();
        $totalRevenue = Booking::where('payment_status', 'paid')->sum('total_price');

        // Booking Status Distribution
        $bookingStatusData = [
            Booking::where('status', 'pending')->count(),
            Booking::where('status', 'confirmed')->count(),
            Booking::where('status', 'cancelled')->count(),
            Booking::where('status', 'completed')->count(),
        ];
        $bookingStatusLabels = ['Pending', 'Confirmed', 'Cancelled', 'Completed'];

        // Payment Status Distribution
        $paymentStatusData = [
            Booking::where('payment_status', 'pending')->count(),
            Booking::where('payment_status', 'paid')->count(),
            Booking::where('payment_status', 'partial')->count(),
            Booking::where('payment_status', 'refunded')->count(),
        ];
        $paymentStatusLabels = ['Pending', 'Paid', 'Partial', 'Refunded'];

        // Revenue Trend (Past 7 days)
        $revenueTrendLabels = [];
        $revenueTrendData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $revenueTrendLabels[] = $date->format('M d');
            $revenue = Booking::whereDate('created_at', $date)
                ->where('payment_status', 'paid')
                ->sum('total_price');
            $revenueTrendData[] = $revenue;
        }

        // Room Type Distribution
        $roomTypes = RoomType::withCount('rooms')->get();
        $roomTypeLabels = $roomTypes->pluck('title')->toArray();
        $roomTypeData = [];
        
        foreach ($roomTypes as $roomType) {
            $count = Booking::whereHas('room', function ($query) use ($roomType) {
                $query->where('room_type_id', $roomType->id);
            })->count();
            $roomTypeData[] = $count;
        }

        return view('admin.dashboard', [
            'totalRooms' => $totalRooms,
            'availableRooms' => $availableRooms,
            'totalBookings' => $totalBookings,
            'totalRevenue' => $totalRevenue,
            'bookingStatusData' => $bookingStatusData,
            'bookingStatusLabels' => $bookingStatusLabels,
            'paymentStatusData' => $paymentStatusData,
            'paymentStatusLabels' => $paymentStatusLabels,
            'revenueTrendLabels' => $revenueTrendLabels,
            'revenueTrendData' => $revenueTrendData,
            'roomTypeLabels' => $roomTypeLabels,
            'roomTypeData' => $roomTypeData,
        ]);
    }
}
