<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'title',
        'break_reason',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the status log.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the next status log for the same user.
     */
    public function nextStatusLog()
    {
        return $this->hasOne(StatusLog::class, 'user_id', 'user_id')
            ->where('id', '>', $this->id)
            ->orderBy('id');
    }

    /**
     * Get the previous status log for the same user.
     */
    public function previousStatusLog()
    {
        return $this->hasOne(StatusLog::class, 'user_id', 'user_id')
            ->where('id', '<', $this->id)
            ->orderBy('id', 'desc');
    }

    /**
     * Calculate duration between this status and the next one.
     */
    public function getDurationAttribute()
    {
        $nextLog = $this->nextStatusLog;
        if (!$nextLog) {
            return null;
        }

        $minutes = $this->created_at->diffInMinutes($nextLog->created_at);
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;

        return $hours . ':' . str_pad($remainingMinutes, 2, '0', STR_PAD_LEFT);
    }

    /**
     * Get duration in minutes for this status log.
     */
    public function getDurationInMinutes()
    {
        $nextLog = $this->nextStatusLog;
        if (!$nextLog) {
            // If this is the latest status and it's still working, calculate until now
            if ($this->status === 'working') {
                return $this->created_at->diffInMinutes(now());
            }
            return 0;
        }

        return $this->created_at->diffInMinutes($nextLog->created_at);
    }

    /**
     * Calculate total working time for a user on a specific date.
     */
    public static function getTotalWorkingTimeForUser($userId, $date = null)
    {
        $date = $date ?: now()->toDateString();
        
        $workingLogs = self::where('user_id', $userId)
            ->where('status', 'working')
            ->whereDate('created_at', $date)
            ->orderBy('created_at')
            ->get();

        $totalMinutes = 0;
        
        foreach ($workingLogs as $log) {
            $totalMinutes += $log->getDurationInMinutes();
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
     * Calculate total working time for a user between date range.
     */
    public static function getTotalWorkingTimeForUserRange($userId, $startDate, $endDate)
    {
        $workingLogs = self::where('user_id', $userId)
            ->where('status', 'working')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at')
            ->get();

        $totalMinutes = 0;
        
        foreach ($workingLogs as $log) {
            $totalMinutes += $log->getDurationInMinutes();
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
}
