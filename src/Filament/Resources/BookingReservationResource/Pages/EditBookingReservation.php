<?php

namespace Fibook\Filament\Resources\BookingReservationResource\Pages;

use Fibook\Filament\Resources\BookingReservationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBookingReservation extends EditRecord
{
    protected static string $resource = BookingReservationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
