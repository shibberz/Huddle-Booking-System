<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Models\Booking; 
use Illuminate\Support\Facades\Auth;

// Guest view
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Login Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Registration Routes
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);


// PROTECTED ROUTES (Must be logged in)
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // User Dashboard
    Route::get('/dashboard', function () {
        // Fetch bookings for the logged-in user
        $bookings = Booking::where('user_id', Auth::id())->get();
        return view('dashboard', compact('bookings'));
    })->name('dashboard');

    // Profile Routes
    if (class_exists(ProfileController::class)) {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    }

    // BOOKING SYSTEM
    Route::get('/booking/calendar', [BookingController::class, 'showCalendar'])->name('booking.calendar');
    Route::get('/booking/time', [BookingController::class, 'showTimes'])->name('booking.time');
    Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
    Route::delete('/booking/{id}', [BookingController::class, 'destroy'])->name('booking.destroy');

    // ADMIN ROUTES
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/transactions', [AdminController::class, 'transactions'])->name('admin.transactions');
    Route::get('/admin/notifications', [AdminController::class, 'notifications'])->name('admin.notifications');

});