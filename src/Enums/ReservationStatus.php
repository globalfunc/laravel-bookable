<?php

namespace Fibook\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ReservationStatus: int implements HasLabel, HasColor
{
    case Created = 0;

    case Paid = 1;

    case HostCanceled = 2;

    case ReserveeCanceled = 3;

    public function getLabel(): ?string
    {
        return $this->name;

        // or

        return match ($this) {
            self::Created => 'Created',
            self::Paid => 'Paid',
            self::HostCanceled => 'Cancelled by host',
            self::ReserveeCanceled => 'Cancelled by reservee',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::Created => 'gray',
            self::HostCanceled => 'warning',
            self::Paid => 'success',
            self::ReserveeCanceled => 'danger',
        };
    }
}
