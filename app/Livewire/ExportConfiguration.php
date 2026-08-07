<?php

namespace App\Livewire;

use App\Services\SugamTallyAPI;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ExportConfiguration extends Component
{
    public $exportType = 'remote';

    public function mount()
    {
        $this->exportType = Auth::user()->export_type;
    }

    public function toggleExportType()
    {
        return SugamTallyAPI::saveExportData($this->exportType);
    }

    public function render()
    {
        return view('livewire.export-configuration');
    }
}
