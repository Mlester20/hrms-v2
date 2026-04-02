<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;

class BookController extends Controller{
    /**
     * Show the booking form with room details
     */
    public function create(){
        $rooms = Room::all();
        $roomTypes = RoomType::all();
        return view('pages.bookings', compact('rooms', 'roomTypes'));
    }
   
}