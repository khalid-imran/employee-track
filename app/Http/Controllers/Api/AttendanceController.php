<?php

namespace App\Http\Controllers\Api;

use App\Events\AttendanceUpdated;
use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\StatusLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AttendanceController extends Controller
{
    /**
     * Employee login - record entry time
     */
    public function login(Request $request)
    {
        $user = $request->user();
        
        // Check if user already has an active attendance log
        $activeLog = AttendanceLog::where('user_id', $user->id)
            ->whereNull('logout_time')
            ->first();

        if ($activeLog) {
            return response()->json([
                'status' => false,
                'message' => 'You are already logged in'
            ], 400);
        }

        $loginTime = Carbon::now();
        $isLate = $loginTime->format('H:i') > '10:10';

        $attendanceLog = AttendanceLog::create([
            'user_id' => $user->id,
            'login_time' => $loginTime,
            'late_reason' => $isLate ? 'Pending' : null,
        ]);

        // Create initial status log
        $statusLog = StatusLog::create([
            'user_id' => $user->id,
            'status' => 'online',
        ]);

        // Broadcast the attendance update event
        broadcast(new AttendanceUpdated($attendanceLog));

        return response()->json([
            'status' => true,
            'message' => $isLate ? 'Login recorded. Please provide late reason.' : 'Login successful',
            'attendance_log' => $attendanceLog,
            'is_late' => $isLate,
            'requires_late_reason' => $isLate
        ]);
    }

    /**
     * Employee logout - record exit time
     */
    public function logout(Request $request)
    {
        $user = $request->user();
        
        $activeLog = AttendanceLog::where('user_id', $user->id)
            ->whereNull('logout_time')
            ->first();

        if (!$activeLog) {
            return response()->json([
                'status' => false,
                'message' => 'No active attendance log found'
            ], 400);
        }

        $logoutTime = Carbon::now();
        $isEarlyExit = $logoutTime->format('H:i') < '17:00';

        $activeLog->update([
            'logout_time' => $logoutTime,
            'early_exit_reason' => $isEarlyExit ? 'Pending' : null,
        ]);

        // Create offline status log
        $statusLog = StatusLog::create([
            'user_id' => $user->id,
            'status' => 'offline',
        ]);

        // Broadcast the attendance update event
        broadcast(new AttendanceUpdated($activeLog));

        return response()->json([
            'status' => true,
            'message' => $isEarlyExit ? 'Logout recorded. Please provide early exit reason.' : 'Logout successful',
            'is_early_exit' => $isEarlyExit,
            'requires_early_exit_reason' => $isEarlyExit
        ]);
    }

    /**
     * Update late reason
     */
    public function updateLateReason(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'late_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        
        $activeLog = AttendanceLog::where('user_id', $user->id)
            ->whereNull('logout_time')
            ->first();

        if (!$activeLog) {
            return response()->json([
                'status' => false,
                'message' => 'No active attendance log found'
            ], 400);
        }

        $activeLog->update([
            'late_reason' => $request->late_reason
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Late reason updated successfully'
        ]);
    }

    /**
     * Update early exit reason
     */
    public function updateEarlyExitReason(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'early_exit_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        
        $activeLog = AttendanceLog::where('user_id', $user->id)
            ->whereNull('logout_time')
            ->first();

        if (!$activeLog) {
            return response()->json([
                'status' => false,
                'message' => 'No active attendance log found'
            ], 400);
        }

        $activeLog->update([
            'early_exit_reason' => $request->early_exit_reason
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Early exit reason updated successfully'
        ]);
    }

    /**
     * Get employee's attendance history
     */
    public function history(Request $request)
    {
        $user = $request->user();
        
        $attendanceLogs = AttendanceLog::where('user_id', $user->id)
            ->with('statusLogs')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'status' => true,
            'attendance_logs' => $attendanceLogs
        ]);
    }

    /**
     * Get current attendance status
     */
    public function status(Request $request)
    {
        $user = $request->user();
        
        $activeLog = AttendanceLog::where('user_id', $user->id)
            ->whereNull('logout_time')
            ->with('statusLogs')
            ->first();

        $latestStatus = StatusLog::where('user_id', $user->id)
            ->latest()
            ->first();

        // Calculate today's working time
        $todayWorkingTime = StatusLog::getTotalWorkingTimeForUser($user->id, now()->toDateString());

        return response()->json([
            'status' => true,
            'active_log' => $activeLog,
            'current_status' => $latestStatus,
            'is_logged_in' => $activeLog ? true : false,
            'today_working_time' => $todayWorkingTime
        ]);
    }

    /**
     * Add admin note for late reason (Admin only)
     */
    public function addAdminLateNote(Request $request, $attendanceLogId)
    {
        $validator = Validator::make($request->all(), [
            'admin_late_note' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ], 422);
        }

        $attendanceLog = AttendanceLog::findOrFail($attendanceLogId);

        // Check if the attendance log has a late reason
        if (!$attendanceLog->late_reason) {
            return response()->json([
                'status' => false,
                'message' => 'This attendance log does not have a late reason'
            ], 400);
        }

        $attendanceLog->update([
            'admin_late_note' => $request->admin_late_note
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Admin note added successfully',
            'attendance_log' => $attendanceLog
        ]);
    }
}
