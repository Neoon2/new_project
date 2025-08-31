<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
   public function storeHome(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'contact_number' => 'required|string|max:15',
            'home_address' => 'nullable|string|max:255',
            'landmark' => 'nullable|string|max:100',
            'pax' => 'nullable|integer',
            'hours' => 'nullable|integer',
            'branch' => 'nullable|string|max:100',
            'therapist' => 'nullable|string|max:100',
        ]);
        // Store the appointment data in the database

        $user = Auth::user();
        
        Appointment::create([
            'date' => $request->date,
            'name' => $user->first_name . ' ' . $user->last_name,
            'user_id' => $user->id,
            'time' => $request->time,
            'contact_number' => $request->contact_number,
            'home_address' => $request->home_address ?? null,
            'type' => 'home',
            'landmark' => $request->landmark ?? null,
            'pax' => $request->pax ?? null,
            'hours' => $request->hours ?? null,
            'branch' => $request->branch ?? null,
            'therapist' => $request->therapist ?? null,
        ]);

        return redirect()->back()->with('success', 'Booking Successfully.');
    }

     public function storeHotel(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'contact_number' => 'required|string|max:15',
            'hotel_address' => 'nullable|string|max:255',
            'landmark' => 'nullable|string|max:100',
            'pax' => 'nullable|integer',
            'hours' => 'nullable|integer',
            'branch' => 'nullable|string|max:100',
            'therapist' => 'nullable|string|max:100',
        ]);
        // Store the appointment data in the database
       $user = Auth::user();
        
        Appointment::create([
            'date' => $request->date,
            'name' => $user->first_name . ' ' . $user->last_name,
            'user_id' => $user->id,
            'time' => $request->time,
            'contact_number' => $request->contact_number,
            'type' => 'hotel',
            'hotel_address' => $request->hotel_address ?? null,
            'landmark' => $request->landmark ?? null,
            'pax' => $request->pax ?? null,
            'hours' => $request->hours ?? null,
            'branch' => $request->branch ?? null,
            'therapist' => $request->therapist ?? null,
        ]);

        return redirect()->back()->with('success', 'Appointment created successfully.');
    }

}
