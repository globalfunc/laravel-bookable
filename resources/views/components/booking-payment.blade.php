<div class="flex flex-col gap-4 items-center justify-center">
    @include('partials.booking-header')

    <div class="flex flex-col gap-4">
        <h1 class="text-2xl font-bold p-6">{{__('You are about to make a reservation for')}}</h1>
        <div class="flex gap-x-2 items-center">
            {{$event->bookableTitle()}}
        </div>
        <div class="flex gap-x-2 items-center">
            <x-heroicon-o-user class="size-6" />
            {{$selectedUser->name}}
        </div>
        <div class="flex gap-x-2 items-center">
            <x-heroicon-o-calendar class="size-6"/>
            {{$selectedDay->format('F j, Y')}} @ {{$selectedSlot->getSlot($timezone)}}
        </div>

        <div class="flex gap-x-2 items-center">
            <x-heroicon-o-clock class="size-6"/>
            {{$duration}} min.
        </div>

        <div class="flex gap-x-2 items-center">
            <x-heroicon-o-currency-dollar class="size-6"/>
            {{$event->bookablePrice()}}$
        </div>

        <div class="flex gap-x-2 items-center">
            <x-heroicon-o-credit-card class="size-6"/>
            <flux:select
                wire:model.live="paymentProvider"
                placeholder="Choose payment provider">
                @foreach($paymentProviders as $paymentProvider)
                    <flux:select.option value="{{$paymentProvider}}">{{$paymentProvider}}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
    </div>

    <div>
        @if (!$this->reservationMade)
        <button
            type="button"
            class="text-white bg-sky-300 hover:bg-sky-400 focus:outline-none focus:ring-4 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700"
            wire:click="makeReservation()">
            {{ __('Make reservation')}}
        </button>
        @else
        <div class="flex flex-col justify-center gap-y-2">
            <p class="flex items-center text-lg font-semibold">
                <x-heroicon-o-check-circle class="size-6 text-sky-400"/>
                <span>
                    {{ __('Reservation created successfully')}}
                </span>
            </p>
            <p class="text-gray-400 text-sm">
                {{ __('Check your email for further details') }}
            </p>
        </div>
        @endif
    </div>
    @if (!$reservationMade)
    @include('partials.booking-footer')
    @endif

</div>
