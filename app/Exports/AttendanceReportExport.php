<?php

namespace App\Exports;

use App\Models\AttendanceLog;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = AttendanceLog::with(['user', 'statusLogs']);

        // Apply filters
        if (isset($this->filters['start_date']) && $this->filters['start_date']) {
            $query->whereDate('login_time', '>=', $this->filters['start_date']);
        }

        if (isset($this->filters['end_date']) && $this->filters['end_date']) {
            $query->whereDate('login_time', '<=', $this->filters['end_date']);
        }

        if (isset($this->filters['employee_id']) && $this->filters['employee_id']) {
            $query->where('user_id', $this->filters['employee_id']);
        }

        return $query->orderBy('login_time', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Employee Name',
            'Email',
            'Mobile',
            'Login Date',
            'Login Time',
            'Logout Date',
            'Logout Time',
            'Work Hours',
            'Late Arrival',
            'Late Reason',
            'Admin Late Note',
            'Early Exit',
            'Early Exit Reason',
            'Status Changes',
        ];
    }

    public function map($attendanceLog): array
    {
        $workHours = $attendanceLog->logout_time 
            ? $attendanceLog->login_time->diffInHours($attendanceLog->logout_time) . ':' . 
              str_pad($attendanceLog->login_time->diffInMinutes($attendanceLog->logout_time) % 60, 2, '0', STR_PAD_LEFT)
            : 'In Progress';

        $isLate = $attendanceLog->login_time->format('H:i') > '10:10' ? 'Yes' : 'No';
        $isEarlyExit = $attendanceLog->logout_time && $attendanceLog->logout_time->format('H:i') < '17:00' ? 'Yes' : 'No';

        $statusChanges = $attendanceLog->statusLogs->map(function ($statusLog) {
            return $statusLog->status . ' (' . $statusLog->created_at->format('H:i') . ')';
        })->implode(', ');

        return [
            $attendanceLog->user->name,
            $attendanceLog->user->email,
            $attendanceLog->user->mobile,
            $attendanceLog->login_time->format('Y-m-d'),
            $attendanceLog->login_time->format('H:i:s'),
            $attendanceLog->logout_time ? $attendanceLog->logout_time->format('Y-m-d') : 'N/A',
            $attendanceLog->logout_time ? $attendanceLog->logout_time->format('H:i:s') : 'N/A',
            $workHours,
            $isLate,
            $attendanceLog->late_reason ?? 'N/A',
            $attendanceLog->admin_late_note ?? 'N/A',
            $isEarlyExit,
            $attendanceLog->early_exit_reason ?? 'N/A',
            $statusChanges,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20, // Employee Name
            'B' => 25, // Email
            'C' => 15, // Mobile
            'D' => 12, // Login Date
            'E' => 12, // Login Time
            'F' => 12, // Logout Date
            'G' => 12, // Logout Time
            'H' => 12, // Work Hours
            'I' => 12, // Late Arrival
            'J' => 30, // Late Reason
            'K' => 30, // Admin Late Note
            'L' => 12, // Early Exit
            'M' => 30, // Early Exit Reason
            'N' => 40, // Status Changes
        ];
    }
}
