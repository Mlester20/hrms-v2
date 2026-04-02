<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Description;
use App\Models\RoomType;
use App\Models\Room;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Display the home page with descriptions and rooms gallery.
     */
    public function index()
    {
        $descriptions = Description::all();
        $roomTypes = RoomType::all();
        $rooms = Room::with('roomType')->get();
        
        return view('pages.home', compact('descriptions', 'roomTypes', 'rooms'));
    }

    /**
     * Search for available rooms based on date range and room type.
     */
    public function searchAvailableRooms(Request $request)
    {
        try {
            // Validate input
            $validated = $request->validate([
                'check_in_date' => 'required|date|after_or_equal:today',
                'check_out_date' => 'required|date|after:check_in_date',
                'room_type_id' => 'nullable|exists:room_types,id',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // If AJAX request, return JSON with errors
            if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'success' => false,
                    'errors' => $e->errors(),
                ], 422);
            }
            throw $e;
        }

        $checkInDate = Carbon::parse($validated['check_in_date']);
        $checkOutDate = Carbon::parse($validated['check_out_date']);
        $roomTypeId = $validated['room_type_id'];

        // Query available rooms
        $availableRooms = Room::with('roomType')
            ->whereDoesntHave('bookings', function ($query) use ($checkInDate, $checkOutDate) {
                $query->whereIn('status', ['pending', 'confirmed'])
                    ->where('check_in_date', '<=', $checkOutDate)
                    ->where('check_out_date', '>=', $checkInDate);
            });

        // Filter by room type if selected
        if ($roomTypeId) {
            $availableRooms->where('room_type_id', $roomTypeId);
        }

        $availableRooms = $availableRooms->get();
        $roomTypes = RoomType::all();
        $descriptions = Description::all();

        // If AJAX request, return JSON with rendered HTML
        if ($request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            $html = view('partials.search-results', compact('availableRooms', 'checkInDate', 'checkOutDate'))->render();
            
            return response()->json([
                'success' => true,
                'html' => $html,
            ]);
        }

        return view('pages.home', compact('descriptions', 'availableRooms', 'roomTypes', 'checkInDate', 'checkOutDate'));
    }
}
