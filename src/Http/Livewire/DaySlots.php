<?php

namespace Fibook\Http\Livewire;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Attributes\Reactive;
use Livewire\Component;

class DaySlots extends Component
{
    public $timezone;

    #[Reactive]
    public ?Carbon $selectedDay;

    #[Reactive]
    public Collection $slots;

    public $selectedSlot = null;

    public function render()
    {
        $method = __METHOD__;
        $this->js("console.log('{$method}')");
        return view('fibook::components.day-slots');
    }

    #[On('updateSlotsTimezone')]
    public function onTsChange(string $ts)
    {
        $this->timezone = $ts;
    }

    #[On('preselectSlot')]
    public function updateSelectedSlot(int $selectedSlot)
    {

        $this->selectedSlot = $selectedSlot;
    }


    public function selectSlot(int $slot)
    {
        $this->selectedSlot = $slot;
        $this->dispatch('updateSelectedSlot', slot: $slot);
    }
}
