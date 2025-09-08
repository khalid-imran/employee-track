<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\StatusLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendanceReportExport;

class ReportController extends Controller
{
    /**
     * Get attendance reports
     */
    public function index(Request $request)
    {
        $query = AttendanceLog::with(['user', 'statusLogs']);

        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('login_time', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('login_time', '<=', $request->end_date);
        }

        // Filter by employee
        if ($request->has('employee_id') && $request->employee_id) {
            $query->where('user_id', $request->employee_id);
        }

        $attendanceLogs = $query->orderBy('login_time', 'desc')->paginate(20);

        // Get summary statistics
        $summary = $this->getSummaryStats($request);

        return response()->json([
            'status' => true,
            'attendance_logs' => $attendanceLogs,
            'summary' => $summary
        ]);
    }

    /**
     * Get summary statistics
     */
    public function summary(Request $request)
    {
        $summary = $this->getSummaryStats($request);

        return response()->json([
            'status' => true,
            'summary' => $summary
        ]);
    }

    /**
     * Get detailed analytics for charts
     */
    public function analytics(Request $request)
    {
        $startDate = $request->start_date ?: now()->subDays(30)->toDateString();
        $endDate = $request->end_date ?: now()->toDateString();

        $analytics = [
            'attendance_trend' => $this->getAttendanceTrend($startDate, $endDate),
            'working_hours_trend' => $this->getWorkingHoursTrend($startDate, $endDate),
            'late_arrivals_trend' => $this->getLateArrivalsTrend($startDate, $endDate),
            'employee_performance' => $this->getEmployeePerformance($startDate, $endDate),
            'status_distribution' => $this->getStatusDistribution($startDate, $endDate),
            'top_late_employees' => $this->getTopLateEmployees($startDate, $endDate),
            'most_productive_employees' => $this->getMostProductiveEmployees($startDate, $endDate),
        ];

        return response()->json([
            'status' => true,
            'analytics' => $analytics
        ]);
    }

    /**
     * Export attendance report to Excel
     */
    public function export(Request $request)
    {
        $filters = [
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'employee_id' => $request->employee_id,
        ];

        return Excel::download(new AttendanceReportExport($filters), 'attendance_report.xlsx');
    }

    /**
     * Get employee activity details
     */
    public function employeeActivity($id, Request $request)
    {
        $employee = User::where('role', 'employee')->findOrFail($id);

        $query = AttendanceLog::where('user_id', $id)->with(['statusLogs']);

        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('login_time', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('login_time', '<=', $request->end_date);
        }

        $attendanceLogs = $query->orderBy('login_time', 'desc')->paginate(20);

        // Get employee-specific summary
        $summary = $this->getEmployeeSummary($id, $request);

        return response()->json([
            'status' => true,
            'employee' => $employee,
            'attendance_logs' => $attendanceLogs,
            'summary' => $summary
        ]);
    }

    /**
     * Export individual employee report
     */
    public function exportEmployee($id, Request $request)
    {
        $employee = User::where('role', 'employee')->findOrFail($id);

        $filters = [
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'employee_id' => $id,
        ];

        $filename = 'attendance_report_' . $employee->name . '_' . date('Y-m-d') . '.xlsx';

        return Excel::download(new AttendanceReportExport($filters), $filename);
    }

    /**
     * Get summary statistics
     */
    private function getSummaryStats($request)
    {
        // Get total employees
        $totalEmployees = User::where('role', 'employee')->count();

        // Get today's date for filtering
        $today = Carbon::today();

        // Get active employees today (those who logged in today and haven't logged out)
        $activeToday = AttendanceLog::whereDate('login_time', $today)
            ->whereNull('logout_time')
            ->count();

        // Get late arrivals today
        $lateArrivals = AttendanceLog::whereDate('login_time', $today)
            ->whereNotNull('late_reason')
            ->count();

        // Get early exits today
        $earlyExits = AttendanceLog::whereDate('login_time', $today)
            ->whereNotNull('early_exit_reason')
            ->count();

        // Calculate total working time for all employees today
        $totalWorkingTime = $this->getTotalWorkingTimeForAllEmployees($today);

        return [
            'totalEmployees' => $totalEmployees,
            'activeToday' => $activeToday,
            'lateArrivals' => $lateArrivals,
            'earlyExits' => $earlyExits,
            'totalWorkingTime' => $totalWorkingTime,
        ];
    }

    /**
     * Calculate total working time for all employees on a specific date
     */
    private function getTotalWorkingTimeForAllEmployees($date)
    {
        $employees = User::where('role', 'employee')->get();
        $totalMinutes = 0;

        foreach ($employees as $employee) {
            $workingTime = StatusLog::getTotalWorkingTimeForUser($employee->id, $date->toDateString());
            $totalMinutes += $workingTime['total_minutes'];
        }

        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;

        return [
            'total_minutes' => $totalMinutes,
            'formatted' => $hours . ':' . str_pad($minutes, 2, '0', STR_PAD_LEFT),
            'hours' => $hours,
            'minutes' => $minutes
        ];
    }

    /**
     * Get employee-specific summary
     */
    private function getEmployeeSummary($employeeId, $request)
    {
        $query = AttendanceLog::where('user_id', $employeeId);

        // Apply date filters
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('login_time', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('login_time', '<=', $request->end_date);
        }

        $totalLogs = $query->count();
        $lateArrivals = $query->clone()->whereNotNull('late_reason')->count();
        $earlyExits = $query->clone()->whereNotNull('early_exit_reason')->count();
        $completedLogs = $query->clone()->whereNotNull('logout_time')->count();

        // Calculate total work hours
        $completedLogsQuery = $query->clone()->whereNotNull('logout_time');
        $totalMinutes = 0;
        $completedLogsQuery->get()->each(function ($log) use (&$totalMinutes) {
            $totalMinutes += $log->login_time->diffInMinutes($log->logout_time);
        });

        $totalWorkHours = round($totalMinutes / 60, 2);
        $averageWorkHours = $completedLogs > 0 ? round($totalMinutes / $completedLogs / 60, 2) : 0;

        return [
            'total_logs' => $totalLogs,
            'late_arrivals' => $lateArrivals,
            'early_exits' => $earlyExits,
            'completed_logs' => $completedLogs,
            'total_work_hours' => $totalWorkHours,
            'average_work_hours' => $averageWorkHours,
        ];
    }

    /**
     * Get attendance trend data for charts
     */
    private function getAttendanceTrend($startDate, $endDate)
    {
        $dates = [];
        $attendanceData = [];
        $currentDate = Carbon::parse($startDate);

        while ($currentDate->lte(Carbon::parse($endDate))) {
            $date = $currentDate->toDateString();
            $dates[] = $currentDate->format('M d');
            
            $attendanceCount = AttendanceLog::whereDate('login_time', $date)->count();
            $attendanceData[] = $attendanceCount;
            
            $currentDate->addDay();
        }

        return [
            'labels' => $dates,
            'data' => $attendanceData
        ];
    }

    /**
     * Get working hours trend data
     */
    private function getWorkingHoursTrend($startDate, $endDate)
    {
        $dates = [];
        $workingHoursData = [];
        $currentDate = Carbon::parse($startDate);

        while ($currentDate->lte(Carbon::parse($endDate))) {
            $date = $currentDate->toDateString();
            $dates[] = $currentDate->format('M d');
            
            $totalWorkingTime = $this->getTotalWorkingTimeForAllEmployees($currentDate);
            $workingHoursData[] = $totalWorkingTime['hours'] + ($totalWorkingTime['minutes'] / 60);
            
            $currentDate->addDay();
        }

        return [
            'labels' => $dates,
            'data' => $workingHoursData
        ];
    }

    /**
     * Get late arrivals trend data
     */
    private function getLateArrivalsTrend($startDate, $endDate)
    {
        $dates = [];
        $lateArrivalsData = [];
        $currentDate = Carbon::parse($startDate);

        while ($currentDate->lte(Carbon::parse($endDate))) {
            $date = $currentDate->toDateString();
            $dates[] = $currentDate->format('M d');
            
            $lateCount = AttendanceLog::whereDate('login_time', $date)
                ->whereNotNull('late_reason')
                ->count();
            $lateArrivalsData[] = $lateCount;
            
            $currentDate->addDay();
        }

        return [
            'labels' => $dates,
            'data' => $lateArrivalsData
        ];
    }

    /**
     * Get employee performance data
     */
    private function getEmployeePerformance($startDate, $endDate)
    {
        $employees = User::where('role', 'employee')->get();
        $performanceData = [];

        foreach ($employees as $employee) {
            $workingTime = StatusLog::getTotalWorkingTimeForUserRange(
                $employee->id, 
                $startDate, 
                $endDate
            );
            
            $lateCount = AttendanceLog::where('user_id', $employee->id)
                ->whereBetween('login_time', [$startDate, $endDate])
                ->whereNotNull('late_reason')
                ->count();

            $performanceData[] = [
                'name' => $employee->name,
                'working_hours' => $workingTime['total_minutes'] / 60,
                'late_count' => $lateCount,
                'productivity_score' => $this->calculateProductivityScore($workingTime['total_minutes'], $lateCount)
            ];
        }

        return $performanceData;
    }

    /**
     * Get status distribution data
     */
    private function getStatusDistribution($startDate, $endDate)
    {
        $statusCounts = StatusLog::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        $labels = [];
        $data = [];
        $colors = [
            'online' => '#10B981',
            'working' => '#3B82F6',
            'break' => '#F59E0B',
            'offline' => '#6B7280'
        ];

        foreach ($statusCounts as $status) {
            $labels[] = ucfirst($status->status);
            $data[] = $status->count;
        }

        return [
            'labels' => $labels,
            'data' => $data,
            'colors' => array_values($colors)
        ];
    }

    /**
     * Get top late employees
     */
    private function getTopLateEmployees($startDate, $endDate)
    {
        return AttendanceLog::with('user')
            ->whereBetween('login_time', [$startDate, $endDate])
            ->whereNotNull('late_reason')
            ->selectRaw('user_id, COUNT(*) as late_count')
            ->groupBy('user_id')
            ->orderBy('late_count', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($log) {
                return [
                    'name' => $log->user->name,
                    'late_count' => $log->late_count
                ];
            });
    }

    /**
     * Get most productive employees
     */
    private function getMostProductiveEmployees($startDate, $endDate)
    {
        $employees = User::where('role', 'employee')->get();
        $productivityData = [];

        foreach ($employees as $employee) {
            $workingTime = StatusLog::getTotalWorkingTimeForUserRange(
                $employee->id, 
                $startDate, 
                $endDate
            );
            
            $productivityData[] = [
                'name' => $employee->name,
                'working_hours' => $workingTime['total_minutes'] / 60,
                'formatted_time' => $workingTime['formatted']
            ];
        }

        // Sort by working hours descending
        usort($productivityData, function($a, $b) {
            return $b['working_hours'] <=> $a['working_hours'];
        });

        return array_slice($productivityData, 0, 5);
    }

    /**
     * Calculate productivity score
     */
    private function calculateProductivityScore($workingMinutes, $lateCount)
    {
        $workingHours = $workingMinutes / 60;
        $baseScore = min($workingHours * 10, 100); // Max 100 points for 10+ hours
        $latePenalty = $lateCount * 5; // 5 points penalty per late arrival
        
        return max(0, $baseScore - $latePenalty);
    }
}
