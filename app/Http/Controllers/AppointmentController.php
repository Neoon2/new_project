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
            'service' => 'nullable|string|max:100',
            'branch' => 'nullable|string|max:100',
            'therapist' => 'nullable|string|max:100',
        ]);

        $user = Auth::user();
        
        // Check for existing pending or ongoing appointments
        $existingAppointment = Appointment::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed', 'ongoing'])
            ->first();
            
        if ($existingAppointment) {
            return redirect()->back()->with('warning', 'You already have a ' . $existingAppointment->status . ' appointment scheduled for ' . $existingAppointment->date . ' at ' . $existingAppointment->time . '. Please complete or cancel your current appointment before booking a new one.');
        }
        
        // Get service name from service ID and increment booking count
        $serviceName = null;
        $serviceId = null;
        if ($request->service) {
            $service = \App\Models\Service::find($request->service);
            if ($service) {
                $serviceName = $service->name;
                $serviceId = $service->id;
                // Increment booking count
                $service->increment('booking_count');
            } else {
                $serviceName = $request->service;
            }
        }
        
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
            'service' => $serviceId ?? $serviceName,
            'branch' => $request->branch ?? null,
            'therapist' => $request->therapist ?? null,
            'status' => 'pending',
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
            'service' => 'nullable|string|max:100',
            'branch' => 'nullable|string|max:100',
            'therapist' => 'nullable|string|max:100',
        ]);

        $user = Auth::user();
        
        // Check for existing pending or ongoing appointments
        $existingAppointment = Appointment::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed', 'ongoing'])
            ->first();
            
        if ($existingAppointment) {
            return redirect()->back()->with('warning', 'You already have a ' . $existingAppointment->status . ' appointment scheduled for ' . $existingAppointment->date . ' at ' . $existingAppointment->time . '. Please complete or cancel your current appointment before booking a new one.');
        }
        
        // Get service name from service ID and increment booking count
        $serviceName = null;
        $serviceId = null;
        if ($request->service) {
            $service = \App\Models\Service::find($request->service);
            if ($service) {
                $serviceName = $service->name;
                $serviceId = $service->id;
                // Increment booking count
                $service->increment('booking_count');
            } else {
                $serviceName = $request->service;
            }
        }
        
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
            'service' => $serviceId ?? $serviceName,
            'branch' => $request->branch ?? null,
            'therapist' => $request->therapist ?? null,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Appointment created successfully.');
    }
    public function acceptAppointment(Appointment $appointment)
    {
        $appointment->update([
            'status' => 'confirmed',
        ]);

        return redirect()->back()->with('success', 'Appointment confirmed successfully.');
    }
    public function cancelAppointment(Appointment $appointment)
    {
        $appointment->update([
            'status' => 'cancelled',
        ]);

        return redirect()->back()->with('success', 'Appointment cancelled successfully.');
    }

    public function getBookingDetails($id)
    {
        $booking = Appointment::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Booking not found']);
        }

        // Add therapist name to booking data
        $bookingData = $booking->toArray();
        
        // Check if therapist field contains an ID (numeric) and fetch the actual name
        if (!empty($booking->therapist)) {
            if (is_numeric($booking->therapist)) {
                // If it's an ID, fetch the therapist name from therapists table
                $therapist = \App\Models\Therapist::find($booking->therapist);
                if ($therapist) {
                    $bookingData['therapist_name'] = $therapist->first_name;
                } else {
                    $bookingData['therapist_name'] = 'Therapist Not Found';
                }
            } else {
                // If it's already a name string, use it directly
                $bookingData['therapist_name'] = $booking->therapist;
            }
        } else {
            $bookingData['therapist_name'] = 'Not Assigned';
        }

        return response()->json([
            'success' => true,
            'booking' => $bookingData
        ]);
    }

    public function cancelBooking($id)
    {
        $booking = Appointment::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Booking not found']);
        }

        if ($booking->status === 'confirmed') {
            return response()->json(['success' => false, 'message' => 'Cannot cancel ongoing session']);
        }

        $booking->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Booking cancelled successfully'
        ]);
    }

    public function rescheduleBooking(Request $request, $id)
    {
        $booking = Appointment::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Booking not found']);
        }

        if ($booking->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Only pending bookings can be rescheduled']);
        }

        $request->validate([
            'date' => 'required|date|after:today',
            'time' => 'required|date_format:H:i'
        ]);

        $booking->update([
            'date' => $request->date,
            'time' => $request->time
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking rescheduled successfully'
        ]);
    }

    public function rebookAppointment(Request $request, $id)
    {
        $booking = Appointment::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Booking not found']);
        }

        if (!in_array($booking->status, ['cancelled', 'completed'])) {
            return response()->json(['success' => false, 'message' => 'Only cancelled or completed bookings can be rebooked']);
        }

        $request->validate([
            'date' => 'required|date|after:today',
            'time' => 'required|date_format:H:i'
        ]);

        // Create new appointment based on the original booking
        $newBooking = Appointment::create([
            'date' => $request->date,
            'time' => $request->time,
            'name' => $booking->name,
            'user_id' => $booking->user_id,
            'contact_number' => $booking->contact_number,
            'home_address' => $booking->home_address,
            'hotel_address' => $booking->hotel_address,
            'type' => $booking->type,
            'landmark' => $booking->landmark,
            'pax' => $booking->pax,
            'hours' => $booking->hours,
            'service' => $booking->service,
            'branch' => $booking->branch,
            'therapist' => $booking->therapist,
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Appointment rebooked successfully',
            'booking_id' => $newBooking->id
        ]);
    }

    public function submitReview(Request $request, $id)
    {
        $booking = Appointment::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Booking not found']);
        }

        if ($booking->status !== 'completed') {
            return response()->json(['success' => false, 'message' => 'Only completed bookings can be reviewed']);
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|min:10|max:1000'
        ]);

        // Check if review already exists
        if ($booking->review_rating || $booking->review_text) {
            return response()->json(['success' => false, 'message' => 'Review already submitted for this booking']);
        }

        // Update booking with review
        $booking->update([
            'review_rating' => $request->rating,
            'review_text' => $request->review,
            'reviewed_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully'
        ]);
    }
}
