<?php

namespace App\Livewire;

use App\Services\SugamTallyAPI;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class CredFlow extends Component
{
    public $cred_flow = 0;

    public function mount()
    {
        $this->cred_flow = Auth::user()->CredFlow;
    }

    public function togglecred_flow()
    {
        try {
            SugamTallyAPI::installAddons('CredFlow',$this->cred_flow);
        } catch (\Exception $e) {
            Log::error('Error in togglecred_flow() adding IPs on server side : ' . $e->getMessage());
            Notification::make()->title(__('Contact To Support Team'))->body('Request Timeout occurred.')->danger()->send();
            return false;
        }
    }

    public function render()
    {
        return view('livewire.cred-flow');
    }
}
