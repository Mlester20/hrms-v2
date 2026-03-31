<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::with('user', 'room.roomType')->get();

        // Return JSON for API requests
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'bookings' => $bookings
            ]);
        }

        $user = User::all();
        $room = Room::all();
        return view('admin.bookings', compact('user', 'room', 'bookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //will make it api for the user to book a room, so no need for a form view
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        // Return JSON for API requests
        $booking->load('user', 'room');
        $booking->room->load('roomType');

        return response()->json([
            'success' => true,
            'booking' => $booking
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => ['nullable', 'string', 'in:pending,confirmed,cancelled,completed'],
            'payment_status' => ['nullable', 'string', 'in:pending,paid,refunded,partial'],
        ]);

        // Only update fields that are provided
        $booking->update($validated);

        // Return JSON for AJAX requests
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Booking updated successfully!',
                'booking' => $booking
            ]);
        }

        return redirect()->back()->with('success', 'Booking updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        //
    }
}
