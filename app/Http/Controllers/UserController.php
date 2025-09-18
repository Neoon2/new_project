<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Therapist;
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
        
        // Get bookings organized by status with service and therapist names
        $PendingBookings = Appointment::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get()
            ->map(function ($booking) {
                // Resolve service name
                if (is_numeric($booking->service)) {
                    $service = \App\Models\Service::find($booking->service);
                    $booking->service = $service ? $service->name : 'Service ID: ' . $booking->service;
                }
                
                // Resolve therapist name
                if (is_numeric($booking->therapist)) {
                    $therapist = Therapist::find($booking->therapist);
                    $booking->therapist = $therapist ? $therapist->full_name : 'Not Assigned';
                } elseif (empty($booking->therapist)) {
                    $booking->therapist = 'Not Assigned';
                }
                
                return $booking;
            });
            
        $ConfirmedBookings = Appointment::where('user_id', auth()->id())
            ->where('status', 'confirmed')
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get()
            ->map(function ($booking) {
                // Resolve service name
                if (is_numeric($booking->service)) {
                    $service = \App\Models\Service::find($booking->service);
                    $booking->service = $service ? $service->name : 'Service ID: ' . $booking->service;
                }
                
                // Resolve therapist name
                if (is_numeric($booking->therapist)) {
                    $therapist = Therapist::find($booking->therapist);
                    $booking->therapist = $therapist ? $therapist->full_name : 'Not Assigned';
                } elseif (empty($booking->therapist)) {
                    $booking->therapist = 'Not Assigned';
                }
                
                return $booking;
            });
            
        $CancelledBookings = Appointment::where('user_id', auth()->id())
            ->where('status', 'cancelled')
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get()
            ->map(function ($booking) {
                // Resolve service name
                if (is_numeric($booking->service)) {
                    $service = \App\Models\Service::find($booking->service);
                    $booking->service = $service ? $service->name : 'Service ID: ' . $booking->service;
                }
                
                // Resolve therapist name
                if (is_numeric($booking->therapist)) {
                    $therapist = Therapist::find($booking->therapist);
                    $booking->therapist = $therapist ? $therapist->full_name : 'Not Assigned';
                } elseif (empty($booking->therapist)) {
                    $booking->therapist = 'Not Assigned';
                }
                
                return $booking;
            });
            
        $CompletedBookings = Appointment::where('user_id', auth()->id())
            ->where('status', 'completed')
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get()
            ->map(function ($booking) {
                // Resolve service name
                if (is_numeric($booking->service)) {
                    $service = \App\Models\Service::find($booking->service);
                    $booking->service = $service ? $service->name : 'Service ID: ' . $booking->service;
                }
                
                // Resolve therapist name
                if (is_numeric($booking->therapist)) {
                    $therapist = Therapist::find($booking->therapist);
                    $booking->therapist = $therapist ? $therapist->full_name : 'Not Assigned';
                } elseif (empty($booking->therapist)) {
                    $booking->therapist = 'Not Assigned';
                }
                
                return $booking;
            });

        // Generate notifications
        $notifications = $this->generateNotifications($user);
        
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
            'CompletedBookings',
            'notifications'
        ));
    }

    private function generateNotifications($user)
    {
        $notifications = [];
        
        // Get recent appointments (last 7 days)
        $recentAppointments = Appointment::where('user_id', $user->id)
            ->where('updated_at', '>=', now()->subDays(7))
            ->orderBy('updated_at', 'desc')
            ->get();

        foreach ($recentAppointments as $appointment) {
            // Check if appointment was recently confirmed
            if ($appointment->status === 'confirmed' && $appointment->updated_at >= now()->subDays(3)) {
                $notifications[] = [
                    'id' => 'confirm_' . $appointment->id,
                    'type' => 'booking_confirmed',
                    'title' => 'Booking Confirmed!',
                    'message' => "Your {$appointment->service} appointment has been accepted.",
                    'details' => [
                        'service' => $appointment->service,
                        'date' => \Carbon\Carbon::parse($appointment->date)->format('M d, Y'),
                        'time' => \Carbon\Carbon::parse($appointment->time)->format('g:i A'),
                        'therapist' => $appointment->therapist ?? 'To be assigned',
                        'duration' => ($appointment->hours * 60) . ' minutes'
                    ],
                    'time' => $appointment->updated_at->diffForHumans(),
                    'icon' => 'fas fa-check-circle',
                    'color' => 'text-green-600'
                ];
            }

            // Check if appointment was recently completed
            if ($appointment->status === 'completed' && $appointment->updated_at >= now()->subDays(2)) {
                $notifications[] = [
                    'id' => 'complete_' . $appointment->id,
                    'type' => 'booking_completed',
                    'title' => 'Session Completed',
                    'message' => "Your {$appointment->service} session has been completed.",
                    'details' => [
                        'service' => $appointment->service,
                        'date' => \Carbon\Carbon::parse($appointment->date)->format('M d, Y'),
                        'time' => \Carbon\Carbon::parse($appointment->time)->format('g:i A'),
                        'therapist' => $appointment->therapist ?? 'N/A'
                    ],
                    'time' => $appointment->updated_at->diffForHumans(),
                    'icon' => 'fas fa-star',
                    'color' => 'text-purple-600'
                ];
            }
        }

        // Add booking summary notification if user has recent bookings
        $totalBookings = Appointment::where('user_id', $user->id)->count();
        if ($totalBookings > 0) {
            $pendingCount = Appointment::where('user_id', $user->id)->where('status', 'pending')->count();
            $confirmedCount = Appointment::where('user_id', $user->id)->where('status', 'confirmed')->count();
            
            if ($pendingCount > 0 || $confirmedCount > 0) {
                array_unshift($notifications, [
                    'id' => 'summary_' . $user->id,
                    'type' => 'booking_summary',
                    'title' => 'Booking Summary',
                    'message' => "You have {$pendingCount} pending and {$confirmedCount} confirmed appointments.",
                    'details' => [
                        'pending' => $pendingCount,
                        'confirmed' => $confirmedCount,
                        'total' => $totalBookings
                    ],
                    'time' => 'Now',
                    'icon' => 'fas fa-calendar-alt',
                    'color' => 'text-blue-600'
                ]);
            }
        }

        return $notifications;
    }
    
    public function showHomepage()
    {
        $services = Service::all();
        return view('user-Page.user-homepage', compact('services'));
    }

    public function showService()
    {
        return view('service');
    }

    public function showAboutUs()
    {
        return view('aboutus');
    }

    public function showWhyUs()
    {
        return view('whyus');
    }

    public function showBranches()
    {
        return view('branches');
    }
}
