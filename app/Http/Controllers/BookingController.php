<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // 1. Show the Calendar
    public function showCalendar(Request $request)
    {
        $roomName = $request->query('room'); 
        $date = Carbon::now();
        $daysInMonth = $date->daysInMonth;
        $startOfWeek = $date->copy()->startOfMonth()->dayOfWeek;

        $days = [];

        for ($i = 0; $i < $startOfWeek; $i++) {
            $days[] = ['date' => null, 'number' => null, 'is_bookable' => false];
        }

        for ($i = 1; $i <= $daysInMonth; $i++) {
            $currentDay = $date->copy()->setDay($i);
            $isBookable = $currentDay->isFuture() || 
                          ($currentDay->isToday() && Carbon::now()->hour < 17);

            $days[] = [
                'number' => $i,
                'date' => $currentDay->format('Y-m-d'),
                'is_bookable' => $isBookable
            ];
        }

        return view('booking.calendar', [
            'days' => $days,
            'roomName' => $roomName,
            'monthName' => $date->format('F'),
            'year' => $date->format('Y')
        ]);
    }

    // 2. Show the Time Slots
    public function showTimes(Request $request)
    {
        $room = $request->query('room');
        $date = $request->query('date');

        if (!$room || !$date) {
            return redirect()->route('booking.calendar');
        }

        // Only pull slots that are 'accepted'
        $takenSlots = Booking::where('room_name', $room)
                             ->where('booking_date', $date)
                             ->where('status', 'accepted') 
                             ->pluck('time_slot')
                             ->toArray();

        return view('booking.times', compact('room', 'date', 'takenSlots'));
    }

    // 3. Save the Booking
    public function store(Request $request)
    {
        $request->validate([
            'room' => 'required',
            'date' => 'required|date',
            'time' => 'required',
        ]);

        // Check availability against 'accepted' bookings only
        $exists = Booking::where('room_name', $request->room)
                         ->where('booking_date', $request->date)
                         ->where('time_slot', $request->time)
                         ->where('status', 'accepted')
                         ->exists();

        if ($exists) {
            return back()->with('error', 'Sorry! This slot was just booked by someone else.');
        }

        // Explicitly set status to 'accepted'
        Booking::create([
            'user_id' => Auth::id(),
            'room_name' => $request->room,
            'booking_date' => $request->date,
            'time_slot' => $request->time,
            'status' => 'accepted', 
        ]);

        return redirect()->route('dashboard')->with('status', 'Booking Confirmed!');
    }

    // 4. Cancel Booking
    public function destroy($id)
    {
        $booking = \App\Models\Booking::findOrFail($id);

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        // Updates the DB and continues the script
        $booking->update(['status' => 'cancelled']);

        // Sends the user back to the dashboard with a success message
        return back()->with('status', 'Booking Cancelled Successfully!');
    }
}