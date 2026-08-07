<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\BackupService;

class Restore extends Component
{
    public $record;
    public $name;
    public $snapshot_id;
    public $backup_path;
    public $snapshot_datetime;
    public $companyName;
    public $toc_url;
    public $serverSelection;

    public function mount($record)
    {
        $this->record = $record;
        $this->name = $record['name'];
        $this->snapshot_id = $record['snapshot_id'];
        $this->backup_path = $record['backup_path'];
        $this->snapshot_datetime = $record['snapshot_datetime'];
        $this->companyName = $record['companyName'];
        $this->toc_url = $record['toc_url'];
        $this->serverSelection = $record['serverSelection'];
    }
 
    public function updateBackup()
    {
       
        $dataPath = [];
        array_push($dataPath, ['Data' => $this->name]);
        $data = [
            'backup_name' => $this->companyName,
            'snapshot_id' => $this->snapshot_id,
            'backup_path' => $this->backup_path,
            'name' => $dataPath,
            'snapshot_datetime' => $this->snapshot_datetime,
        ];
       return BackupService::restoreBackup($data);
    
    }

    public function render()
    {
        return view('livewire.restore');
    }
}
