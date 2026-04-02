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
use App\Http\Controllers\User\RoomReservationsController;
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
    Route::post('/pages/home', [HomeController::class, 'searchAvailableRooms'])->name('rooms.search');
    //User Description routes
    Route::get('/pages/home-description', [DescriptionController::class, 'index']);
    //User Bookings (Make Reservation) routes
    Route::get('/pages/bookings', [BookController::class, 'create'])->name('pages.bookings');
    Route::post('/pages/bookings', [BookController::class, 'store'])->name('bookings.store');
    //User Room Reservations (View Existing) routes
    Route::get('/pages/room-reservations', [RoomReservationsController::class, 'index'])->name('pages.room-reservations');
    Route::post('/pages/room-reservations', [RoomReservationsController::class, 'store'])->name('reservations.store');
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


Route::prefix('api')->group(function () {
    Route::get('/room-types', [RoomTypeController::class, 'index']);
    Route::get('/rooms', [RoomController::class, 'index']);
    Route::get('/description', [DescriptionController::class, 'index']);
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::get('/bookings/{booking}', [BookingController::class, 'show']);
});