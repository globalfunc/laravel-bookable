<?php

namespace Fibook\Contracts;

use Carbon\Carbon;
use Illuminate\Support\Collection;

interface BookableEntity
{
    public function bookableUsers() : Collection;

    public function bookableTitle() : string;

    public function durations() : array;

    public function getAvailableSlotsFor(BookableUser $user, Carbon $date, string $timezone, int $duration) : Collection;

    public function activeDays(BookableUser $user) : Collection;
}
