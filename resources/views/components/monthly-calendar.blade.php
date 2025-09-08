 <div class="flex flex-col justify-center items-center" x-init="$wire.timezone = Intl.DateTimeFormat().resolvedOptions().timeZone; $dispatch('updateSlotsTimezone', {ts: Intl.DateTimeFormat().resolvedOptions().timeZone})">
    @include('partials.booking-header', ['steps' => $steps])

    <div class="flex gap-x-8 mt-6">
        {{-- Appointment details  --}}
        <div class="flex flex-col gap-4 w-1/3 pt-4">
            <div class="flex items-center gap-x-2 text-lg">
                <x-heroicon-o-map-pin class="size-6" />
                {{$event->bookableTitle()}}
            </div>

            @if ($bookableUsers->count() == 1)
                <div class="flex items-center gap-x-2">
                    <x-heroicon-o-user class="size-6" />
                    {{$selectedUser->name}}
                </div>
            @else
            <ul>
                <li class="flex items-center gap-x-2">
                    <x-heroicon-o-user class="size-6" />
                    <flux:select
                        wire:model.live="selectedUserId"
                        placeholder="Choose host...">
                        @foreach($bookableUsers as $host)
                            <flux:select.option value="{{$host->id}}">{{$host->name}}</flux:select.option>
                        @endforeach
                    </flux:select>
                </li>
            </ul>
            @endif

            @if (count($durations) == 1)
                <div class="flex items-center gap-x-2">
                    <x-heroicon-o-clock class="size-6" />
                    {{$duration}} min
                </div>
            @else
            <ul>
                <li class="flex items-center gap-x-2">
                    <x-heroicon-o-clock class="size-6" />
                    <flux:select
                        wire:model.live="duration"
                        x-on:change="$dispatch('updateSlotsDuration', {duration: $event.target.value})"
                        placeholder="Choose duration...">
                        @foreach($durations as $duration)
                            <flux:select.option value="{{$duration}}">{{$duration}} min</flux:select.option>
                        @endforeach
                    </flux:select>
                </li>
            </ul>
            @endif

            <ul>
                <li class="flex items-center gap-x-2">
                    <x-heroicon-o-globe-alt class="size-6" />
                    <flux:select
                        wire:model="timezone"
                        x-on:change="$dispatch('updateSlotsTimezone', {ts: $event.target.value})"
                        searchable
                        placeholder="Your timezone">
                        @foreach($timezones as $timezone)
                            <flux:select.option value="{{$timezone}}">
                                {{$timezone}} ({{now()->setTimezone($timezone)->format('H:i:s')}})
                            </flux:select.option>
                        @endforeach
                    </flux:select>
                </li>
            </ul>
        </div>

        {{-- Calendar view  --}}
        <div>
            <div class="flex justify-center align-middle items-center gap-x-6">
                <div wire:click="prevMonth()">
                    <x-heroicon-o-arrow-left
                    class="size-10 text-gray-600 hover:text-gray-900 hover:bg-gray-300 rounded-full p-2 cursor-pointer"/>
                </div>
                <div class="text-2xl font-extrabold">
                    {{$currentMonth->format('M Y')}}
                </div>
                <div wire:click="nextMonth()">
                    <x-heroicon-o-arrow-right
                    class="size-10 text-gray-600 hover:text-gray-900 hover:bg-gray-300 rounded-full p-2 cursor-pointer"/>
                </div>
            </div>
            @livewire('calendar', ['currentMonth' => $this->currentMonth, 'selectedDay' => $this->selectedDay, 'activeDays' => $this->activeDays], key('monthview_'.$this->currentMonth->month))
        </div>
        {{-- Appointment slots --}}
        @livewire('day-slots', ['selectedDay' => $this->selectedDay, 'selectedSlot' => $this->selectedSlot?->id, 'timezone' => $this->timezone, 'slots' => $slots], key('slots'.$this->selectedDay?->day ?: '-'))
    </div>

    @if($this->getErrorBag()->isNotEmpty())
    <div class="flex flex-col justify-center gap-4">
    @foreach($this->getErrorBag()->all() as $error)
        <div class="flex text-sm text-red-300 items-center gap-x-2">
            <x-heroicon-o-exclamation-circle class="size-6" />
            <span>{{$error}}</span>
        </div>
    @endforeach
    </div>
    @endif
    @include('partials.booking-footer')
 </div>

