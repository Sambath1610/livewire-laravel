<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Option;

class Poll extends Component
{
     protected $listeners = [
        'pollCreated' => 'render'
    ];
    public function render()
    {
        $polls =  \App\Models\Poll::with('options.votes')->latest()->get();


        return view('livewire.poll', ['polls' => $polls]);
    }

    public function vote(Option $optionId)
    {
        $optionId->votes()->create();
    }
}
