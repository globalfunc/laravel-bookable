<?php

namespace Fibook;

use Fibook\Filament\Resources\BookingReservationResource;
use Fibook\Filament\Resources\UserBookingScheduleResource;
use Filament\Contracts\Plugin;
use Filament\Panel;

class FibookPlugin implements Plugin
{
    public function getId(): string
    {
        return 'fibook';
    }

    public function register(Panel $panel): void
    {
        $panel
            ->resources([
                BookingReservationResource::class,
                UserBookingScheduleResource::class,
            ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
