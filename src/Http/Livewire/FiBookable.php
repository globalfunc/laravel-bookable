<?php

namespace Fibook\Http\Livewire;

use Fibook\Contracts\BookableEntity;
use Fibook\Contracts\BookableUser;
use Fibook\Models\UserBookingScheduleDaySlots;
use Carbon\Carbon;
use DateTimeZone;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Spatie\LivewireWizard\Components\StepComponent;

class FiBookable extends StepComponent
{
    public Carbon $currentMonth;

    public ?Carbon $selectedDay;

    public $selectedSlot = null;

    public BookableEntity $event;

    public Collection $slots;

    public Collection $bookableUsers;

    public BookableUser $selectedUser;

    public int $selectedUserId;

    public array $durations;

    public $timezone = 'UTC';

    public Collection $activeDays;

    public array $timezones = [];

    public int $duration = 30;

    public function mount(BookableEntity $event, BookableUser $selectedUser, ?Carbon $selectedDay = null, $selectedSlot = null)
    {
        $this->js("console.log('remount monthly calendar')");
        $this->currentMonth = now()->startOfMonth();
        $this->timezones = DateTimeZone::listIdentifiers(DateTimeZone::ALL);
        $this->event = $event;
        $this->bookableUsers = $this->event->bookableUsers();
        $this->selectedUserId = $selectedUser->id;
        $this->selectedDay = $selectedDay;
        $this->selectedSlot = $selectedSlot;
        $this->selectedUser = $selectedUser;
        $this->activeDays = $this->event->activeDays($this->selectedUser)->pluck('day');
        $this->durations = $this->event->durations();

        $this->selectDay($this->selectedDay);

        if ($this->selectedSlot) {
            $this->dispatch('preselectSlot', ['slot' => $this->selectedSlot->id]);
        }
    }

    public function nextMonth()
    {
        $this->currentMonth->addMonth();
        $this->selectedDay = null;
    }

    public function prevMonth()
    {
        $this->currentMonth->subMonth();
        $this->selectedDay = null;
    }

    public function stepInfo(): array
    {
        return [
            'label' => __('Choose time'),
            'icon' => 'bolt',
        ];
    }

    #[On('updateSelectedDay')]
    public function selectDay($day)
    {
        $this->selectedDay = Carbon::parse($day);
        if ($this->isActiveDay($this->selectedDay)) {
            $this->slots = $this->event->getAvailableSlotsFor(
                $this->selectedUser,
                $this->selectedDay,
                $this->timezone,
                $this->duration
            );
        } else {
            $this->slots = collect();
        }
    }

    public function isActiveDay(Carbon $date) : bool
    {
        return in_array($date->format('l'), $this->activeDays->all()) &&
            $this->selectedUser->isAvailableForBooking($date);
    }


    #[On('updateSlotsDuration')]
    public function onDurationChange(int $duration)
    {
        $this->slots = $this->event->getAvailableSlotsFor(
            $this->selectedUser,
            $this->selectedDay,
            $this->timezone,
            $duration
        );
    }

    public function updatedSelectedUserId()
    {
        $this->selectedUser = $this->bookableUsers->firstWhere('id', $this->selectedUserId);
        $this->activeDays = $this->event->activeDays($this->selectedUser)->pluck('day');
        $this->durations = $this->event->durations();
        $this->selectedSlot = null;
        $this->selectDay($this->selectedDay);
    }



    #[On('updateSelectedSlot')]
    public function updateSelectedSlot(UserBookingScheduleDaySlots $slot)
    {
        $this->selectedSlot = $slot;
        $this->skipRender();
    }

    public function render()
    {
        $method = __METHOD__;
        $this->js("console.log('{$method}')");
        return view('fibook::components.monthly-calendar');
    }

    public function nextStep()
    {
        if (!$this->selectedSlot) {
            $this->addError('noSlot', __('Plese pick a time for your reservation before proceeding.'));
            return;
        }
        parent::nextStep();
    }
}
