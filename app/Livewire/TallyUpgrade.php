<?php

namespace App\Livewire;

use App\Services\SugamTallyAPI;
use Livewire\Component;
use Filament\Forms\Form;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification;

class TallyUpgrade extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];
    public $tally_version;
    public $showSelectTallyModal = false;
    public $tallyOptions = [];
    public $selectedTallyPath = null;
    public $selectedNewVersion;


    public function form(Form $form): Form
    {
        $tallyDomJson = Auth::user()['user_data']['tally_version_dom'] ?? '[]';
        $all_tally_version = is_string($tallyDomJson) ? (json_decode($tallyDomJson, true) ?? []) : (is_array($tallyDomJson) ? $tallyDomJson : []);
        $limit = 5;
        $tallyVersionDOM = is_array($all_tally_version) ? array_slice($all_tally_version, 0, $limit) : [];

        return $form
            ->schema([
                Select::make('tally_version')->label('Latest Version')->options($tallyVersionDOM)->searchable()->columnSpan(42)->native(false)->reactive(),
                Select::make('all_tally_version')->label('All Version')->options($all_tally_version)->searchable()->columnSpan(42)->native(false)->reactive(),
            ])->statePath('data');
    }

    public function updateTallyVersion()
    {
        $data = $this->form->getState();
        $tally_version = null;

        if (!empty($data['tally_version'])) {
            $tally_version = $data['tally_version'];
        } elseif (!empty($data['all_tally_version'])) {
            $tally_version = $data['all_tally_version'];
        }
        $this->tally_version = $tally_version;

        if ($tally_version !== null) {
            $response = SugamTallyAPI::tallyInstallation($tally_version);
            $this->dispatch('tally-installation', ['tally_version' => $tally_version]);

            // if multiple version triggered then run this condition.
            if (is_array($response) && ($response['needs_selection'] ?? false)) {
                $this->dispatch('showSelectTallyModal', ['tally_list' => $response]);
                return;
            }
        } else {
            Notification::make()->title('Please Select Tally Installation Version!')->info()->persistent()->send();
        }
    }

    public function installSelectedTallyFromJS($folders)
    {
        if (empty($folders)) {
            return Notification::make()->title('Please select at least one Tally folder!')->danger()->send();
        }
        if (empty($this->tally_version)) {
            return Notification::make()->title('Please select a Tally version to install!')->danger()->send();
        }
        
        $version = $this->tally_version;
        $response = SugamTallyAPI::tallyInstallation($version, $folders);
        
    }

    public function render(): View
    {
        return view('livewire.tally-upgrade');
    }
}
