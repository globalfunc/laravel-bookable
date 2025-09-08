<div class="flex flex-col">
    <div class="text-gray-600 p-2 text-center text-lg font-bold">
        {{__('Pick start time')}}
    </div>
    @if (!empty($selectedDay))
        <div class="grid grid-cols-4 gap-2">
            @foreach ($slots as $slot)
            @if ($slot->isActiveFor($selectedDay, $timezone))
                <div
                wire:click="selectSlot({{$slot->id}})"
                class="{{$selectedSlot == $slot->id ? 'bg-sky-400' : ''}} text-white text-sm bg-gray-300 hover:bg-sky-400 hover:text-white rounded-2xl p-2 cursor-pointer">
                    {{ $slot->getSlot($timezone) }}
                </div>
            @endif
            @endforeach
        </div>
    @else
        <div class="text-gray-600 p-2 text-center text-lg font-bold">
            {{__('Choose date')}}
        </div>
    @endif

</div>
