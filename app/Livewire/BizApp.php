<?php

namespace App\Livewire;

use App\Services\SugamTallyAPI;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class BizApp extends Component
{
    public $biz_app = 0;

    public function mount()
    {
        $this->biz_app = Auth::user()->BizApp;
    }

    public function togglebizApp()
    {
        try {
            SugamTallyAPI::installAddons('BizApp',$this->biz_app);
        } catch (\Exception $e) {
            Log::error('Error in togglebizApp() adding IPs on server side : ' . $e->getMessage());
            Notification::make()->title(__('Contact To Support Team'))->body('Request Timeout occurred.')->danger()->send();
            return false;
        }
    }

    public function render()
    {
        return view('livewire.biz-app');
    }
}
