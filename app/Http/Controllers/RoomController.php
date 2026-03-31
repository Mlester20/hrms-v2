<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rooms = Room::with('roomType')->get();
        $roomTypes = RoomType::all();
        return view('admin.rooms', compact('rooms', 'roomTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'RoomNumber' => 'required|string|unique:rooms,RoomNumber',
            'room_type_id' => 'required|exists:room_types,id',
            'price' => 'required|numeric|min:0',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'freebies' => 'nullable|string',
        ]);

        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('rooms', 'public');
                $images[] = $path;
            }
        }

        $freebies = $request->freebies ? array_filter(array_map('trim', explode(',', $request->freebies))) : [];

        Room::create([
            'roomNumber' => $request->roomNumber,
            'room_type_id' => $request->room_type_id,
            'price' => $request->price,
            'images' => $images,
            'freebies' => $freebies,
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Room $room)
    {
        $request->validate([
            'roomNumber' => 'required|string|unique:rooms,RoomNumber,' . $room->id,
            'room_type_id' => 'required|exists:room_types,id',
            'price' => 'required|numeric|min:0',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'freebies' => 'nullable|string',
        ]);

        // Handle images
        $images = $room->images ?? [];
        
        // Delete old images if new ones uploaded
        if ($request->hasFile('images')) {
            foreach ($images as $image) {
                Storage::disk('public')->delete($image);
            }
            $images = [];
            
            foreach ($request->file('images') as $image) {
                $path = $image->store('rooms', 'public');
                $images[] = $path;
            }
        }

        $freebies = $request->freebies ? array_filter(array_map('trim', explode(',', $request->freebies))) : [];

        $room->update([
            'RoomNumber' => $request->RoomNumber,
            'room_type_id' => $request->room_type_id,
            'price' => $request->price,
            'images' => $images,
            'freebies' => $freebies,
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room)
    {
        // Delete associated images
        if ($room->images) {
            foreach ($room->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully.');
    }
}
