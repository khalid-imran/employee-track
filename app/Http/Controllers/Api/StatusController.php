<?php

namespace App\Http\Controllers\Api;

use App\Events\StatusChanged;
use App\Http\Controllers\Controller;
use App\Models\StatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StatusController extends Controller
{
    /**
     * Change employee status
     */
    public function changeStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:online,working,break,offline',
            'title' => 'required_if:status,working|nullable|string|max:255',
            'break_reason' => 'required_if:status,break|nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        
        // Check if user has active attendance log
        $activeLog = $user->attendanceLogs()
            ->whereNull('logout_time')
            ->first();

        if (!$activeLog) {
            return response()->json([
                'status' => false,
                'message' => 'You must be logged in to change status'
            ], 400);
        }

        // Check if late reason is required for working status
        if ($request->status === 'working' && $activeLog->isLateLogin() && $activeLog->late_reason === 'Pending') {
            return response()->json([
                'status' => false,
                'message' => 'Please provide late reason before starting work'
            ], 400);
        }

        $statusLog = StatusLog::create([
            'user_id' => $user->id,
            'status' => $request->status,
            'title' => $request->title,
            'break_reason' => $request->break_reason,
        ]);

        // Broadcast the status change event
        broadcast(new StatusChanged($statusLog));

        return response()->json([
            'status' => true,
            'message' => 'Status changed successfully',
            'status_log' => $statusLog
        ]);
    }

    /**
     * Get employee's status history
     */
    public function history(Request $request)
    {
        $user = $request->user();
        
        $statusLogs = StatusLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'status' => true,
            'status_logs' => $statusLogs
        ]);
    }

    /**
     * Get current status
     */
    public function current(Request $request)
    {
        $user = $request->user();
        
        $latestStatus = StatusLog::where('user_id', $user->id)
            ->latest()
            ->first();

        return response()->json([
            'status' => true,
            'current_status' => $latestStatus
        ]);
    }
}
