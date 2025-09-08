<?php

namespace Fibook\Filament\Resources\UserBookingScheduleResource\Pages;

use Fibook\Filament\Resources\UserBookingScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUserBookingSchedule extends EditRecord
{
    protected static string $resource = UserBookingScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
