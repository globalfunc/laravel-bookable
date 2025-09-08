<?php

namespace Fibook\Http\Livewire;

use Spatie\LivewireWizard\Components\WizardComponent;
use Fibook\Http\Livewire\FiBookable as CalendarStep;
use Fibook\Http\Livewire\BookingPayment as PaymentStep;
use Fibook\Contracts\BookableEntity;
use Fibook\Contracts\BookableUser;

class FibookWidget extends WizardComponent
{
    public ?BookableEntity $event = null;

    public BookableUser $user;

    public function mount(BookableUser $user)
    {
        $this->user = $user;
    }

    public function steps() : array
    {
        return [
            CalendarStep::class,
            PaymentStep::class,
        ];
    }

     public function initialState(): array
    {
        return [
            'calendar-step' => [
                'event' => $this->event,
                'selectedUser' => $this->user,
            ],
        ];
    }
}
