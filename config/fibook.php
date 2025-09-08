<?php

use App\Models\AdminUser;
use App\Models\User;

return [
    'user_model' => User::class,
    'bookable_entities' => [ // Morph map of bookable entities.
        'event' => 'App\Models\Event',
    ],
    'admin' => [
        'preselectedTimezone' => 'Europe/Sofia',
        'timezonesList' => DateTimeZone::EUROPE,//DateTimeZone::ALL,
        'slots' => [
            'interval' => 30, //render slot intervals (minutes)
            'start_time' => '09:00',
            'end_time' => '18:00',
            'buffer_between_bookings' => 30, // buffer interval in minutes before and after a reservation
            'earliest_booking_after' => 60, // earliest available booking slot i.e if now is 9:12, next available slot will be at 10:00 (for 30 minute iterations)
        ],
        'days' => [
            'Monday',
            'Tuesday',
            'Wednesday',
            'Thursday',
            'Friday',
            //'Saturday',
            //'Sunday',
        ],
    ],
];
