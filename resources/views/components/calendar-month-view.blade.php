<div class="grid grid-cols-[40px_40px_40px_40px_40px_40px_40px] auto-rows-[40px] gap-2">
    @foreach($weekDays as $day)
        <div class="text-gray-600 p-2 text-center text-lg font-bold">
            {{$day}}
        </div>
    @endforeach

    @while ($startDate->lt($endDate))
        @if($startDate->format('Y-m-d') == $selectedDay?->format('Y-m-d'))
            <div
            class="{{ !$this->isDateActive($startDate) ? 'text-gray-300' : 'text-white bg-sky-400' }} text-sm rounded-full flex flex-col items-center justify-center cursor-pointer"
        >
            <div class="w-2 h-2 bg-white rounded-full"></div>
            <span>{{$startDate->day}}</span>
        </div>
        @else
            <div
            class="{{ !$this->isDateActive($startDate) ? 'text-gray-300' : 'text-white bg-sky-300 hover:bg-sky-400' }} text-sm rounded-full flex flex-col items-center justify-center cursor-pointer"
            @if ($this->isDateActive($startDate))
                wire:click="selectDay('{{$startDate}}')"
            @endif
        >
            <span>{{$startDate->day}}</span>
        </div>
        @endif
        @php
            $startDate->addDay();
        @endphp
    @endwhile
</div>
