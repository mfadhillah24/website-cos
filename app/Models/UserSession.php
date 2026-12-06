<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserSession extends Model
{
    protected $fillable = [
        'user_id',
        'session_hash',
        'username',
        'user_role',
        'ip_address',
        'user_agent',
        'browser',
        'os',
        'login_at',
        'last_activity_at',
        'logout_at',
        'expired_at',
        'duration_seconds',
        'status',
        'terminated_by',
    ];

    protected function casts(): array
    {
        return [
            'login_at'         => 'datetime',
            'last_activity_at' => 'datetime',
            'logout_at'        => 'datetime',
            'expired_at'       => 'datetime',
            'duration_seconds' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function terminator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'terminated_by');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'session_id', 'session_hash');
    }

    /**
     * Online status is determined strictly by recent heartbeat/activity (<= 5 minutes)
     * while the session is still active. Never equate last login with online.
     */
    public function isOnline(): bool
    {
        return $this->status === 'active'
            && $this->last_activity_at !== null
            && $this->last_activity_at->gt(now()->subMinutes(5));
    }

    public function getFormattedDurationAttribute(): string
    {
        $seconds = $this->duration_seconds;

        if ($seconds === null && $this->login_at) {
            $end = $this->logout_at ?? $this->expired_at ?? $this->last_activity_at ?? now();
            $seconds = max(0, (int) $this->login_at->diffInSeconds($end));
        }

        if ($seconds === null) {
            return '-';
        }

        if ($seconds < 60) {
            return "{$seconds} detik";
        }

        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secs = $seconds % 60;

        if ($hours > 0) {
            return "{$hours}j {$minutes}m {$secs}d";
        }

        return "{$minutes}m {$secs}d";
    }
}
