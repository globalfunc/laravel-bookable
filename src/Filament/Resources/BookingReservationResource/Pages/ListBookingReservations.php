<?php

namespace Fibook\Filament\Resources\BookingReservationResource\Pages;

use Fibook\Filament\Resources\BookingReservationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBookingReservations extends ListRecords
{
    protected static string $resource = BookingReservationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
