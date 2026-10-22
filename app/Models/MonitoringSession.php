<?php

namespace App\Models;

use App\Enums\MonitoringSessionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonitoringSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'classroom_id',
        'device_id',
        'teacher_id',
        'quality',
        'fps',
        'max_width',
    ];

    protected function casts(): array
    {
        return [
            'status' => MonitoringSessionStatus::class,
            'started_at' => 'datetime',
            'stopped_at' => 'datetime',
            'duration_seconds' => 'integer',
            'quality' => 'integer',
            'fps' => 'integer',
            'max_width' => 'integer',
            'frames_count' => 'integer',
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
     * @return BelongsTo<Device, $this>
     */
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
