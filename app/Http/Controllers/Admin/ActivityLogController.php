<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')
            ->orderBy('created_at', 'desc');

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by model type
        if ($request->filled('model_type')) {
            $query->where('model_type', $request->model_type);
        }

        $activityLogs = $query->paginate(50);

        // Get unique actions for filter dropdown
        $actions = ActivityLog::distinct('action')->pluck('action');
        
        // Get unique model types for filter dropdown
        $modelTypes = ActivityLog::distinct('model_type')->whereNotNull('model_type')->pluck('model_type');

        return view('admin.admin-activitylogs', compact('activityLogs', 'actions', 'modelTypes'));
    }

    public function show(ActivityLog $activityLog)
    {
        $activityLog->load('user');
        
        return response()->json([
            'success' => true,
            'data' => $activityLog
        ]);
    }

    public function destroy(ActivityLog $activityLog)
    {
        $activityLog->delete();

        return response()->json([
            'success' => true,
            'message' => 'Activity log deleted successfully'
        ]);
    }

    public function clear(Request $request)
    {
        $query = ActivityLog::query();

        // Only clear logs older than specified days (default 30 days)
        $days = $request->input('days', 30);
        $query->where('created_at', '<', now()->subDays($days));

        $deletedCount = $query->count();
        $query->delete();

        return response()->json([
            'success' => true,
            'message' => "Cleared {$deletedCount} activity logs older than {$days} days"
        ]);
    }
}
