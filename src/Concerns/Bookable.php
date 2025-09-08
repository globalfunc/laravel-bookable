<?php

namespace Fibook\Concerns;

use Fibook\Models\BookingReservation;
use Fibook\Contracts\BookableUser;
use Fibook\Models\UserBookingSchedule;
use Fibook\Models\UserBookingScheduleDaySlots;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

trait Bookable
{
    /**
     * List of available bookable user, overwrite with custom logic if necessary
     */
    public function bookableUsers() : Collection
    {
        return config('fibook.user_model')::query()
            ->whereHas('bookingSchedule', function ($schedule) {
                return $schedule->where('is_active', true)
                    ->where(function ($query) {
                        return $query
                            ->whereDate('active_until', '>', now())
                            ->orWhereNull('active_until');
                });
            })
            ->with('bookingSchedule')
            ->get();
    }

    public function bookableTitle() : string
    {
        return $this->title;
    }

    public function getBookableTitleAttribute()
    {
        return $this->title;
    }

    public function bookablePrice(): float
    {
        return 34.5;
    }

    public function reservations(): MorphMany
    {
        return $this->morphMany(BookingReservation::class, 'bookable');
    }

    public function durations() : array
    {
        return [30, 45, 60, 90, 120];
    }

    public function getAvailableSlotsFor(BookableUser $user, Carbon $date, string $timezone, int $duration) : Collection
    {
        $schedule = UserBookingSchedule::where('user_id', $user->id)->firstOrFail();
        $buffer = $schedule->buffer_between_bookings;
        $dayOfWeek = $schedule->weeklySchedule()->where('day', $date->format('l'))->first();
        if (! $dayOfWeek) {
            return collect();
        }

        $driver = DB::getDriverName();
        $dateStr = "'".$date->format('Y-m-d')."'";
        if ($driver === 'pgsql') {
            $slotStart = "($dateStr || ' ' || bs.slot)::timestamp";
            $slotEnd   = "($dateStr || ' ' || bs.slot)::timestamp + INTERVAL '$duration minute'";
        } else {
            // MySQL / MariaDB
            $slotStart = "CAST(CONCAT($dateStr, ' ', bs.slot) AS DATETIME)";
            $slotEnd   = "CAST(CONCAT($dateStr, ' ', bs.slot) AS DATETIME) + INTERVAL $duration MINUTE";
        }

        $query = UserBookingScheduleDaySlots::from('user_booking_schedule_day_slots as bs')
        ->whereNotExists(function($query) use ($slotEnd, $slotStart, $buffer) {
            $query->select(DB::raw(1))
                          ->from('booking_reservations')
                          ->whereRaw("(booking_reservations.from - INTERVAL '$buffer MINUTE') < $slotEnd")
                          ->whereRaw("(booking_reservations.to + INTERVAL '$buffer MINUTE') > $slotStart");
        })
        ->where('is_active', true)
        ->where('booking_schedule_day_id', $dayOfWeek->id);

        if ($date->isToday()) {
            $query->whereRaw("bs.slot >= timezone('utc', now())::time(0)"); //pg sql only
        }

        $query->orderBy('slot');

        return $query->get();
    }

    public function activeDays(BookableUser $user) : Collection
    {
        return $user->bookingSchedule->activeDays;
    }
}
