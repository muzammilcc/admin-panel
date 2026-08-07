<?php

namespace App\Livewire;

use App\Models\SugamUser;
use App\Models\User;
use App\Services\SugamTallyAPI;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class IpRestriction extends Component
{
    public $ip_restriction = 'disable';

    public function mount()
    {
        $this->ip_restriction = Auth::user()->ip_restriction;
    }

    public function toggleipRestriction()
    {
        $this->ip_restriction = ($this->ip_restriction == '1') ? 'enable' : 'disable';
        try {
            if (User::where('id', Auth::user()->id)->update(['ip_restriction' => $this->ip_restriction])) {
                if ($this->ip_restriction == 'disable') {
                    SugamTallyAPI::saveUserIPtoRemote("", SugamUser::pluck('id')->toArray(), $this->ip_restriction);
                } else {
                    Notification::make()->title(__('Success'))->body('IP restriction ' . $this->ip_restriction . ' successfully')->success()->seconds(10)->send();
                }
            } else {
                Notification::make()->title(__('Error'))->body('IP restriction failed to ' . $this->ip_restriction)->danger()->seconds(10)->send();
            }
        } catch (\Exception $e) {
            Log::error('Error in toggleipRestriction() adding IPs on server side : ' . $e->getMessage());
            Notification::make()->title(__('Contact To Support Team'))->body('Request Timeout occurred.')->danger()->send();
            return false;
        }
    }

    public function render()
    {
        return view('livewire.ip-restriction');
    }
}
