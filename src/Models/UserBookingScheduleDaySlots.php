<?php

namespace Fibook\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class UserBookingScheduleDaySlots extends Model
{
        protected $fillable = [
            'booking_schedule_day_id',
            'slot',
            'is_active',
        ];

        public function getSlot($timezone) : string
        {
            return Carbon::parse($this->slot)->setTimezone($timezone)->format('H:i');
        }

        public function isActiveFor(Carbon $date, string $timezone) : bool
        {
            $slotDate = $date->copy()->setTimeFromTimeString($this->slot);

            return $this->is_active && $slotDate->isFuture();
        }
}
