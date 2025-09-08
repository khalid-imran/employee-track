<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'login_time',
        'logout_time',
        'late_reason',
        'admin_late_note',
        'early_exit_reason',
    ];

    protected $casts = [
        'login_time' => 'datetime',
        'logout_time' => 'datetime',
    ];

    /**
     * Get the user that owns the attendance log.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the status logs for this attendance log.
     */
    public function statusLogs()
    {
        return $this->hasMany(StatusLog::class, 'user_id', 'user_id');
    }

    /**
     * Check if the login was late (after 10:10 AM).
     */
    public function isLateLogin()
    {
        return $this->login_time->format('H:i') > '10:10';
    }

    /**
     * Check if the logout was early (before 5:00 PM).
     */
    public function isEarlyExit()
    {
        return $this->logout_time && $this->logout_time->format('H:i') < '17:00';
    }

    /**
     * Calculate total work hours.
     */
    public function getWorkHoursAttribute()
    {
        if (!$this->logout_time) {
            return null;
        }

        $hours = $this->login_time->diffInHours($this->logout_time);
        $minutes = $this->login_time->diffInMinutes($this->logout_time) % 60;
        
        return $hours . ':' . str_pad($minutes, 2, '0', STR_PAD_LEFT);
    }
}
