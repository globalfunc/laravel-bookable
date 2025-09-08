<?php

namespace Fibook\Http\Livewire;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\Reactive;
use Livewire\Component;

class Calendar extends Component
{

    public Carbon $startDate;

    public Carbon $endDate;

    #[Reactive]
    public Collection $activeDays;

    #[Reactive]
    public Carbon $currentMonth;

    public ?Carbon $selectedDay;

    public function boot()
    {
        $this->startDate = $this->currentMonth->copy()->startOfWeek();
        $this->endDate = $this->currentMonth->copy()->endOfMonth()->endOfWeek();
    }

    public function selectDay($day)
    {
        $day = Carbon::parse($day);
        $this->selectedDay = $day;
        $this->dispatch('updateSelectedDay', day : $day);
    }

    public function isDateActive(Carbon $date): bool
    {
        $activeDays = $this->activeDays->all();

        return ($date->isFuture() || $date->isToday()) && in_array($date->format('l'), $activeDays);
    }

    public function render()
    {
        $method = __METHOD__;
        $this->js("console.log('{$method}')");
        return view('fibook::components.calendar-month-view', ['weekDays' => $this->getWeekDays()]);
    }

    private function getWeekDays() : array
    {
        $weekDayNames = [];
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();

        while($startOfWeek->lt($endOfWeek)) {
            $weekDayNames[] = $startOfWeek->locale('bg_BG')->format('D');
            $startOfWeek->addDay();
        }

        return $weekDayNames;
    }
}
