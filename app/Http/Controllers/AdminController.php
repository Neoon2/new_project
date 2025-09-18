<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use App\Models\Therapist;
use App\Services\ActivityLogger;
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
            
            // Handle therapist field - check if it's an ID or name
            $therapistName = 'Not Assigned';
            if (!empty($appointment->therapist)) {
                if (is_numeric($appointment->therapist)) {
                    // If it's an ID, fetch the therapist name from therapists table
                    $therapist = \App\Models\Therapist::find($appointment->therapist);
                    if ($therapist) {
                        $therapistName = $therapist->first_name;
                    } else {
                        $therapistName = 'Therapist Not Found';
                    }
                } else {
                    // If it's already a name string, use it directly
                    $therapistName = $appointment->therapist;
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
                'therapist' => $therapistName,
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
        $oldValues = ['status' => $oldStatus];
        
        $appointment->update([
            'status' => $request->status,
            'updated_at' => now() // Ensure updated_at is refreshed for notification system
        ]);

        // Log the activity
        ActivityLogger::logUpdate(
            $appointment, 
            $oldValues, 
            "Updated appointment #{$appointment->id} status from {$oldStatus} to {$request->status}"
        );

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

        // Updated mappings for new dashboard labels
        $upcomingAppointments = Appointment::where('status', 'pending')->count(); // Upcoming = pending status
        $confirmedAppointments = Appointment::where('status', 'confirmed')->count(); // On Going Session = confirmed status  
        $pendingAppointments = Appointment::where('status', 'cancelled')->count(); // Cancelled = cancelled status
        $cancelledAppointments = Appointment::where('status', 'completed')->count(); // Completed = completed status

        $newUsersToday = User::whereDate('created_at', Carbon::today())->count();
        $newUsersYesterday = User::whereDate('created_at', Carbon::yesterday())->count();
        
        // Calculate weekly new visitors data
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $newUsersThisWeek = User::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();
        
        // Set weekly target (can be adjusted based on business goals)
        $weeklyTarget = 50; // Target: 50 new visitors per week
        
        // Calculate progress percentage
        $weeklyProgress = $weeklyTarget > 0 ? min(($newUsersThisWeek / $weeklyTarget) * 100, 100) : 0;

        // Get real service data with confirmed appointments from this week
        $appointments = Appointment::where('status', 'confirmed')
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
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

        // Count services and get pricing
        $serviceCounts = [];
        $servicePrices = [];
        
        foreach ($appointments as $appointment) {
            $serviceName = 'Unknown Service';
            $servicePrice = 1000; // Default price
            
            // Handle service field - could be ID or name
            if (is_numeric($appointment->service)) {
                $service = Service::find($appointment->service);
                if ($service) {
                    $serviceName = $service->name;
                    $servicePrice = $service->price;
                }
            } else {
                // Try direct match first
                $service = Service::where('name', 'LIKE', '%' . $appointment->service . '%')->first();
                if ($service) {
                    $serviceName = $service->name;
                    $servicePrice = $service->price;
                } else {
                    // Use service mapping
                    $lowerService = strtolower($appointment->service);
                    if (isset($serviceMap[$lowerService])) {
                        $serviceName = $serviceMap[$lowerService];
                        // Try to get price from services table
                        $mappedService = Service::where('name', $serviceName)->first();
                        if ($mappedService) {
                            $servicePrice = $mappedService->price;
                        }
                    } else {
                        $serviceName = ucfirst($appointment->service) . ' Massage';
                    }
                }
            }
            
            if (!isset($serviceCounts[$serviceName])) {
                $serviceCounts[$serviceName] = 0;
                $servicePrices[$serviceName] = $servicePrice;
            }
            $serviceCounts[$serviceName]++;
        }

        // Sort by popularity and get top 3
        arsort($serviceCounts);
        
        $topServices = array_slice($serviceCounts, 0, 3, true);
        $serviceNames = array_keys($topServices);
        $serviceCounts_values = array_values($topServices);

        // Set most popular service data
        $mostPopularService = !empty($serviceNames[0]) ? $serviceNames[0] : 'Swedish Massage';
        $mostPopularCount = !empty($serviceCounts_values[0]) ? $serviceCounts_values[0] : 0;
        $mostPopularPrice = !empty($servicePrices[$mostPopularService]) ? $servicePrices[$mostPopularService] : 1000;

        // Set second most popular service data
        $secondMostPopularService = !empty($serviceNames[1]) ? $serviceNames[1] : 'Thai Massage';
        $secondMostPopularCount = !empty($serviceCounts_values[1]) ? $serviceCounts_values[1] : 0;

        // Set third most popular service data  
        $thirdMostPopularService = !empty($serviceNames[2]) ? $serviceNames[2] : 'Combination Massage';
        $thirdMostPopularCount = !empty($serviceCounts_values[2]) ? $serviceCounts_values[2] : 0;

        // Calculate weekly appointment data for chart
        $weeklyAppointmentData = $this->calculateWeeklyAppointmentData();

        // Calculate today's therapist performance
        $todayTherapistData = $this->calculateTodayTherapistData();
        
        // Get all available branches for dropdown
        $branches = Therapist::distinct()->pluck('branch')->filter()->sort()->values();

        return view('admin.admin-dashboard', compact(
            'dailyAppointments',
            'upcomingAppointments',
            'pendingAppointments',
            'confirmedAppointments',
            'cancelledAppointments',
            'newUsersToday',
            'newUsersYesterday',
            'newUsersThisWeek',
            'weeklyTarget',
            'weeklyProgress',
            'mostPopularService',
            'mostPopularCount',
            'mostPopularPrice',
            'secondMostPopularService',
            'secondMostPopularCount',
            'thirdMostPopularService',
            'thirdMostPopularCount',
            'weeklyAppointmentData',
            'todayTherapistData',
            'branches'
        ));
    }

    public function showAnalytics()
    {
        // Calculate total revenue from completed bookings only
        $confirmedAppointments = Appointment::where('status', 'completed')->get();
        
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

        // Count only completed appointments for accurate metrics
        $totalAppointments = Appointment::where('status', 'completed')->count();

        // Count new clients from completed appointments in last 6 months
        $newClients = Appointment::where('status', 'completed')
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

        $service = Service::create([
            'name' => $request->input('name'),
            'price' => $request->input('price'),
            'description' => $request->input('description'),
        ]);

        // Log the activity
        ActivityLogger::logCreate($service, "Created new service: {$service->name} (₱{$service->price})");

        return redirect()->back()->with('success', 'Service created successfully.');
    }

    public function getChartData(Request $request)
    {
        $period = $request->get('period', 30);
        $endDate = Carbon::now();
        $startDate = $endDate->copy()->subDays($period);

        // Get completed appointments within the period only
        $appointments = Appointment::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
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
        } elseif ($period <= 180) {
            // Monthly data for last 6 months
            for ($i = 5; $i >= 0; $i--) {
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
        
        // Calculate new clients in this period (completed appointments only)
        $newClients = Appointment::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->distinct('user_id')
            ->count('user_id');

        // Calculate growth percentages (comparing with previous period, completed only)
        $previousStartDate = $startDate->copy()->subDays($period);
        $previousAppointments = Appointment::whereBetween('created_at', [$previousStartDate, $startDate])
            ->where('status', 'completed')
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
            ->where('status', 'completed')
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

    public function getDashboardServicesData(Request $request)
    {
        $period = $request->get('period', 7); // Default to 7 days for dashboard
        $endDate = Carbon::now();
        $startDate = $endDate->copy()->subDays($period);

        // Get confirmed appointments within the period
        $appointments = Appointment::where('status', 'confirmed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        // Service mapping and pricing
        $serviceMap = [
            'swedish' => 'Swedish Massage',
            'thai' => 'Thai Massage', 
            'shiatsu' => 'Shiatsu Massage',
            'combination' => 'Combination Massage',
            'signature' => 'J4WIN Signature Massage',
            'couple' => 'Couple Massage',
            'prenatal' => 'Pre-natal Massage'
        ];

        // Get service prices from database
        $services = Service::all();
        $servicePrices = [];
        foreach ($services as $service) {
            $servicePrices[$service->name] = $service->price;
        }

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

        // Sort by popularity and get top 3 services
        arsort($serviceCounts);
        $topServices = array_slice($serviceCounts, 0, 3, true);
        $serviceNames = array_keys($topServices);
        $serviceCounts_values = array_values($topServices);

        // Prepare response data
        $mostPopularService = !empty($serviceNames[0]) ? $serviceNames[0] : 'Swedish Massage';
        $mostPopularCount = !empty($serviceCounts_values[0]) ? $serviceCounts_values[0] : 0;
        $mostPopularPrice = !empty($servicePrices[$mostPopularService]) ? $servicePrices[$mostPopularService] : 1000;

        $secondMostPopularService = !empty($serviceNames[1]) ? $serviceNames[1] : 'Thai Massage';
        $secondMostPopularCount = !empty($serviceCounts_values[1]) ? $serviceCounts_values[1] : 0;

        $thirdMostPopularService = !empty($serviceNames[2]) ? $serviceNames[2] : 'Combination Massage';
        $thirdMostPopularCount = !empty($serviceCounts_values[2]) ? $serviceCounts_values[2] : 0;

        return response()->json([
            'mostPopular' => [
                'name' => $mostPopularService,
                'count' => $mostPopularCount,
                'price' => $mostPopularPrice
            ],
            'secondMostPopular' => [
                'name' => $secondMostPopularService,
                'count' => $secondMostPopularCount
            ],
            'thirdMostPopular' => [
                'name' => $thirdMostPopularService,
                'count' => $thirdMostPopularCount
            ]
        ]);
    }

    /**
     * Calculate weekly appointment data for dashboard chart
     */
    private function calculateWeeklyAppointmentData($period = 'current')
    {
        // Calculate start date based on period
        switch ($period) {
            case 'last':
                $startOfWeek = Carbon::now()->subWeek()->startOfWeek();
                break;
            case '2weeks':
                $startOfWeek = Carbon::now()->subWeeks(2)->startOfWeek();
                break;
            case '3weeks':
                $startOfWeek = Carbon::now()->subWeeks(3)->startOfWeek();
                break;
            case 'month':
                $startOfWeek = Carbon::now()->startOfMonth();
                $daysInMonth = Carbon::now()->daysInMonth;
                return $this->calculateMonthlyAppointmentData($startOfWeek, $daysInMonth);
            case 'current':
            default:
                $startOfWeek = Carbon::now()->startOfWeek();
                break;
        }
        
        $weeklyData = [];
        
        // Get data for each day of the week
        for ($i = 0; $i < 7; $i++) {
            $currentDay = $startOfWeek->copy()->addDays($i);
            $dayName = $currentDay->format('D'); // Mon, Tue, Wed, etc.
            
            // Count completed appointments for this day
            $appointmentCount = Appointment::where('status', 'completed')
                ->whereDate('date', $currentDay->format('Y-m-d'))
                ->count();
                
            $weeklyData[] = [
                'day' => $dayName,
                'count' => $appointmentCount,
                'date' => $currentDay->format('Y-m-d')
            ];
        }
        
        return $weeklyData;
    }

    private function calculateMonthlyAppointmentData($startOfMonth, $daysInMonth)
    {
        $monthlyData = [];
        
        // Group days into weeks for monthly view
        for ($week = 0; $week < 4; $week++) {
            $weekStart = $startOfMonth->copy()->addWeeks($week);
            $weekEnd = $weekStart->copy()->addDays(6);
            
            // Count appointments for this week
            $appointmentCount = Appointment::where('status', 'completed')
                ->whereBetween('date', [$weekStart->format('Y-m-d'), $weekEnd->format('Y-m-d')])
                ->count();
                
            $monthlyData[] = [
                'day' => 'Week ' . ($week + 1),
                'count' => $appointmentCount,
                'date' => $weekStart->format('Y-m-d')
            ];
        }
        
        return $monthlyData;
    }

    /**
     * API endpoint for weekly appointment data
     */
    public function getWeeklyAppointmentData(Request $request)
    {
        $period = $request->get('period', 'current');
        $weeklyData = $this->calculateWeeklyAppointmentData($period);
        
        return response()->json([
            'labels' => array_column($weeklyData, 'day'),
            'data' => array_column($weeklyData, 'count'),
            'dates' => array_column($weeklyData, 'date')
        ]);
    }

    /**
     * Calculate today's therapist performance data by branch based on completed appointments
     */
    private function calculateTodayTherapistData($branch = null)
    {
        $today = Carbon::today();
        
        // Get therapists from the database, filtered by branch if specified
        $therapistsQuery = Therapist::active();
        if ($branch) {
            $therapistsQuery->where('branch', $branch);
        }
        $dbTherapists = $therapistsQuery->get();
        
        $therapistData = [];
        $totalHours = 0;
        $totalAmount = 0;
        $totalBooked = 0;
        
        foreach ($dbTherapists as $therapist) {
            // Get today's completed appointments for this therapist
            $todayAppointments = Appointment::where(function($query) use ($therapist) {
                    $query->where('therapist', $therapist->first_name)
                          ->orWhere('therapist', $therapist->id)
                          ->orWhere('therapist', 'Ms. ' . $therapist->first_name)
                          ->orWhere('therapist', 'Mr. ' . $therapist->first_name);
                })
                ->where('status', 'completed')
                ->whereDate('date', $today)
                ->get();
            
            $hours = 0;
            $amount = 0;
            $booked = $todayAppointments->count();
            
            foreach ($todayAppointments as $appointment) {
                $hours += $appointment->hours ?? 2; // Default 2 hours if not specified
                
                // Calculate amount based on service
                $servicePrice = 1000; // Default price
                
                if (is_numeric($appointment->service)) {
                    $service = Service::find($appointment->service);
                    if ($service) {
                        $servicePrice = $service->price;
                    }
                } else {
                    $service = Service::where('name', 'LIKE', '%' . $appointment->service . '%')->first();
                    if ($service) {
                        $servicePrice = $service->price;
                    }
                }
                
                // Calculate with hourly surcharge
                $appointmentHours = $appointment->hours ?? 2;
                $appointmentAmount = $servicePrice;
                if ($appointmentHours > 2) {
                    $appointmentAmount += (($appointmentHours - 2) * 500);
                }
                
                $amount += $appointmentAmount;
            }
            
            $therapistData[] = [
                'id' => $therapist->id,
                'name' => $therapist->first_name,
                'branch' => $therapist->branch,
                'hours' => $hours,
                'amount' => $amount,
                'booked' => $booked
            ];
            
            $totalHours += $hours;
            $totalAmount += $amount;
            $totalBooked += $booked;
        }
        
        return [
            'therapists' => $therapistData,
            'totals' => [
                'hours' => $totalHours,
                'amount' => $totalAmount,
                'booked' => $totalBooked
            ],
            'branch' => $branch
        ];
    }

    /**
     * API endpoint for today's therapist quota data (completed appointments)
     */
    public function getTodayTherapistQuota(Request $request)
    {
        $branch = $request->get('branch');
        $quotaData = $this->calculateTodayTherapistData($branch);
        
        return response()->json([
            'success' => true,
            'data' => $quotaData,
            'message' => 'Today\'s completed appointment quota retrieved successfully'
        ]);
    }
}
