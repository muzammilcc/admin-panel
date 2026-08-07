<?php

namespace App\Livewire;

use App\Services\ActivateTally;
use Livewire\Component;

class ActivateTallyLicense extends Component
{
    public function fetchUrl()
    {
        $url = ActivateTally::getActivateTally();
        $this->dispatch('activate-tally',  $url);
    }
    public function render()
    {
        return view('livewire.activate-tally-license');
    }
}
