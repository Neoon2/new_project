<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showAppointment()
    {
        $appointments = Appointment::with(['user', 'service'])->orderBy('created_at', 'desc')->get()->map(function ($appointment) {
            // Handle service relationship properly
            $service = null;
            $serviceName = 'Unknown Service';
            $servicePrice = 0;
            
            // Check if service field contains an ID (numeric) or service name (string)
            if (is_numeric($appointment->service)) {
                // Service field contains ID
                $service = Service::find($appointment->service);
                if ($service) {
                    $serviceName = $service->name;
                    $servicePrice = $service->price;
                }
            } else {
                // Service field contains name, find by name
                $service = Service::where('name', 'LIKE', '%' . $appointment->service . '%')->first();
                if ($service) {
                    $serviceName = $service->name;
                    $servicePrice = $service->price;
                } else {
                    // Try to match common service names
                    $serviceMap = [
                        'swedish' => 'Swedish Massage',
                        'thai' => 'Thai Massage', 
                        'combination' => 'Combination Massage',
                        'signature' => 'J4Win Signature Massage',
                        'couple' => 'Couple Massage',
                        'prenatal' => 'Pre-natal Massage'
                    ];
                    
                    $lowerService = strtolower($appointment->service);
                    if (isset($serviceMap[$lowerService])) {
                        $service = Service::where('name', $serviceMap[$lowerService])->first();
                        if ($service) {
                            $serviceName = $service->name;
                            $servicePrice = $service->price;
                        }
                    }
                }
            }
            
            return [
                'id' => $appointment->id,
                'name' => $appointment->name,
                'email' => $appointment->user->email ?? 'N/A',
                'phone' => $appointment->contact_number ?? $appointment->user->phone ?? 'N/A',
                'service' => $serviceName,
                'price' => $servicePrice,
                'hours' => $appointment->hours,
                'therapist' => $appointment->therapist,
                'time' => $appointment->time,
                'date' => $appointment->date,
                'status' => $appointment->status,
                'branch' => $appointment->branch,
                'address' => $appointment->type === 'home' ? $appointment->home_address : ($appointment->type === 'hotel' ? $appointment->hotel_address : null),
                'service_type' => $appointment->type,
                'landmark' => $appointment->landmark,
                'pax' => $appointment->pax,
                'created_at' => $appointment->created_at,
                'user_id' => $appointment->user_id,
                'notes' => null // Add if you have a notes field
            ];
        });

        // Group appointments by status
        $appointmentsByStatus = [
            'upcoming' => $appointments->where('status', 'pending'),
            'confirmed' => $appointments->where('status', 'confirmed'),
            'cancelled' => $appointments->where('status', 'cancelled'),
            'completed' => $appointments->where('status', 'completed')
        ];

        // Get counts for each status
        $statusCounts = [
            'upcoming' => $appointmentsByStatus['upcoming']->count(),
            'confirmed' => $appointmentsByStatus['confirmed']->count(),
            'cancelled' => $appointmentsByStatus['cancelled']->count(),
            'completed' => $appointmentsByStatus['completed']->count()
        ];
        
        return view('admin.admin-appointment', compact('appointments', 'appointmentsByStatus', 'statusCounts'));
    }

    public function updateAppointmentStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed'
        ]);

        $oldStatus = $appointment->status;
        
        $appointment->update([
            'status' => $request->status,
            'updated_at' => now() // Ensure updated_at is refreshed for notification system
        ]);

        // Set success message based on status
        $statusMessages = [
            'confirmed' => 'Appointment confirmed successfully! Customer will be notified.',
            'cancelled' => 'Appointment cancelled successfully!',
            'completed' => 'Appointment marked as completed! Customer will be notified.',
            'pending' => 'Appointment reactivated successfully!'
        ];

        return redirect()->route('admin.appointment')->with('success', $statusMessages[$request->status]);
    }


    public function showDashboard()
    {
        $dailyAppointments = Appointment::whereDate('created_at', Carbon::today())->count();
        $now = Carbon::now();
        $twoHoursLater = $now->copy()->addHours(2);

        $upcomingAppointments = Appointment::whereRaw("STR_TO_DATE(CONCAT(date, ' ', time), '%Y-%m-%d %H:%i:%s') >= ?", [$twoHoursLater])
            ->count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $confirmedAppointments = Appointment::where('status', 'confirmed')->count();
        $cancelledAppointments = Appointment::where('status', 'cancelled')->count();

        $newUsersToday = User::whereDate('created_at', Carbon::today())->count();
        $newUsersYesterday = User::whereDate('created_at', Carbon::yesterday())->count();

        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        // Get counts for this week
        $serviceCountsWeek = Appointment::selectRaw("
    SUM(CASE WHEN service = 'swedish' THEN 1 ELSE 0 END) as swedish_count,
    SUM(CASE WHEN service = 'thai' THEN 1 ELSE 0 END) as thai_count,
    SUM(CASE WHEN service = 'combination' THEN 1 ELSE 0 END) as combination_count
")->whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
            ->first();

        $counts = [
            'swedish' => $serviceCountsWeek->swedish_count,
            'thai' => $serviceCountsWeek->thai_count,
            'combination' => $serviceCountsWeek->combination_count,
        ];

        // Sort services by count descending
        arsort($counts);

        $popularServices = array_keys($counts); // ordered: most -> second -> third
        $popularCounts = array_values($counts);

        $mostPopularService = $popularServices[0];
        $mostPopularCount = $popularCounts[0];

        $secondMostPopularService = $popularServices[1];
        $secondMostPopularCount = $popularCounts[1];

        $thirdMostPopularService = $popularServices[2];
        $thirdMostPopularCount = $popularCounts[2];


        return view('admin.admin-dashboard', compact(
            'dailyAppointments',
            'upcomingAppointments',
            'pendingAppointments',
            'confirmedAppointments',
            'cancelledAppointments',
            'newUsersToday',
            'newUsersYesterday',
            'mostPopularService',
            'mostPopularCount',
            'secondMostPopularService',
            'secondMostPopularCount',
            'thirdMostPopularService',
            'thirdMostPopularCount'
        ));
    }

    public function showAnalytics()
    {
        // Calculate total revenue from accepted/confirmed bookings
        $confirmedAppointments = Appointment::where('status', 'confirmed')->get();
        
        // Debug: Log appointment details
        \Log::info('Confirmed appointments count: ' . $confirmedAppointments->count());
        foreach ($confirmedAppointments as $appointment) {
            \Log::info('Appointment ID: ' . $appointment->id . ', Service: ' . $appointment->service . ', Hours: ' . ($appointment->hours ?? 'null'));
        }
        
        $totalRevenue = $confirmedAppointments->sum(function ($appointment) {
                $servicePrice = 0;
                
                // Handle service field - could be ID or name
                if (is_numeric($appointment->service)) {
                    $service = Service::find($appointment->service);
                    if ($service) {
                        $servicePrice = $service->price;
                    }
                } else {
                    // Try to find service by name
                    $service = Service::where('name', 'LIKE', '%' . $appointment->service . '%')->first();
                    if ($service) {
                        $servicePrice = $service->price;
                    } else {
                        // Default price for common services if not found in database
                        $servicePrice = 1000; // Standard massage price
                    }
                }
                
                // Calculate revenue with hourly surcharge for bookings > 2 hours
                $hours = $appointment->hours ?? 1;
                $calculatedRevenue = $servicePrice;
                
                // Add ₱500 per hour for each hour exceeding 2 hours
                if ($hours > 2) {
                    $extraHours = $hours - 2;
                    $calculatedRevenue += ($extraHours * 500);
                }
                
                // Debug log
                \Log::info("Appointment {$appointment->id}: Service Price: {$servicePrice}, Hours: {$hours}, Revenue: {$calculatedRevenue}");
                
                return $calculatedRevenue;
            });

        // Count only confirmed appointments for accurate metrics
        $totalAppointments = Appointment::where('status', 'confirmed')->count();

        // Count new clients from confirmed appointments in last 6 months
        $newClients = Appointment::where('status', 'confirmed')
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->distinct('user_id')
            ->count('user_id');

        return view('admin.admin-reports', compact(
            'totalRevenue',
            'totalAppointments',
            'newClients'
        ));
    }
    public function storeService(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Service::create([
            'name' => $request->input('name'),
            'price' => $request->input('price'),
            'description' => $request->input('description'),
        ]);

        return redirect()->back()->with('success', 'Service created successfully.');
    }

    public function getChartData(Request $request)
    {
        $period = $request->get('period', 30);
        $endDate = Carbon::now();
        $startDate = $endDate->copy()->subDays($period);

        // Get appointments within the period
        $appointments = Appointment::whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at')
            ->get();

        // Prepare data arrays
        $labels = [];
        $revenueData = [];
        $appointmentData = [];

        if ($period <= 7) {
            // Daily data for last 7 days
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $labels[] = $date->format('M j');
                
                $dayAppointments = $appointments->filter(function ($appointment) use ($date) {
                    return $appointment->created_at->isSameDay($date);
                });
                
                $dayRevenue = $dayAppointments->sum(function ($appointment) {
                    $service = Service::find($appointment->service);
                    $servicePrice = $service ? $service->price : 1000;
                    
                    // Add ₱500 per hour for each hour exceeding 2 hours
                    $hours = $appointment->hours ?? 1;
                    if ($hours > 2) {
                        $extraHours = $hours - 2;
                        $servicePrice += ($extraHours * 500);
                    }
                    
                    return $servicePrice;
                });
                
                $revenueData[] = $dayRevenue;
                $appointmentData[] = $dayAppointments->count();
            }
        } elseif ($period <= 30) {
            // Weekly data for last 30 days
            for ($i = 3; $i >= 0; $i--) {
                $weekStart = Carbon::now()->subWeeks($i)->startOfWeek();
                $weekEnd = Carbon::now()->subWeeks($i)->endOfWeek();
                $labels[] = 'Week ' . (4 - $i);
                
                $weekAppointments = $appointments->filter(function ($appointment) use ($weekStart, $weekEnd) {
                    return $appointment->created_at->between($weekStart, $weekEnd);
                });
                
                $weekRevenue = $weekAppointments->sum(function ($appointment) {
                    $service = Service::find($appointment->service);
                    $servicePrice = $service ? $service->price : 1000;
                    
                    // Add ₱500 per hour for each hour exceeding 2 hours
                    $hours = $appointment->hours ?? 1;
                    if ($hours > 2) {
                        $extraHours = $hours - 2;
                        $servicePrice += ($extraHours * 500);
                    }
                    
                    return $servicePrice;
                });
                
                $revenueData[] = $weekRevenue;
                $appointmentData[] = $weekAppointments->count();
            }
        } elseif ($period <= 90) {
            // Monthly data for last 3 months
            for ($i = 2; $i >= 0; $i--) {
                $monthStart = Carbon::now()->subMonths($i)->startOfMonth();
                $monthEnd = Carbon::now()->subMonths($i)->endOfMonth();
                $labels[] = $monthStart->format('M Y');
                
                $monthAppointments = $appointments->filter(function ($appointment) use ($monthStart, $monthEnd) {
                    return $appointment->created_at->between($monthStart, $monthEnd);
                });
                
                $monthRevenue = $monthAppointments->sum(function ($appointment) {
                    $service = Service::find($appointment->service);
                    $servicePrice = $service ? $service->price : 1000;
                    
                    // Add ₱500 per hour for each hour exceeding 2 hours
                    $hours = $appointment->hours ?? 1;
                    if ($hours > 2) {
                        $extraHours = $hours - 2;
                        $servicePrice += ($extraHours * 500);
                    }
                    
                    return $servicePrice;
                });
                
                $revenueData[] = $monthRevenue;
                $appointmentData[] = $monthAppointments->count();
            }
        } else {
            // Quarterly data for last year
            for ($i = 3; $i >= 0; $i--) {
                $quarterStart = Carbon::now()->subQuarters($i)->startOfQuarter();
                $quarterEnd = Carbon::now()->subQuarters($i)->endOfQuarter();
                $labels[] = 'Q' . (4 - $i) . ' ' . $quarterStart->format('Y');
                
                $quarterAppointments = $appointments->filter(function ($appointment) use ($quarterStart, $quarterEnd) {
                    return $appointment->created_at->between($quarterStart, $quarterEnd);
                });
                
                $quarterRevenue = $quarterAppointments->sum(function ($appointment) {
                    $service = Service::find($appointment->service);
                    $servicePrice = $service ? $service->price : 1000;
                    
                    // Add ₱500 per hour for each hour exceeding 2 hours
                    $hours = $appointment->hours ?? 1;
                    if ($hours > 2) {
                        $extraHours = $hours - 2;
                        $servicePrice += ($extraHours * 500);
                    }
                    
                    return $servicePrice;
                });
                
                $revenueData[] = $quarterRevenue;
                $appointmentData[] = $quarterAppointments->count();
            }
        }

        // Calculate metrics for the period
        $totalRevenue = array_sum($revenueData);
        $totalAppointments = array_sum($appointmentData);
        
        // Calculate new clients in this period
        $newClients = Appointment::whereBetween('created_at', [$startDate, $endDate])
            ->distinct('user_id')
            ->count('user_id');

        // Calculate growth percentages (comparing with previous period)
        $previousStartDate = $startDate->copy()->subDays($period);
        $previousAppointments = Appointment::whereBetween('created_at', [$previousStartDate, $startDate])
            ->get();
        
        $previousRevenue = $previousAppointments->sum(function ($appointment) {
            $service = Service::find($appointment->service);
            $servicePrice = $service ? $service->price : 1000;
            
            // Add ₱500 per hour for each hour exceeding 2 hours
            $hours = $appointment->hours ?? 1;
            if ($hours > 2) {
                $extraHours = $hours - 2;
                $servicePrice += ($extraHours * 500);
            }
            
            return $servicePrice;
        });
        
        $previousAppointmentCount = $previousAppointments->count();
        $previousNewClients = Appointment::whereBetween('created_at', [$previousStartDate, $startDate])
            ->distinct('user_id')
            ->count('user_id');

        $revenueGrowth = $previousRevenue > 0 ? 
            (($totalRevenue - $previousRevenue) / $previousRevenue * 100) : 0;
        $appointmentsGrowth = $previousAppointmentCount > 0 ? 
            (($totalAppointments - $previousAppointmentCount) / $previousAppointmentCount * 100) : 0;
        $clientsGrowth = $previousNewClients > 0 ? 
            (($newClients - $previousNewClients) / $previousNewClients * 100) : 0;

        return response()->json([
            'labels' => $labels,
            'revenue' => $revenueData,
            'appointments' => $appointmentData,
            'metrics' => [
                'totalRevenue' => $totalRevenue,
                'totalAppointments' => $totalAppointments,
                'newClients' => $newClients,
                'revenueGrowth' => ($revenueGrowth >= 0 ? '+' : '') . number_format($revenueGrowth, 1) . '% from last period',
                'appointmentsGrowth' => ($appointmentsGrowth >= 0 ? '+' : '') . number_format($appointmentsGrowth, 1) . '% from last period',
                'clientsGrowth' => ($clientsGrowth >= 0 ? '+' : '') . number_format($clientsGrowth, 1) . '% from last period'
            ]
        ]);
    }

    public function getServicesData(Request $request)
    {
        $period = $request->get('period', 30);
        $endDate = Carbon::now();
        $startDate = $endDate->copy()->subDays($period);

        // Get accepted appointments within the period
        $appointments = Appointment::where('status', 'confirmed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        // Service mapping for consistent naming
        $serviceMap = [
            'swedish' => 'Swedish Massage',
            'thai' => 'Thai Massage', 
            'shiatsu' => 'Shiatsu Massage',
            'combination' => 'Combination Massage',
            'signature' => 'J4WIN Signature Massage',
            'couple' => 'Couple Massage',
            'prenatal' => 'Pre-natal Massage'
        ];

        // Count services
        $serviceCounts = [];
        
        foreach ($appointments as $appointment) {
            $serviceName = 'Unknown Service';
            
            // Handle service field - could be ID or name
            if (is_numeric($appointment->service)) {
                $service = Service::find($appointment->service);
                if ($service) {
                    $serviceName = $service->name;
                }
            } else {
                // Try direct match first
                $service = Service::where('name', 'LIKE', '%' . $appointment->service . '%')->first();
                if ($service) {
                    $serviceName = $service->name;
                } else {
                    // Use service mapping
                    $lowerService = strtolower($appointment->service);
                    if (isset($serviceMap[$lowerService])) {
                        $serviceName = $serviceMap[$lowerService];
                    } else {
                        $serviceName = ucfirst($appointment->service) . ' Massage';
                    }
                }
            }
            
            if (!isset($serviceCounts[$serviceName])) {
                $serviceCounts[$serviceName] = 0;
            }
            $serviceCounts[$serviceName]++;
        }

        // Sort by popularity and get top services
        arsort($serviceCounts);
        
        $labels = array_keys($serviceCounts);
        $data = array_values($serviceCounts);

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }
}
