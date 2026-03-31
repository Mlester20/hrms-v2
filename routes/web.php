<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\DescriptionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\User\BookController;
use App\Http\Controllers\User\HomeController;
use Illuminate\Support\Facades\Route;

// Public routes - Authentication
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('auth');
    })->name('welcome');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

// Authenticated user routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User home page
    Route::get('/pages/home', [HomeController::class, 'index'])->name('home');
    //User Description routes
    Route::get('/pages/home-description', [DescriptionController::class, 'index']);
    //User Book routes
    Route::get('/pages/bookings', [BookController::class, 'index'])->name('pages.bookings');
});

// Admin routes - protected by admin middleware
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    //Room type resource routes
    Route::resource('room-types', RoomTypeController::class);
    //Room resource routes
    Route::resource('rooms', RoomController::class);
    //Description resource routes
    Route::resource('home-description', DescriptionController::class);
    //All user management routes
    Route::resource('users', UserController::class);
    //Booking resource routes
    Route::resource('bookings', BookingController::class);

    // Admin profile routes
    Route::get('/profile', [AdminProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::patch('/profile', [AdminProfileController::class, 'update'])->name('admin.profile.update');
    Route::delete('/profile', [AdminProfileController::class, 'destroy'])->name('admin.profile.destroy');
});

//Api routes - user can access these without admin middleware, but they require authentication
// These routes are used by the frontend to fetch data for room types, rooms, and home description
// They are prefixed with 'api' to distinguish them from web routes and can be accessed at /api/room-types, /api/rooms, and /api/home-description
//later on will implement caching for these routes to improve performance, as this data does not change frequently, api to book a room will also be added here 
// implment pagination for room types and rooms if the data grows too large
// also will add more detailed error handling and response formatting for these api routes to make it easier for the frontend to consume the data and handle errors gracefully
//implementing sooner the logic when not available rooms are not returned in the api response for rooms, and also will add filtering options for room types and rooms in the api routes to allow the frontend to fetch only the data it needs based on user preferences and search criteria 
Route::prefix('api')->group(function () {
    Route::get('/room-types', [RoomTypeController::class, 'index']);
    Route::get('/rooms', [RoomController::class, 'index']);
    Route::get('/description', [DescriptionController::class, 'index']);
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::get('/bookings/{booking}', [BookingController::class, 'show']);
});