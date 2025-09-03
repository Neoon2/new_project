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
        
        return view('admin.admin-appointment', compact('appointments'));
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
        $totalRevenue = Appointment::where('status', 'confirmed')
            ->get()
            ->sum(function ($appointment) {
                $service = Service::find($appointment->service); // service column holds ID
                return $service ? $service->price : 0;
            });
        $totalAppointments = Appointment::count();

        $newClients = Appointment::where('status', 'confirmed')
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->distinct('user_id')
            ->count('user_id');

        return view('admin.admin-reports', compact(
            'totalRevenue',
            'totalAppointments',
            'newClients',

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
}
