<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Room;

// select 3 rooms and return to the home page ui
class RoomController extends Controller{
    /**
     * Display 3 rooms.
     */
    public function index(){
        $rooms = Room::take(3)->get();
        return view('pages.home', compact('rooms'));
    }
}