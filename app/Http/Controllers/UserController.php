<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function showProfile()
    {
        $user = auth()->user();
        
        // Get booking counts by status
        $Total_Bookings = Appointment::where('user_id', auth()->id())->count();
        $Pending = Appointment::where('user_id', auth()->id())->where('status', 'pending')->count();
        $Confirmed = Appointment::where('user_id', auth()->id())->where('status', 'confirmed')->count();
        $Cancelled = Appointment::where('user_id', auth()->id())->where('status', 'cancelled')->count();
        $Completed = Appointment::where('user_id', auth()->id())->where('status', 'completed')->count();
        
        // Get bookings organized by status
        $PendingBookings = Appointment::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();
            
        $ConfirmedBookings = Appointment::where('user_id', auth()->id())
            ->where('status', 'confirmed')
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();
            
        $CancelledBookings = Appointment::where('user_id', auth()->id())
            ->where('status', 'cancelled')
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();
            
        $CompletedBookings = Appointment::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();
        
        return view('user-Page.user-profile', compact(
            'user',
            'Total_Bookings', 
            'Pending', 
            'Confirmed', 
            'Cancelled', 
            'Completed',
            'PendingBookings',
            'ConfirmedBookings', 
            'CancelledBookings',
            'CompletedBookings'
        ));
    }
    
    public function showHomepage()
    {
        $services = Service::all();
        return view('user-Page.user-homepage', compact('services'));
    }

    public function showService()
    {
        return view('user-Page.user-services');
    }

    public function showAboutUs()
    {
        return view('user-Page.user-aboutus');
    }

    public function showWhyUs()
    {
        return view('user-Page.user-whyus');
    }

    public function showBranches()
    {
        return view('user-Page.user-branches');
    }
}
