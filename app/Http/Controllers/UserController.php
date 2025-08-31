<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function showProfile()
    {
        $Total_Bookings = Appointment::where('user_id', auth()->id())->count();
        $Completed = Appointment::where('user_id', auth()->id())->where('status', 'completed')->count();
        $Pending = Appointment::where('user_id', auth()->id())->where('status', 'pending')->count();
        $Booking_History = Appointment::where('user_id', auth()->id())->get();
        return view('user-Page.user-profile', compact('Total_Bookings', 'Completed', 'Pending', 'Booking_History'));
    }
}
