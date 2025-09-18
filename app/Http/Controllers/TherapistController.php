<?php

namespace App\Http\Controllers;

use App\Models\Therapist;
use App\Models\Service;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TherapistController extends Controller
{
    /**
     * Display a listing of therapists for admin
     */
    public function index()
    {
        // Don't pass therapists to view - they will be loaded dynamically
        $branches = $this->getAvailableBranches();
        $services = $this->getAvailableServices();
        return view('admin.admin-therapist', compact('branches', 'services'));
    }

    /**
     * Get all available branches from the application
     */
    private function getAvailableBranches()
    {
        return [
            'Pampanga',
            'San Rafael - Baliuag', 
            'Baguio',
            'Tagaytay',
            'Bataan',
            'Tarlac',
            'La Union',
            'Vigan',
            'Dagupan',
            'Makati - Mandaluyong',
            'Batangas',
            'Laoag',
            'Olongapo',
            'Malolos'
        ];
    }

    /**
     * Get all available services/specialties from the database
     */
    private function getAvailableServices()
    {
        // Define the specific services to include (no duplicates)
        $allowedServices = [
            'Shiatsu Massage',
            'Swedish Massage',
            'Thai Massage',
            'Combination Massage',
            'J4Win Signature Massage',
            'Couple Massage',
            'Pre-natal Massage',
            'Earwax Candling',
            'Ventosa',
            'Body Scrub w/ Body Wash',
            'Hot Stone',
            'Foot Reflexology'
        ];
        
        // Sort alphabetically
        sort($allowedServices);
        
        return $allowedServices;
    }

    /**
     * Store a newly created therapist
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'title' => 'required|in:Mr,Ms',
            'role' => 'required|string|max:255',
            'specialties' => 'required|array',
            'experience' => 'required|integer|min:0|max:5',
            'branch' => 'required|string|max:255',
            'status' => 'required|in:Available,In Session,Off Duty'
        ]);

        if ($validator->fails()) {
            \Log::error('Therapist store validation failed', [
                'errors' => $validator->errors(),
                'request_data' => $request->all()
            ]);
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $request->all();
            
            // Combine title and name for storage
            if ($request->has('title') && $request->has('first_name')) {
                $data['first_name'] = trim($request->title . '. ' . $request->first_name);
            }
            
            // Add empty last_name since database requires it but we don't use it
            $data['last_name'] = '';
            
            // Remove title from data since we're storing it combined with first_name
            unset($data['title']);
            
            \Log::info('Creating therapist with data', $data);

            $therapist = Therapist::create($data);
        } catch (\Exception $e) {
            \Log::error('Error creating therapist', [
                'error' => $e->getMessage(),
                'data' => $data ?? null
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error creating therapist: ' . $e->getMessage()
            ], 500);
        }

        // Log the activity
        ActivityLogger::logCreate($therapist, "Created new therapist: {$therapist->first_name} for {$therapist->branch}");

        return response()->json([
            'success' => true,
            'message' => 'Therapist added successfully!',
            'therapist' => $therapist
        ]);
    }

    /**
     * Display the specified therapist
     */
    public function show(Therapist $therapist)
    {
        return response()->json([
            'success' => true,
            'therapist' => $therapist
        ]);
    }

    /**
     * Update the specified therapist
     */
    public function update(Request $request, Therapist $therapist)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'title' => 'required|in:Mr,Ms',
            'role' => 'required|string|max:255',
            'specialties' => 'required|array',
            'experience' => 'required|integer|min:0|max:5',
            'branch' => 'required|string|max:255',
            'status' => 'required|in:Available,In Session,Off Duty'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $oldValues = $therapist->toArray();
        $data = $request->all();
        
        // Combine title and name for storage
        if ($request->has('title') && $request->has('first_name')) {
            $data['first_name'] = trim($request->title . '. ' . $request->first_name);
        }
        
        // Add empty last_name since database requires it but we don't use it
        $data['last_name'] = '';
        
        // Remove title from data since we're storing it combined with first_name
        unset($data['title']);
        

        $therapist->update($data);

        // Log the activity
        ActivityLogger::logUpdate($therapist, $oldValues, "Updated therapist: {$therapist->title} {$therapist->first_name}");

        return response()->json([
            'success' => true,
            'message' => 'Therapist updated successfully!',
            'therapist' => $therapist->fresh()
        ]);
    }

    /**
     * Remove the specified therapist
     */
    public function destroy(Therapist $therapist)
    {
        // Delete image if exists
        if ($therapist->image_url && Storage::disk('public')->exists($therapist->image_url)) {
            Storage::disk('public')->delete($therapist->image_url);
        }

        // Log the activity before deletion
        ActivityLogger::logDelete($therapist, "Deleted therapist: {$therapist->title} {$therapist->first_name}");

        $therapist->delete();

        return response()->json([
            'success' => true,
            'message' => 'Therapist deleted successfully!'
        ]);
    }

    /**
     * Toggle therapist status between Available and Not Available
     */
    public function toggleStatus(Therapist $therapist)
    {
        // Toggle status between Available and Not Available
        $oldStatus = $therapist->status;
        $newStatus = $therapist->status === 'Available' ? 'Not Available' : 'Available';
        
        $therapist->update([
            'status' => $newStatus,
            'is_active' => $newStatus === 'Available'
        ]);

        // Log the activity
        $action = $newStatus === 'Available' ? 'activate' : 'deactivate';
        if ($action === 'activate') {
            ActivityLogger::logActivate($therapist, "Activated therapist: {$therapist->title} {$therapist->first_name}");
        } else {
            ActivityLogger::logDeactivate($therapist, "Deactivated therapist: {$therapist->title} {$therapist->first_name}");
        }

        return response()->json([
            'success' => true,
            'message' => "Therapist status changed to {$newStatus} successfully!",
            'status' => $newStatus,
            'is_active' => $therapist->is_active
        ]);
    }

    /**
     * Get all therapists as JSON
     */
    public function getTherapists()
    {
        $therapists = Therapist::orderBy('created_at', 'desc')->get();
        return response()->json([
            'success' => true,
            'therapists' => $therapists
        ]);
    }

    /**
     * Get filtered therapists based on branch and specialty
     */
    public function getFilteredTherapists(Request $request)
    {
        $query = Therapist::query();

        // Filter by branch if provided
        if ($request->has('branch') && $request->branch !== 'all') {
            $query->where('branch', $request->branch);
        }

        // Filter by specialty if provided
        if ($request->has('specialty') && $request->specialty !== 'all') {
            $query->whereJsonContains('specialties', $request->specialty);
        }

        $therapists = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'therapists' => $therapists
        ]);
    }

    /**
     * Get therapists for a specific branch (public API for user pages)
     */
    public function getTherapistsByBranch(Request $request, $branch = null)
    {
        $query = Therapist::where('is_active', true);
        
        if ($branch && $branch !== 'all') {
            // Map URL branch names to database branch names
            $branchMapping = [
                'baguio' => 'Baguio',
                'pampanga' => 'Pampanga',
                'bataan' => 'Bataan',
                'tagaytay' => 'Tagaytay',
                'sanrafael' => 'San Rafael - Baliuag',
                'sanrafael-baliuag' => 'San Rafael - Baliuag',
                'tarlac' => 'Tarlac',
                'launion' => 'La Union',
                'vigan' => 'Vigan',
                'dagupan' => 'Dagupan',
                'makati' => 'Makati - Mandaluyong',
                'makati-mandaluyong' => 'Makati - Mandaluyong',
                'malolos' => 'Malolos',
                'olongapo' => 'Olongapo',
                'batangas' => 'Batangas',
                'laoag' => 'Laoag'
            ];
            
            $dbBranch = $branchMapping[$branch] ?? $branch;
            $query->where('branch', $dbBranch);
        }
        
        $therapists = $query->orderBy('first_name')->get();
        
        // Transform data for user pages
        $transformedTherapists = $therapists->map(function($therapist) {
            $title = strtoupper($therapist->title ?? 'MS');
            return [
                'id' => $therapist->id,
                'name' => $title . '. ' . strtoupper($therapist->first_name),
                'full_name' => $therapist->first_name,
                'rating' => 4.5, // Default rating
                'specialties' => $therapist->specialties,
                'experience' => $therapist->experience . ' YRS',
                'branch' => $therapist->branch,
                'role' => $therapist->role,
                'status' => $therapist->status,
                'is_active' => $therapist->is_active
            ];
        });
        
        return response()->json([
            'success' => true,
            'therapists' => $transformedTherapists
        ]);
    }
}
