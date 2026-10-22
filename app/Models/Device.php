<?php

namespace App\Models;

use App\Enums\DeviceStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Laravel\Sanctum\PersonalAccessToken;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'name',
        'hostname',
        'ip_address',
        'classroom_id',
        'agent_version',
        'os_version',
        'os_info',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'status' => DeviceStatus::class,
            'os_info' => 'array',
            'metadata' => 'array',
            'last_seen_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Classroom, $this>
     */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * @return HasMany<MonitoringSession, $this>
     */
    public function monitoringSessions(): HasMany
    {
        return $this->hasMany(MonitoringSession::class);
    }

    /**
     * @return MorphMany<PersonalAccessToken, $this>
     */
    public function tokens(): MorphMany
    {
        return $this->morphMany(PersonalAccessToken::class, 'tokenable');
    }

    public function isOnline(): bool
    {
        if ($this->last_seen_at === null) {
            return false;
        }

        $threshold = (int) config('classmonitor.presence.online_threshold_seconds', 60);

        return $this->last_seen_at->greaterThan(now()->subSeconds($threshold));
    }

    /**
     * Batasi query ke perangkat yang heartbeat-nya masih dianggap online.
     *
     * @param  Builder<Device>  $query
     */
    public function scopeOnline(Builder $query): void
    {
        $threshold = (int) config('classmonitor.presence.online_threshold_seconds', 60);

        $query->where('last_seen_at', '>=', now()->subSeconds($threshold));
    }

    /**
     * @param  Builder<Device>  $query
     */
    public function scopeApproved(Builder $query): void
    {
        $query->where('status', DeviceStatus::Approved);
    }
}
