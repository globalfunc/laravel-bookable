<?php

namespace Fibook\Contracts;

use Carbon\Carbon;

interface BookableUser
{
    public function isAvailableForBooking(Carbon $date) : bool;
}
