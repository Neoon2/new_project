<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    /**
     * Display a listing of the services for admin
     */
    public function index()
    {
        $services = Service::orderBy('created_at', 'desc')->get();
        return view('admin.admin-dservice', compact('services'));
    }

    /**
     * Store a newly created service
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:1000',
            'duration' => 'required|integer|min:1|max:120',
            'difficulty' => 'required|in:low,medium,high',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->only(['name', 'description', 'price', 'duration', 'difficulty']);
        $data['is_active'] = true;
        $data['booking_count'] = 0;

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('services', 'public');
            $data['image_url'] = $imagePath;
        }

        $service = Service::create($data);

        // Log the activity
        ActivityLogger::logCreate($service, "Created new service: {$service->name} (₱{$service->price})");

        return response()->json([
            'success' => true,
            'message' => 'Service created successfully',
            'service' => $service
        ]);
    }

    /**
     * Update the specified service
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:1000',
            'duration' => 'required|integer|min:1|max:120',
            'difficulty' => 'required|in:low,medium,high',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $oldValues = $service->toArray();
        $data = $request->only(['name', 'description', 'price', 'duration', 'difficulty']);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($service->image_url) {
                Storage::disk('public')->delete($service->image_url);
            }
            $imagePath = $request->file('image')->store('services', 'public');
            $data['image_url'] = $imagePath;
        }

        $service->update($data);

        // Log the activity
        ActivityLogger::logUpdate($service, $oldValues, "Updated service: {$service->name} (₱{$service->price})");

        return response()->json([
            'success' => true,
            'message' => 'Service updated successfully',
            'service' => $service
        ]);
    }

    /**
     * Remove the specified service
     */
    public function destroy(Service $service)
    {
        // Log the activity before deletion
        ActivityLogger::logDelete($service, "Deleted service: {$service->name} (₱{$service->price})");

        // Delete image if exists
        if ($service->image_url) {
            Storage::disk('public')->delete($service->image_url);
        }

        $service->delete();

        return response()->json([
            'success' => true,
            'message' => 'Service deleted successfully!'
        ]);
    }

    /**
     * Get popular services based on booking count
     */
    public function getPopularServices(Request $request)
    {
        $days = $request->get('days', 7); // Default to last 7 days
        
        // Get services with appointment counts using raw SQL for better debugging
        $popularServices = \DB::table('services')
            ->leftJoin('appointments', function($join) use ($days) {
                $join->on('services.id', '=', 'appointments.service')
                     ->where('appointments.created_at', '>=', now()->subDays($days))
                     ->whereIn('appointments.status', ['confirmed', 'accepted', 'completed']);
            })
            ->where('services.is_active', true)
            ->select('services.id', 'services.name', \DB::raw('COUNT(appointments.id) as bookings'))
            ->groupBy('services.id', 'services.name')
            ->orderBy('bookings', 'desc')
            ->take(10)
            ->get()
            ->map(function ($service) {
                return [
                    'id' => $service->id,
                    'name' => $service->name,
                    'bookings' => (int) $service->bookings
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $popularServices,
            'period' => $days . ' days',
            'debug' => [
                'total_services' => \DB::table('services')->where('is_active', true)->count(),
                'total_appointments' => \DB::table('appointments')->count(),
                'confirmed_appointments' => \DB::table('appointments')->whereIn('status', ['confirmed', 'accepted', 'completed'])->count(),
                'appointments_in_period' => \DB::table('appointments')->where('created_at', '>=', now()->subDays($days))->count()
            ]
        ]);
    }

    /**
     * Toggle service visibility
     */
    public function toggleVisibility(Service $service)
    {
        $oldStatus = $service->is_active;
        $service->update(['is_active' => !$service->is_active]);

        // Log the activity
        if ($service->is_active) {
            ActivityLogger::logActivate($service, "Activated service: {$service->name}");
        } else {
            ActivityLogger::logDeactivate($service, "Deactivated service: {$service->name}");
        }

        return response()->json([
            'success' => true,
            'message' => 'Service visibility updated successfully',
            'is_active' => $service->is_active
        ]);
    }

    /**
     * Get services for user pages
     */
    public function getUserServices()
    {
        $services = Service::active()->orderBy('name')->get();
        return response()->json($services);
    }

    /**
     * Display services for user-services page
     */
    public function userServices()
    {
        $services = Service::active()->orderBy('name')->get();
        return view('user-Page.user-services', compact('services'));
    }

    /**
     * Display services for service page
     */
    public function servicePage()
    {
        $services = Service::active()->orderBy('name')->get();
        return view('service', compact('services'));
    }

    /**
     * Get all active services for public API
     */
    public function getServices()
    {
        $services = Service::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'description', 'price']);

        return response()->json([
            'success' => true,
            'services' => $services
        ]);
    }
}
