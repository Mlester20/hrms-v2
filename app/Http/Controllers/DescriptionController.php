<?php

namespace App\Http\Controllers;

use App\Models\Description;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Http\Request;

class DescriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $descriptions = Description::all();
        
        // Check if it's an API request
        if (request()->wantsJson() || request()->is('api/*')) {
            return response()->json($descriptions);
        }
        
        return view('admin.home-description', compact('descriptions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validate the request
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);
        
        //create a new description
        Description::create([
            'title' => $request->title,
            'content' => $request->content,
            'is_active' => $request->has('is_active') ? $request->is_active : false,
        ]);
        Alert::success('Success', 'Description created successfully');
        return redirect()->route('home-description.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Description $description)
    {
        //validate the request
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);
        
        //update the description
        $description->update([
            'title' => $request->title,
            'content' => $request->content,
            'is_active' => $request->has('is_active') ? $request->is_active : false,
        ]);
        Alert::success('Success', 'Description updated successfully');
        return redirect()->route('home-description.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Description $description)
    {
        $description->delete();
        Alert::success('Success', 'Description deleted successfully');
        return redirect()->route('home-description.index');
    }
}
