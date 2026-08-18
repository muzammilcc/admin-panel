<?php

namespace App\Livewire;

use Livewire\Component;
use Filament\Forms\Form;
use Filament\Notifications\Actions\Action;
use App\Services\SugamTallyAPI;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;

class TallyInstallation extends Component
{

    public $selectedOption = null;

    public function mount()
    {
        $tallyDomJson = Auth::user()['user_data']['tally_version_dom'] ?? '[]';
        $tallyVersionDOM = is_string($tallyDomJson) ? (json_decode($tallyDomJson, true) ?? []) : (is_array($tallyDomJson) ? $tallyDomJson : []);
        $this->options = $tallyVersionDOM;
    }

    public function fetchStatus()
    {
        $tallyVersionStatus = self::tallyInstallation();

        $this->dispatch('tally-installation', $tallyVersionStatus);
    }
    public function tallyInstallation()
    {
        $tallyUpdatedVersion = $this->selectedOption;
        if ($tallyUpdatedVersion) {
            // $tallyVersionValue =  $this->checkTallyVersion();
            // if($tallyVersionValue)
            // {
            return  SugamTallyAPI::tallyInstallation($tallyUpdatedVersion);
            // }
        }

        Notification::make()
            ->title('Please Select Tally Installation Version!')
            ->info()
            ->persistent()
            ->seconds(5)
            ->send();

        return true;
    }

    public function checkTallyVersion()
    {
        $tallyUpdatedVersion = $this->selectedOption;
        $userDetails = Auth::user()['user_data'];
        $oldTallyVersion = $userDetails['tally_version'] ?? '';
        $tallyName = explode("-", $tallyUpdatedVersion);
        $oldTallyName = explode("-", $oldTallyVersion);

        if ($tallyName == $oldTallyName) {
            Notification::make()
                ->title('Tally Version is already selected')
                ->info()
                ->persistent()
                ->send();

            return true;
        }
        if ($tallyName[0] == 'TallyERP9') {
            return true;
        }

        // Extract version numbers from product names
        $tally_erp_version = preg_replace("/[^0-9.]/", "", substr($tallyUpdatedVersion, strpos($tallyUpdatedVersion, "-") + 1));
        $tally_prime_version = preg_replace("/[^0-9.]/", "", $oldTallyVersion);


        // Compare versions
        $comparison = $this->compare_versions($tally_erp_version, $tally_prime_version);

        // Print comparison result based on the output

        if ($comparison == -1) {
            return false;
        } else {
            return true;
        }
    }

    function compare_versions($v1, $v2)
    {
        // Extract version numbers using regular expressions
        $v1_list = explode(".", preg_replace("/[^0-9.]/", "", $v1));
        $v2_list = explode(".", preg_replace("/[^0-9.]/", "", $v2));

        // Compare the lists element-wise
        for ($i = 0; $i < max(count($v1_list), count($v2_list)); $i++) {
            $v1_part = isset($v1_list[$i]) ? intval($v1_list[$i]) : 0;
            $v2_part = isset($v2_list[$i]) ? intval($v2_list[$i]) : 0;
            if ($v1_part > $v2_part) {
                return 1;
            } elseif ($v1_part < $v2_part) {
                return -1;
            }
        }

        // If we reach here, the versions are equal
        return 0;
    }




    public function render()
    {
        return view('livewire.tally-installation');
    }
}
