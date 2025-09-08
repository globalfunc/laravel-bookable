<?php

namespace Fibook\Http\Livewire;

use Fibook\Contracts\BookableEntity;
use Livewire\Component;

class BookableModal extends Component
{
    public bool $showBookableModal = false;

    public bool $showBookableLogin = false;

    public ?int $activeEventId = null;

    public ?BookableEntity $event = null;

    public $eventKey;

    public function mount(BookableEntity $event)
    {
        $this->event = $event;
        $this->eventKey = 'modal_' . $event->id;
    }

    public function render()
    {
        return view('fibook::components.bookable-modal');
    }

    public function openModal($data)
    {
        if (! auth()->check()) {
            $this->showBookableLogin = true;
        } else {
            $this->showBookableModal = true;
            $this->activeEventId = $data['eventId'];
        }
    }
}
