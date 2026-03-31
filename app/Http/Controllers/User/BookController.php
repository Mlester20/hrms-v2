<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;

class BookController extends Controller{
    public function index(){
        $bookings = Booking::where('user_id', auth()->id())->get();
        $rooms = Room::all();
        $roomTypes = RoomType::all();
        return view('pages.bookings', compact('bookings', 'rooms', 'roomTypes'));
    }

    // function to create a reservations for the user
    public function store(Request $request){

    }

}