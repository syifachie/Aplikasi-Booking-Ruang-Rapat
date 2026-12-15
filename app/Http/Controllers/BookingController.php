<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function history(Request $request)
    {
        $bookings = Booking::with(['room', 'user'])
            ->latest()
            ->paginate(15);

        $rooms = Room::orderBy('name')->get();

        return view('bookings.history', compact('bookings', 'rooms'));
    }
}