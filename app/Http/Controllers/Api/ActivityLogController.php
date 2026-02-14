<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
     /**
     * List activity logs (with filter & pagination)
     */
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')
            ->latest();

        // filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // filter by model
        if ($request->filled('model_type')) {
            $query->where('model_type', $request->model_type);
        }

        // filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        return response()->json(
            $query->paginate(20)
        );
    }

    /**
     * Show single log
     */
    public function show(ActivityLog $activityLog)
    {
        return response()->json(
            $activityLog->load('user')
        );
    }
}
