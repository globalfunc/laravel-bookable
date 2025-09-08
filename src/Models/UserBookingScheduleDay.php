<?php

namespace Fibook\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserBookingScheduleDay extends Model
{
    protected $fillable = [
        'booking_schedule_id',
        'day',
        'is_active',
    ];

    public function dailySlots() : HasMany
    {
        return $this->hasMany(UserBookingScheduleDaySlots::class, 'booking_schedule_day_id');
    }
}
