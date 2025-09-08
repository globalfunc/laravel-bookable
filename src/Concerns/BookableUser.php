<?php

namespace Fibook\Concerns;

use Fibook\Models\UserBookingSchedule;
use Carbon\Carbon;

trait BookableUser
{
    public function isAvailableForBooking(Carbon $date) : bool
    {
        return $this->bookingSchedule?->isActive($date) ?: false;
    }

    public function bookingSchedule()
    {
        return $this->hasOne(UserBookingSchedule::class, 'user_id');
    }
}
