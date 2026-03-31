<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Description;

class HomeController extends Controller
{
    /**
     * Display the home page with descriptions.
     */
    public function index()
    {
        $descriptions = Description::all();
        
        return view('pages.home', compact('descriptions'));
    }
}
