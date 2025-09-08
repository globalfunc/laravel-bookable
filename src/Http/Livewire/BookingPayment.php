<?php

namespace Fibook\Http\Livewire;

use Fibook\Enums\ReservationStatus;
use Fibook\Models\BookingReservation;
use Carbon\Carbon;
use Spatie\LivewireWizard\Components\StepComponent;

class BookingPayment extends StepComponent
{

    public bool $reservationMade = false;

    public array $paymentProviders;

    public ?string $paymentProvider = null;

    public function stepInfo(): array
    {
        return [
            'label' => 'Payment',
            'icon' => 'billing',
        ];
    }

    public function mount()
    {
        $this->paymentProviders = [
            'Stripe',
            'Paypal',
        ];
    }

    public function render()
    {
        $bookingData = $this->state()->forStep('calendar-step');
        $selectedSlot = $bookingData['selectedSlot'];
        $selectedDay = Carbon::parse($bookingData['selectedDay']);
        $selectedUser = $bookingData['selectedUser'];
        $duration = $bookingData['duration'];
        $timezone = $bookingData['timezone'];

        return view('fibook::components.booking-payment', [
            'selectedSlot' => $selectedSlot,
            'selectedDay' => $selectedDay,
            'selectedUser' => $selectedUser,
            'bookableUser' => $selectedUser,
            'duration' => $duration,
            'timezone' => $timezone,
            'event' => $bookingData['event'],
        ]);
    }

    public function makeReservation()
    {
        $bookingData = $this->state()->forStep('calendar-step');
        $selectedUser = $bookingData['selectedUser'];
        $selectedSlot = $bookingData['selectedSlot'];
        $duration = $bookingData['duration'];
        $from = Carbon::parse($bookingData['selectedDay'])->setTimeFromTimeString($selectedSlot->slot);
        $to = $from->copy()->addMinutes($duration);
        $bookable = $bookingData['event'];
        $reservation = BookingReservation::create([
            'bookable_user_id' => $selectedUser->id,
            'bookable_id' => $bookable->id,
            'bookable_type' => $bookable->getMorphClass(),
            'from' => $from,
            'to' => $to,
            'duration' => $duration,
            'status' => ReservationStatus::Created,
            'details' => [
                'reservee' => [
                    'name' => 'Mr. Mojo',
                    'email' => 'mojo@example.com',
                    'timezone' => $bookingData['timezone'],
                ],
            ],
        ]);

        $this->reservationMade = true;
    }
}
