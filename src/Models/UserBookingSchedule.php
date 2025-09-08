<?php

namespace Fibook\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserBookingSchedule extends Model
{
    protected $fillable = [
        'user_id',
        'active_from',
        'active_until',
        'buffer_between_bookings',
        'buffer_next_booking',
        'is_active',
    ];

    protected $casts = [
        'active_from' => 'datetime',
        'active_until' => 'datetime',
    ];

    public function weeklySchedule() : HasMany
    {
        return $this->hasMany(UserBookingScheduleDay::class, 'booking_schedule_id');
    }

    public function activeDays() : HasMany
    {
        return $this->hasMany(UserBookingScheduleDay::class, 'booking_schedule_id')->where('is_active', true);
    }

    public function user() : BelongsTo
    {
        return $this->belongsTo(config('fibook.user_model'));
    }

    public function isActive(Carbon $date) : bool
    {
        if (! $this->is_active) {
            return false;
        }

        $date = $date->copy()->utc();

        if ($this->active_until instanceof Carbon) {
            return $date->between($this->active_from, $this->active_until);
        }

        return $date->gt($this->active_from);
    }
}
