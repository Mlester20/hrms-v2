<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class RoomTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //return the view for listing room types
        $roomTypes = RoomType::all();
        return view('admin.room-types', compact('roomTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validate the request
        $request->validate([
            'title' => 'required|string|max:255',
            'details' => 'nullable|string',
        ]);

        RoomType::create([
            'title' => $request->title,
            'details' => $request->details,
        ]);
        Alert::success('Success', 'Room type created successfully.');
        return redirect()->route('room-types.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RoomType $roomType)
    {
        //validate the request
        $request->validate([
            'title' => 'required|string|max:255',
            'details' => 'nullable|string',
        ]);

        $roomType->update([
            'title' => $request->title,
            'details' => $request->details,
        ]);
        Alert::success('Success', 'Room type updated successfully.');
        return redirect()->route('room-types.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RoomType $roomType)
    {
        $roomType->delete();
        Alert::success('Success', 'Room type deleted successfully.');
        return redirect()->route('room-types.index');
    }
}
