<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;

class AdminController extends Controller
{
    // ADMIN DASHBOARD (Statistics)

    public function index()
    {
        if (auth()->user()->user_type_id !== 1) {
            return redirect('/dashboard');
        }

        // Stats for the dashboard
        $totalBookings = Booking::count();
        $todayBookings = Booking::whereDate('booking_date', Carbon::today())->count();
        
        // Activity for the last 7 days
        $dailyStats = Booking::selectRaw('booking_date, count(*) as total')
            ->groupBy('booking_date')
            ->orderBy('booking_date', 'desc')
            ->take(7)
            ->get();

        return view('admin.dashboard', compact('totalBookings', 'todayBookings', 'dailyStats'));
    }

    // Displays every booking in the system
    public function transactions()
    {
        if (auth()->user()->user_type_id !== 1) {
            return redirect('/dashboard')->with('error', 'Unauthorized access.');
        }

        // Fetch all bookings with user data
        $bookings = Booking::with('user')->latest()->get(); 
        return view('admin.transactions', compact('bookings'));
    }

    // ADMIN NOTIFICATIONS //
    public function notifications()
    {
        if (auth()->user()->user_type_id !== 1) {
            return redirect('/dashboard');
        }

        $notifications = Booking::with('user')->latest('updated_at')->get();
        return view('admin.notifications', compact('notifications'));
    }
}