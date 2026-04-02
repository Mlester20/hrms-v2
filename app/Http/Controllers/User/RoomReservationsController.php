<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;

class RoomReservationsController extends Controller
{
    /**
     * Display user's room reservations
     */
    public function index()
    {
        $reservations = Booking::where('user_id', auth()->id())->get();
        $rooms = Room::all();
        $roomTypes = RoomType::all();
        
        return view('pages.room-reservations', compact('reservations', 'rooms', 'roomTypes'));
    }

    /**
     * Create a new room reservation for the user
     */
    public function store(Request $request)
    {
        // Implementation will go here
           
    }
}
