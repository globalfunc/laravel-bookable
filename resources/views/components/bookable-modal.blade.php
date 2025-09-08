<div>
    @if($event->bookableUsers()->count())
    <flux:button x-on:click="$wire.openModal({eventId: {{$event->id}}})">Book</flux:button>
    @if(auth()->check())
        <flux:modal :name="'bookable-event-'.$event->id" wire:model.self="showBookableModal" variant="flyout">
        @if($activeEventId === $event->id)
            @livewire('booking-wizard', ['event' => $event, 'user' => $event->bookableUsers()->first()], key('modal_'.$event->id))
        @endif
        </flux:modal>
    @else
        <flux:modal name='bookable-auth' wire:model.self="showBookableLogin" variant="flyout">
            <div class="flex flex-col gap-4">
                <div>Before booking a reservation you need to login first</div>
                <flux:link :href="route('login')">{{ __('Log in') }}</flux:link>
                <div>or</div>
                <flux:link :href="route('register')">{{ __('Create an account') }}</flux:link>
            </div>
        </flux:modal>
    @endif

    @endif
</div>
